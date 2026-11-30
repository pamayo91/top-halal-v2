param(
    [string]$OutputDirectory = (Join-Path $PSScriptRoot '..\public\images\favicons')
)

Add-Type -AssemblyName System.Drawing

$gold = [System.Drawing.ColorTranslator]::FromHtml('#c89538')
$green = [System.Drawing.ColorTranslator]::FromHtml('#0c342c')
$ivory = [System.Drawing.ColorTranslator]::FromHtml('#fff8e9')

function New-TabFavicon {
    param([int]$Size)

    $bitmap = [System.Drawing.Bitmap]::new($Size, $Size, [System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
    $graphics = [System.Drawing.Graphics]::FromImage($bitmap)
    $graphics.Clear([System.Drawing.Color]::Transparent)
    $graphics.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::None
    $graphics.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::NearestNeighbor
    $graphics.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::Half

    $scale = $Size / 16.0
    [System.Drawing.PointF[]]$points = @(
        [System.Drawing.PointF]::new(8 * $scale, 1 * $scale),
        [System.Drawing.PointF]::new(10 * $scale, 3 * $scale),
        [System.Drawing.PointF]::new(13 * $scale, 3 * $scale),
        [System.Drawing.PointF]::new(13 * $scale, 6 * $scale),
        [System.Drawing.PointF]::new(15 * $scale, 8 * $scale),
        [System.Drawing.PointF]::new(13 * $scale, 10 * $scale),
        [System.Drawing.PointF]::new(13 * $scale, 13 * $scale),
        [System.Drawing.PointF]::new(10 * $scale, 13 * $scale),
        [System.Drawing.PointF]::new(8 * $scale, 15 * $scale),
        [System.Drawing.PointF]::new(6 * $scale, 13 * $scale),
        [System.Drawing.PointF]::new(3 * $scale, 13 * $scale),
        [System.Drawing.PointF]::new(3 * $scale, 10 * $scale),
        [System.Drawing.PointF]::new(1 * $scale, 8 * $scale),
        [System.Drawing.PointF]::new(3 * $scale, 6 * $scale),
        [System.Drawing.PointF]::new(3 * $scale, 3 * $scale),
        [System.Drawing.PointF]::new(6 * $scale, 3 * $scale)
    )

    $graphics.FillPolygon([System.Drawing.SolidBrush]::new($green), $points)
    $outline = [System.Drawing.Pen]::new($gold, [Math]::Max(1, [Math]::Round($Size / 16.0)))
    $outline.LineJoin = [System.Drawing.Drawing2D.LineJoin]::Miter
    $graphics.DrawPolygon($outline, $points)

    # Deliberately one simple, wide ivory minaret: a finial/roof and a shaft.
    [System.Drawing.PointF[]]$minaret = @(
        [System.Drawing.PointF]::new(8 * $scale, 3 * $scale),
        [System.Drawing.PointF]::new(9.25 * $scale, 5.75 * $scale),
        [System.Drawing.PointF]::new(9 * $scale, 6.5 * $scale),
        [System.Drawing.PointF]::new(9 * $scale, 11.75 * $scale),
        [System.Drawing.PointF]::new(10 * $scale, 13 * $scale),
        [System.Drawing.PointF]::new(6 * $scale, 13 * $scale),
        [System.Drawing.PointF]::new(7 * $scale, 11.75 * $scale),
        [System.Drawing.PointF]::new(7 * $scale, 6.5 * $scale),
        [System.Drawing.PointF]::new(6.75 * $scale, 5.75 * $scale)
    )
    $graphics.FillPolygon([System.Drawing.SolidBrush]::new($ivory), $minaret)

    $outline.Dispose()
    $graphics.Dispose()
    return $bitmap
}

function Save-Png {
    param([System.Drawing.Bitmap]$Bitmap, [string]$Path)
    $Bitmap.Save($Path, [System.Drawing.Imaging.ImageFormat]::Png)
}

function Write-Ico {
    param([byte[][]]$Pngs, [int[]]$Sizes, [string]$Path)
    $stream = [System.IO.File]::Open($Path, [System.IO.FileMode]::Create, [System.IO.FileAccess]::Write)
    $writer = [System.IO.BinaryWriter]::new($stream)
    $writer.Write([UInt16]0); $writer.Write([UInt16]1); $writer.Write([UInt16]$Pngs.Count)
    $offset = 6 + (16 * $Pngs.Count)
    for ($i = 0; $i -lt $Pngs.Count; $i++) {
        $dimension = if ($Sizes[$i] -eq 256) { 0 } else { $Sizes[$i] }
        $writer.Write([byte]$dimension); $writer.Write([byte]$dimension); $writer.Write([byte]0); $writer.Write([byte]0)
        $writer.Write([UInt16]1); $writer.Write([UInt16]32); $writer.Write([UInt32]$Pngs[$i].Length); $writer.Write([UInt32]$offset)
        $offset += $Pngs[$i].Length
    }
    foreach ($png in $Pngs) { $writer.Write($png) }
    $writer.Dispose(); $stream.Dispose()
}

New-Item -ItemType Directory -Force $OutputDirectory | Out-Null
$bitmaps = @{}
foreach ($size in @(16, 32, 48)) { $bitmaps[$size] = New-TabFavicon $size }
Save-Png $bitmaps[16] (Join-Path $OutputDirectory 'favicon-16x16.png')
Save-Png $bitmaps[32] (Join-Path $OutputDirectory 'favicon-32x32.png')

$pngs = @()
foreach ($size in @(16, 32, 48)) {
    $memory = [System.IO.MemoryStream]::new()
    $bitmaps[$size].Save($memory, [System.Drawing.Imaging.ImageFormat]::Png)
    $pngs += ,$memory.ToArray()
    $memory.Dispose()
    $bitmaps[$size].Dispose()
}
Write-Ico -Pngs $pngs -Sizes @(16, 32, 48) -Path (Join-Path $OutputDirectory 'favicon.ico')
