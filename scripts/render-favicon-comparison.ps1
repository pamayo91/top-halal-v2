param([string]$OutputPath = (Join-Path $PSScriptRoot '..\docs\generated\favicon-tab-comparison.png'))

Add-Type -AssemblyName System.Drawing
$root = Join-Path $PSScriptRoot '..'
$before = Join-Path $root 'docs\generated\favicon-before'
$after = Join-Path $root 'public\images\favicons'
$canvas = [System.Drawing.Bitmap]::new(900, 360, [System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
$g = [System.Drawing.Graphics]::FromImage($canvas)
$g.Clear([System.Drawing.Color]::FromArgb(248, 247, 244))
$font = [System.Drawing.Font]::new('Arial', 16, [System.Drawing.FontStyle]::Bold)
$small = [System.Drawing.Font]::new('Arial', 12)
$ink = [System.Drawing.SolidBrush]::new([System.Drawing.Color]::FromArgb(20, 40, 34))
$g.DrawString('Favicons Top Halal — avant / après', $font, $ink, 20, 16)
$g.DrawString('Carrés à gauche : taille native. Agrandissements : rendu nearest-neighbor pour inspection.', $small, $ink, 20, 45)
$columns = @(@{x=20; title='Avant'; path=$before}, @{x=460; title='Après'; path=$after})
foreach ($column in $columns) {
    $g.DrawString($column.title, $font, $ink, $column.x, 80)
    foreach ($spec in @(@{file='favicon-16x16.png'; y=115; size=16}, @{file='favicon-32x32.png'; y=225; size=32})) {
        $image = [System.Drawing.Image]::FromFile((Join-Path $column.path $spec.file))
        $g.DrawString($spec.size.ToString() + ' × ' + $spec.size.ToString(), $small, $ink, $column.x, $spec.y)
        foreach ($background in @(@{x=$column.x + 70; color=[System.Drawing.Color]::White}, @{x=$column.x + 120; color=[System.Drawing.Color]::FromArgb(23, 33, 37)})) {
            $brush = [System.Drawing.SolidBrush]::new($background.color)
            $g.FillRectangle($brush, $background.x, $spec.y, 42, 42)
            $g.DrawImageUnscaled($image, $background.x + [int]((42-$spec.size)/2), $spec.y + [int]((42-$spec.size)/2))
            $brush.Dispose()
        }
        $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::NearestNeighbor
        $g.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::Half
        $g.DrawImage($image, [System.Drawing.Rectangle]::new($column.x + 190, $spec.y, $spec.size * 4, $spec.size * 4))
        $image.Dispose()
    }
}
New-Item -ItemType Directory -Force (Split-Path $OutputPath) | Out-Null
$canvas.Save($OutputPath, [System.Drawing.Imaging.ImageFormat]::Png)
$font.Dispose(); $small.Dispose(); $ink.Dispose(); $g.Dispose(); $canvas.Dispose()
