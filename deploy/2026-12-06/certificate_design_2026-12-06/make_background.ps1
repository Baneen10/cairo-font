# Certificate background: A4 landscape (297 x 210 mm) at 300 dpi = 3508 x 2480 px.
# No text on it: every text is a Moodle element, so it can be edited and reused for any course.
# Output: C:\Moodle\branding\certificate_bg_a4_landscape.png
Add-Type -AssemblyName System.Drawing

$W = 3508; $H = 2480; $k = $W / 297.0          # px per mm
function mm([double]$v) { [float]($v * $k) }

$cream = [Drawing.ColorTranslator]::FromHtml('#FAF9F6')
$green = [Drawing.ColorTranslator]::FromHtml('#006039')
$gold  = [Drawing.ColorTranslator]::FromHtml('#A37E2C')

$bmp = New-Object Drawing.Bitmap $W, $H
$bmp.SetResolution(300, 300)
$g = [Drawing.Graphics]::FromImage($bmp)
$g.SmoothingMode = 'AntiAlias'; $g.InterpolationMode = 'HighQualityBicubic'; $g.PixelOffsetMode = 'HighQuality'
$g.Clear($cream)

# Frame: green band, then two thin gold lines.
$g.FillRectangle((New-Object Drawing.SolidBrush $green), (mm 7), (mm 7), (mm 283), (mm 5))
$g.FillRectangle((New-Object Drawing.SolidBrush $green), (mm 7), (mm 198), (mm 283), (mm 5))
$g.FillRectangle((New-Object Drawing.SolidBrush $green), (mm 7), (mm 7), (mm 5), (mm 196))
$g.FillRectangle((New-Object Drawing.SolidBrush $green), (mm 285), (mm 7), (mm 5), (mm 196))
$g.DrawRectangle((New-Object Drawing.Pen $gold, (mm 0.9)), (mm 15), (mm 15), (mm 267), (mm 180))
$g.DrawRectangle((New-Object Drawing.Pen $gold, (mm 0.35)), (mm 17.2), (mm 17.2), (mm 262.6), (mm 175.6))

# Gold diamonds on the corners of the gold frame.
function Diamond([double]$cx, [double]$cy, [double]$r) {
    $pts = [Drawing.PointF[]]@(
        (New-Object Drawing.PointF (mm $cx), (mm ($cy - $r))), (New-Object Drawing.PointF (mm ($cx + $r)), (mm $cy)),
        (New-Object Drawing.PointF (mm $cx), (mm ($cy + $r))), (New-Object Drawing.PointF (mm ($cx - $r)), (mm $cy)))
    $g.FillPolygon((New-Object Drawing.SolidBrush $gold), $pts)
    $g.FillEllipse((New-Object Drawing.SolidBrush $cream), (mm ($cx - $r * 0.35)), (mm ($cy - $r * 0.35)), (mm ($r * 0.7)), (mm ($r * 0.7)))
}
foreach ($c in @(@(15, 15), @(282, 15), @(15, 195), @(282, 195))) { Diamond $c[0] $c[1] 4 }

# Faint watermark of the icon in the middle (behind the text).
$icon = [Drawing.Image]::FromFile('C:\Moodle\branding\11-icon-white.png')
$cm = New-Object Drawing.Imaging.ColorMatrix; $cm.Matrix33 = 0.06
$ia = New-Object Drawing.Imaging.ImageAttributes; $ia.SetColorMatrix($cm)
$ws = mm 120
$wrect = New-Object Drawing.Rectangle ([int]((mm 148.5) - $ws / 2)), ([int](mm 52)), ([int]$ws), ([int]$ws)
$g.DrawImage($icon, $wrect, 0, 0, $icon.Width, $icon.Height, [Drawing.GraphicsUnit]::Pixel, $ia)

# Logo at the top centre.
$ls = mm 24
$g.DrawImage($icon, [float]((mm 148.5) - $ls / 2), (mm 21), $ls, $ls)

# Gold divider under the title (title text itself is a Moodle element).
function Divider([double]$y, [double]$half) {
    $p = New-Object Drawing.Pen $gold, (mm 0.5)
    $g.DrawLine($p, (mm (148.5 - $half)), (mm $y), (mm (148.5 - 4)), (mm $y))
    $g.DrawLine($p, (mm (148.5 + 4)), (mm $y), (mm (148.5 + $half)), (mm $y))
    Diamond 148.5 $y 2
}
Divider 66 45
# Thin line under the student's name.
$g.DrawLine((New-Object Drawing.Pen $gold, (mm 0.4)), (mm 88.5), (mm 101), (mm 208.5), (mm 101))

# Signature and date lines (labels are Moodle elements).
$lp = New-Object Drawing.Pen $green, (mm 0.4)
$g.DrawLine($lp, (mm 212), (mm 178), (mm 262), (mm 178))   # right: signature
$g.DrawLine($lp, (mm 35), (mm 178), (mm 85), (mm 178))     # left: date

# Platform name at the bottom centre.
$name = [Drawing.Image]::FromFile('C:\Moodle\branding\name_only.png')
$nh = mm 11; $nw = $nh * $name.Width / $name.Height
$g.DrawImage($name, [float]((mm 148.5) - $nw / 2), (mm 170), [float]$nw, [float]$nh)

$out = 'C:\Moodle\branding\certificate_bg_a4_landscape.jpg'   # JPEG: TCPDF embeds it directly (a 300 dpi PNG runs PHP out of memory)
$enc = [Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object MimeType -eq 'image/jpeg'
$ep = New-Object Drawing.Imaging.EncoderParameters 1
$ep.Param[0] = New-Object Drawing.Imaging.EncoderParameter ([Drawing.Imaging.Encoder]::Quality), ([long]92)
$bmp.Save($out, $enc, $ep)
$g.Dispose(); $bmp.Dispose(); $icon.Dispose(); $name.Dispose()
"saved $out ($((Get-Item $out).Length) bytes)"
