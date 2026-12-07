param(
    [string]$BaseUrl = $(if ($env:PREPROD_BASE_URL) { $env:PREPROD_BASE_URL } else { 'https://dev.top-halal.fr' }),
    [int]$TimeoutSeconds = 30
)

$ErrorActionPreference = 'Stop'
$BaseUrl = $BaseUrl.TrimEnd('/')
$baseUri = [Uri]$BaseUrl
$standardUserAgent = 'Mozilla/5.0 (compatible; TopHalalStructuralGate/1.0)'
$googlebotUserAgent = 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)'
$failures = [System.Collections.Generic.List[string]]::new()
$alerts = [System.Collections.Generic.List[string]]::new()

function Invoke-HeaderRequest([string]$Url, [string]$Method, [string]$UserAgent) {
    $arguments = @('--path-as-is', '-sS', '--connect-timeout', '10', '--max-time', $TimeoutSeconds, '-A', $UserAgent)
    if ($Method -eq 'HEAD') { $arguments += '-I' } else { $arguments += @('-D', '-', '-o', 'NUL') }
    $raw = ((& curl.exe @arguments $Url 2>$null) -join "`n")
    $codes = @([regex]::Matches($raw, '(?m)^HTTP/\S+\s+(\d{3})') | ForEach-Object { [int] $_.Groups[1].Value })
    $locations = @([regex]::Matches($raw, '(?mi)^location:\s*([^\r\n]+)') | ForEach-Object { $_.Groups[1].Value.Trim() })
    $xRobots = @([regex]::Matches($raw, '(?mi)^x-robots-tag:\s*([^\r\n]+)') | ForEach-Object { $_.Groups[1].Value.Trim() })
    if ($codes.Count -eq 0) { throw "No HTTP response for $Method $Url (curl exit $LASTEXITCODE)." }
    [pscustomobject]@{ Status = $codes[-1]; Location = if ($locations.Count) { $locations[-1] } else { $null }; XRobots = if ($xRobots.Count) { $xRobots[-1] } else { $null } }
}

function Get-Body([string]$Url, [string]$UserAgent = $standardUserAgent) {
    ((& curl.exe --path-as-is -sS --connect-timeout 10 --max-time $TimeoutSeconds -A $UserAgent $Url 2>$null) -join "`n")
}

function Assert-Gate([bool]$Condition, [string]$Message) {
    if (-not $Condition) { $script:failures.Add($Message) }
}

function To-PrefixedPath([string]$Path) {
    if ($Path -eq '/') { return '/index.php' }
    return '/index.php' + $Path
}

function Select-SitemapPath([string[]]$Locations, [string]$Pattern, [string]$Family) {
    $match = $Locations | Where-Object { ([Uri]$_).AbsolutePath -match $Pattern } | Select-Object -First 1
    if ($null -eq $match) { $script:alerts.Add("${Family}: no eligible URL was found in the live sitemap."); return $null }
    $uri = [Uri]$match
    return $uri.PathAndQuery
}

function Display-OrNone($Value) {
    if ($null -eq $Value -or $Value -eq '') { return '<none>' }

    return [string] $Value
}

Write-Output "SEO structural HTTP gate: $BaseUrl"
$sitemapUrl = "$BaseUrl/sitemap.xml"
$sitemap = Invoke-HeaderRequest $sitemapUrl 'GET' $standardUserAgent
Assert-Gate ($sitemap.Status -eq 200) "sitemap official expected 200, got $($sitemap.Status)."
$sitemapBody = Get-Body $sitemapUrl
$locations = @([regex]::Matches($sitemapBody, '(?is)<loc>(.*?)</loc>') | ForEach-Object { $_.Groups[1].Value.Trim() })
Assert-Gate ($locations.Count -gt 0) 'sitemap official contains no URL.'
Assert-Gate (-not ($locations | Where-Object { $_ -match '/index\.php(?:/|$)' })) 'sitemap official contains a front-controller URL.'

$paths = [System.Collections.Generic.List[object]]::new()
foreach ($row in @(
    @{ Family = 'home'; Path = '/'; Expected = 200 },
    @{ Family = 'directory'; Path = '/restaurants'; Expected = 200 },
    @{ Family = 'blog'; Path = '/blog'; Expected = 200 },
    @{ Family = 'search'; Path = '/restaurants?ville=Lille'; Expected = 200 },
    @{ Family = 'authentication'; Path = '/login'; Expected = 200 },
    @{ Family = 'robots'; Path = '/robots.txt'; Expected = 200 },
    @{ Family = 'sitemap'; Path = '/sitemap.xml'; Expected = 200 },
    @{ Family = 'historic redirect'; Path = '/home'; Expected = 301 },
    @{ Family = 'not found'; Path = '/__seo_structural_missing_404'; Expected = 404 },
    @{ Family = 'closed facet'; Path = '/restos/lille/burger'; Expected = 404 },
    @{ Family = 'static asset'; Path = '/site-icon.png'; Expected = 200 }
)) { $paths.Add([pscustomobject]$row) }

$selectors = @(
    @{ Family = 'restaurant'; Pattern = '^/resto/[^/]+$' },
    @{ Family = 'location'; Pattern = '^/restos/[^/]+$' },
    @{ Family = 'specialty'; Pattern = '^/specialites/[^/]+$' },
    @{ Family = 'service'; Pattern = '^/service/[^/]+$' },
    @{ Family = 'open facet'; Pattern = '^/restos/[^/]+/[^/]+$' },
    @{ Family = 'editorial'; Pattern = '^/(?!resto/|restos/|specialites/|service/)[^/]+$' }
)
foreach ($selector in $selectors) {
    $path = Select-SitemapPath $locations $selector.Pattern $selector.Family
    if ($path) { $paths.Add([pscustomobject]@{ Family = $selector.Family; Path = $path; Expected = 200 }) }
}

foreach ($item in $paths) {
    foreach ($method in @('GET', 'HEAD')) {
        foreach ($userAgent in @($standardUserAgent, $googlebotUserAgent)) {
            $officialUrl = "$BaseUrl$($item.Path)"
            $official = Invoke-HeaderRequest $officialUrl $method $userAgent
            Assert-Gate ($official.Status -eq $item.Expected) "$($item.Family) official $method expected $($item.Expected), got $($official.Status): $officialUrl"
            Assert-Gate ($official.Status -lt 500) "$($item.Family) official $method returned a server error: $officialUrl"

            $prefixedPath = To-PrefixedPath $item.Path
            $prefixed = Invoke-HeaderRequest "$BaseUrl$prefixedPath" $method $userAgent
            Assert-Gate ($prefixed.Status -eq 301) "$($item.Family) prefixed $method expected 301, got $($prefixed.Status): $prefixedPath"
            Assert-Gate ($prefixed.Location -eq "$BaseUrl$($item.Path)") "$($item.Family) prefixed $method Location expected $BaseUrl$($item.Path), got $(Display-OrNone $prefixed.Location)."
        }
    }

    if ($item.Expected -eq 200 -and $item.Path -notmatch '\.(?:txt|xml|png)$') {
        $html = Get-Body "$BaseUrl$($item.Path)"
        $canonical = [regex]::Match($html, '(?is)<link[^>]+rel=["'']canonical["''][^>]+href=["'']([^"'']+)').Groups[1].Value
        $robots = [regex]::Match($html, '(?is)<meta[^>]+name=["'']robots["''][^>]+content=["'']([^"'']+)').Groups[1].Value
        Assert-Gate ($canonical -notmatch '/index\.php(?:/|$)') "$($item.Family) canonical contains /index.php: $canonical"
        Assert-Gate ($html -notmatch '(?is)(?:href|src|action)=["'']https?://[^"'']+/index\.php(?:/|["''?])') "$($item.Family) generated HTML URL contains /index.php: $($item.Path)"
        Assert-Gate ($html -notmatch '(?is)<script[^>]+type=["'']application/ld\+json["''][^>]*>.*?https?://[^"'']+/index\.php') "$($item.Family) JSON-LD contains /index.php: $($item.Path)"
        Assert-Gate ($robots -ne '') "$($item.Family) lacks a meta robots directive: $($item.Path)"
    }
}

$prefixedSitemap = Invoke-HeaderRequest "$BaseUrl/index.php/sitemap.xml" 'GET' $standardUserAgent
Assert-Gate ($prefixedSitemap.Status -eq 301) "prefixed sitemap expected 301, got $($prefixedSitemap.Status)."
Assert-Gate ($prefixedSitemap.Location -eq "$BaseUrl/sitemap.xml") "prefixed sitemap Location expected $BaseUrl/sitemap.xml, got $(Display-OrNone $prefixedSitemap.Location)."

$city = $paths | Where-Object Family -eq 'location' | Select-Object -First 1
if ($city) {
    $queryPath = "$($city.Path)?page=2"
    $query = Invoke-HeaderRequest "$BaseUrl$(To-PrefixedPath $queryPath)" 'GET' $standardUserAgent
    Assert-Gate ($query.Status -eq 301) "prefixed pagination expected 301, got $($query.Status)."
    Assert-Gate ($query.Location -eq "$BaseUrl$queryPath") "prefixed pagination lost or changed its query string: $(Display-OrNone $query.Location)."
}

if ($baseUri.Host -eq 'top-halal.fr') {
    foreach ($url in @("https://www.top-halal.fr/restos/lille", "http://www.top-halal.fr/index.php/restos/lille?page=2", "http://top-halal.fr/restos/lille")) {
        $response = Invoke-HeaderRequest $url 'GET' $standardUserAgent
        Assert-Gate ($response.Status -eq 301) "production host normalization expected 301, got $($response.Status): $url"
        Assert-Gate ($response.Location -notmatch 'www\.top-halal\.fr|/index\.php') "production host normalization remains non-canonical: $url -> $(Display-OrNone $response.Location)"
    }
}

foreach ($variant in @('/public/restos/lille', '//restos//lille', '/RESTOS/LILLE', '/restos/%6cille', '/restos/lille?page=1', '/restos/lille?page=999999', '/restos/lille?utm_source=gate')) {
    $response = Invoke-HeaderRequest "$BaseUrl$variant" 'GET' $standardUserAgent
    $alerts.Add("deferred URL-variant review: $variant returned $($response.Status) location=$(Display-OrNone $response.Location).")
}

if ($baseUri.Host -eq 'dev.top-halal.fr') {
    $homepageResponse = Invoke-HeaderRequest "$BaseUrl/" 'GET' $standardUserAgent
    Assert-Gate ($homepageResponse.XRobots -match '(?i)noindex.*nofollow') "preproduction lost X-Robots-Tag noindex, nofollow (got $(Display-OrNone $homepageResponse.XRobots))."
}

foreach ($alert in $alerts) { Write-Warning $alert }
if ($failures.Count) {
    $failures | ForEach-Object { Write-Host "FAIL: $_" }
    throw "SEO structural HTTP gate failed with $($failures.Count) issue(s)."
}

Write-Output "SEO structural HTTP gate passed: $($paths.Count) families, $($locations.Count) sitemap URLs."
