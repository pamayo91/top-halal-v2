<!doctype html>
<html lang="fr" @if(app(\App\Services\AnalyticsSettings::class)->isConfigured()) data-analytics-measurement-id="{{ app(\App\Services\AnalyticsSettings::class)->measurementId() }}" @endif style="--site-ink:{{ config('design.ink') }};--site-muted:{{ config('design.muted') }};--site-green:{{ config('design.primary') }};--site-green-dark:{{ config('design.primary_dark') }};--site-line:{{ config('design.line') }};--site-font:{{ config('design.font_stack') }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="{{ config('design.primary') }}"><meta name="robots" content="{{ $robots ?? 'noindex,follow' }}"><link rel="icon" href="{{ app(\App\Services\FaviconSettings::class)->url('tab_16') }}" type="image/png" sizes="16x16"><link rel="icon" href="{{ app(\App\Services\FaviconSettings::class)->url('tab_32') }}" type="image/png" sizes="32x32"><link rel="icon" href="{{ route('favicons.site-icon') }}" type="image/png" sizes="512x512"><link rel="apple-touch-icon" href="{{ app(\App\Services\FaviconSettings::class)->url('apple_touch') }}" sizes="180x180"><link rel="manifest" href="{{ app(\App\Services\FaviconSettings::class)->manifestUrl() }}"><title>{{ html_entity_decode($title ?? 'Top Halal', ENT_QUOTES | ENT_HTML5, 'UTF-8') }}</title>@isset($description)<meta name="description" content="{{ html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8') }}">@endisset @isset($canonical)<link rel="canonical" href="{{ $canonical }}">@endisset @if(! app()->environment('testing')) @vite(['resources/css/app.css', 'resources/js/app.js']) @endif {{ $head ?? '' }} @stack('head')</head>
<body>
@php($navigation = app(\App\Services\PublicNavigation::class))
@php($headerNavigation = $navigation->header())
@php($footerNavigation = $navigation->footer())
@php($analyticsConsentAvailable = app(\App\Services\AnalyticsSettings::class)->isConfigured())
@php($analyticsConsentState = $analyticsConsentAvailable ? app(\App\Services\AnalyticsConsent::class)->state() : null)
<a class="skip-link" href="#contenu">Aller au contenu</a>
<header class="site-header">
    <div class="shell nav-wrap">
        <a class="brand" href="{{ route('home') }}" aria-label="Top Halal, accueil">Top<span>Halal</span></a>
        <nav class="main-nav" aria-label="Navigation principale"><x-navigation.menu :menu="$headerNavigation['menu']" /></nav>
        <div class="nav-account">
            @if($headerNavigation['account_visible']) <a class="button button-small button-secondary" href="{{ auth()->check() ? route('account.dashboard') : route('login') }}">{{ $headerNavigation['account_label'] }}</a>@endif
            @if($headerNavigation['submission_visible'])<a class="button button-small" href="{{ route('restaurant-submissions.create') }}" rel="nofollow">{{ $headerNavigation['submission_label'] }} <span aria-hidden="true">→</span></a>@endif
        </div>
        @if($adminEditUrl ?? null)<a class="button button-small" href="{{ $adminEditUrl }}" aria-label="Modifier cette page dans l’administration">Éditer</a>@endif
        <button class="menu-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="mobile-nav"><span class="menu-toggle-icon" aria-hidden="true"></span></button>
    </div>
    <button id="mobile-nav-backdrop" class="mobile-nav-backdrop" type="button" aria-label="Fermer le menu" hidden></button>
    <nav id="mobile-nav" class="mobile-nav" aria-label="Navigation mobile" hidden>
        <div class="mobile-nav-panel shell">
            <x-navigation.menu :menu="$headerNavigation['mobile_menu']" :mobile="true" />
            @if($headerNavigation['account_visible'])<a class="button button-secondary" href="{{ auth()->check() ? route('account.dashboard') : route('login') }}">{{ $headerNavigation['account_label'] }}</a>@endif
            @if($headerNavigation['submission_visible'])<a class="button" href="{{ route('restaurant-submissions.create') }}" rel="nofollow">{{ $headerNavigation['submission_label'] }} <span aria-hidden="true">→</span></a>@endif
        </div>
    </nav>
</header>
<main id="contenu">
    @unless($hideFlash ?? false)
        @if(session('status'))<div class="shell flash" role="status">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="shell flash flash-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @endunless
    {{ $slot }}
</main>
<footer class="site-footer">
    <div class="shell footer-grid">
        <div>
            @if($footerNavigation['show_logo'])<a class="brand" href="{{ route('home') }}">Top<span>Halal</span></a>@endif
            <p>{{ $footerNavigation['introduction'] }}</p>
            @if($footerNavigation['social_links'])<ul class="footer-social">@foreach($footerNavigation['social_links'] as $social)<li><a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer">{{ $social['name'] }}</a></li>@endforeach</ul>@endif
        </div>
        @foreach($footerNavigation['columns'] as $column)<nav aria-label="{{ $column['name'] }}"><x-navigation.menu :menu="$column" /></nav>@endforeach
    </div>
    <div class="shell footer-bottom"><p class="footer-copyright">{{ $footerNavigation['copyright'] }}</p><div class="footer-legal-actions">@if($footerNavigation['legal']['items'])<nav class="footer-legal" aria-label="Liens légaux"><x-navigation.menu :menu="$footerNavigation['legal']" /></nav>@endif @if($analyticsConsentAvailable)<button class="link-button footer-cookie-settings" type="button" data-analytics-consent-manage>Gérer les cookies</button>@endif</div></div>
</footer>
@if($analyticsConsentAvailable)<x-analytics-consent :state="$analyticsConsentState" />@endif
</body>
</html>
