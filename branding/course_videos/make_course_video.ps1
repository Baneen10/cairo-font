# 10-second course intro video (motion graphics, no sound) with Windows built-in tools only:
# frames drawn with System.Drawing (GDI+, correct Arabic shaping), encoded to MP4 (H.264) by Windows.Media.Editing.
# Usage:
#   .\make_course_video.ps1 -CourseImage <jpg> -TitleAr '...' -TitleEn '...' -Points 'p1','p2','p3' -Out <name>
# Output: <Out>.mp4 (1280x720, 30 fps) and <Out>_poster.jpg in this folder.
param(
    [Parameter(Mandatory)] [string]$CourseImage,
    [Parameter(Mandatory)] [string]$TitleAr,
    [string]$TitleEn = '',
    [Parameter(Mandatory)] [string[]]$Points,
    [Parameter(Mandatory)] [string]$Out,
    [string]$FramesDir = (Join-Path $env:TEMP 'mishkat_video_frames')
)
$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.Drawing, System.Runtime.WindowsRuntime

$W = 1280; $H = 720; $FPS = 30; $SECONDS = 10; $N = $FPS * $SECONDS
$here = $PSScriptRoot
$brand = 'C:\Moodle\branding'

# ---- colours, fonts, images ----
function C([string]$hex, [int]$a = 255) { $c = [Drawing.ColorTranslator]::FromHtml($hex); [Drawing.Color]::FromArgb([Math]::Max(0, [Math]::Min(255, $a)), $c) }
$CREAM = '#FAF9F6'; $GREEN = '#0F5132'; $GREEN2 = '#006039'; $GOLD = '#C39237'; $DARK = '#1F2937'
$pfc = New-Object Drawing.Text.PrivateFontCollection
$pfc.AddFontFile('C:\Moodle\server\moodle\lib\tcpdf\fonts\Cairo.ttf')
$CAIRO = $pfc.Families[0]
$imgCourse = [Drawing.Image]::FromFile($CourseImage)
$imgIcon = [Drawing.Image]::FromFile("$brand\11-icon-white.png")
$imgName = [Drawing.Image]::FromFile("$brand\name_only.png")

# ---- helpers ----
function Clamp01([double]$x) { [Math]::Max(0.0, [Math]::Min(1.0, $x)) }
function Prog([double]$t, [double]$a, [double]$b) { Clamp01 (($t - $a) / ($b - $a)) }
function EaseOut([double]$p) { 1 - [Math]::Pow(1 - $p, 3) }
function Font([double]$px, [bool]$bold) { New-Object Drawing.Font $CAIRO, ([float]$px), $(if ($bold) { [Drawing.FontStyle]::Bold } else { [Drawing.FontStyle]::Regular }), ([Drawing.GraphicsUnit]::Pixel) }
function Text($g, [string]$s, [double]$px, [bool]$bold, [string]$hex, [double]$alpha, [double]$x, [double]$y, [double]$w, [double]$h, [string]$align = 'Center') {
    if ($alpha -le 0) { return }
    $sf = New-Object Drawing.StringFormat ([Drawing.StringFormatFlags]::DirectionRightToLeft)
    $sf.Alignment = [Drawing.StringAlignment]::$align; $sf.LineAlignment = [Drawing.StringAlignment]::Center
    $f = Font $px $bold; $b = New-Object Drawing.SolidBrush (C $hex ([int](255 * $alpha)))
    $g.DrawString($s, $f, $b, (New-Object Drawing.RectangleF ([float]$x), ([float]$y), ([float]$w), ([float]$h)), $sf)
    $f.Dispose(); $b.Dispose(); $sf.Dispose()
}
function RoundPath([double]$x, [double]$y, [double]$w, [double]$h, [double]$r) {
    $p = New-Object Drawing.Drawing2D.GraphicsPath; $d = [float](2 * $r)
    $p.AddArc([float]$x, [float]$y, $d, $d, 180, 90); $p.AddArc([float]($x + $w - 2 * $r), [float]$y, $d, $d, 270, 90)
    $p.AddArc([float]($x + $w - 2 * $r), [float]($y + $h - 2 * $r), $d, $d, 0, 90); $p.AddArc([float]$x, [float]($y + $h - 2 * $r), $d, $d, 90, 90)
    $p.CloseFigure(); $p
}
function DrawAlpha($g, $img, [double]$alpha, [double]$x, [double]$y, [double]$w, [double]$h) {
    if ($alpha -le 0) { return }
    $cm = New-Object Drawing.Imaging.ColorMatrix; $cm.Matrix33 = [float](Clamp01 $alpha)
    $ia = New-Object Drawing.Imaging.ImageAttributes; $ia.SetColorMatrix($cm)
    $g.DrawImage($img, (New-Object Drawing.Rectangle ([int]$x), ([int]$y), ([int]$w), ([int]$h)), 0, 0, $img.Width, $img.Height, [Drawing.GraphicsUnit]::Pixel, $ia)
    $ia.Dispose()
}
# Draw the course image "cover"-cropped into a box, zoomed by $z (Ken Burns).
function Cover($g, $img, [double]$x, [double]$y, [double]$w, [double]$h, [double]$z) {
    $s = [Math]::Max($w / $img.Width, $h / $img.Height) * $z
    $sw = $w / $s; $sh = $h / $s; $sx = ($img.Width - $sw) / 2; $sy = ($img.Height - $sh) / 2
    $g.DrawImage($img, (New-Object Drawing.RectangleF ([float]$x), ([float]$y), ([float]$w), ([float]$h)),
        (New-Object Drawing.RectangleF ([float]$sx), ([float]$sy), ([float]$sw), ([float]$sh)), [Drawing.GraphicsUnit]::Pixel)
}
function NewG($bmp) { $g = [Drawing.Graphics]::FromImage($bmp); $g.SmoothingMode = 'AntiAlias'; $g.InterpolationMode = 'HighQualityBicubic'; $g.TextRenderingHint = 'AntiAlias'; $g.PixelOffsetMode = 'HighQuality'; $g }

# ---- scenes (t = seconds) ----
function Scene1($g, [double]$t) {   # 0 - 2.2: logo
    $g.Clear((C $CREAM))
    $p = EaseOut (Prog $t 0.1 1.0); $s = 190 * (0.85 + 0.15 * $p)
    DrawAlpha $g $imgIcon $p ($W / 2 - $s / 2) (250 - $s / 2) $s $s
    $q = EaseOut (Prog $t 0.6 1.4); $nh = 72; $nw = $nh * $imgName.Width / $imgName.Height
    DrawAlpha $g $imgName $q ($W / 2 - $nw / 2) (390 + 20 * (1 - $q)) $nw $nh
    Text $g 'نورٌ يلهم وعطاءٌ يُثمر' 26 $false $GOLD (Prog $t 1.0 1.6) 0 480 $W 50
}
function Scene2($g, [double]$t) {   # 2 - 5: course image + name
    # image on the top part, a solid green band at the bottom for the name (never over text printed in the image)
    $g.Clear((C $GREEN))
    Cover $g $imgCourse 0 0 $W 560 (1.0 + 0.08 * (Prog $t 2.0 5.2))
    $grad = New-Object Drawing.Drawing2D.LinearGradientBrush (New-Object Drawing.Rectangle 0, 440, $W, 121), (C $GREEN 0), (C $GREEN 255), 90.0
    $g.FillRectangle($grad, 0, 440, $W, 121); $grad.Dispose()
    $g.FillRectangle((New-Object Drawing.SolidBrush (C $GOLD)), 0, 558, $W, 4)
    $a = EaseOut (Prog $t 2.5 3.2); Text $g $TitleAr 56 $true '#FFFFFF' $a 40 (568 + 25 * (1 - $a)) ($W - 80) 82
    if ($TitleEn) { $b = EaseOut (Prog $t 2.9 3.6); Text $g $TitleEn 28 $false $GOLD $b 40 (648 + 15 * (1 - $b)) ($W - 80) 48 }
}
function Scene3($g, [double]$t) {   # 5 - 8: what you will learn
    $g.Clear((C $CREAM))
    # course image card on the left
    $cx = 70; $cy = 175; $cw = 500; $ch = 370
    $path = RoundPath $cx $cy $cw $ch 22
    $g.SetClip($path); Cover $g $imgCourse $cx $cy $cw $ch (1.08 + 0.04 * (Prog $t 5 8)); $g.ResetClip()
    $g.DrawPath((New-Object Drawing.Pen (C $GOLD), 4), $path); $path.Dispose()
    # heading + points on the right (RTL)
    $tx = 620; $tw = $W - $tx - 70
    $h = EaseOut (Prog $t 5.1 5.6); Text $g 'ماذا ستتعلّم؟' 46 $true $GREEN $h $tx (150 + 15 * (1 - $h)) $tw 70 'Near'
    $g.FillRectangle((New-Object Drawing.SolidBrush (C $GOLD ([int](255 * $h)))), [float]($tx + $tw - 140 * $h), 228, [float](140 * $h), 5)
    for ($i = 0; $i -lt $Points.Count; $i++) {
        $p = EaseOut (Prog $t (5.5 + 0.6 * $i) (6.0 + 0.6 * $i)); if ($p -le 0) { continue }
        $y = 265 + 95 * $i; $off = 40 * (1 - $p)
        $g.FillEllipse((New-Object Drawing.SolidBrush (C $GOLD ([int](255 * $p)))), [float]($tx + $tw - 22 + $off), [float]($y + 33), 18, 18)
        Text $g $Points[$i] 30 $false $DARK $p ($tx - $off) $y ($tw - 40) 84 'Near'
    }
}
function Scene4($g, [double]$t) {   # 8 - 10: certificate + call to action
    $g.Clear((C $GREEN))
    $g.DrawRectangle((New-Object Drawing.Pen (C $GOLD 160), 3), 30, 30, $W - 60, $H - 60)
    $a = EaseOut (Prog $t 8.0 8.5); $s = 110
    DrawAlpha $g $imgIcon $a ($W / 2 - $s / 2) 95 $s $s
    Text $g 'شهادة موثّقة من كلية الأسباط الجامعة' 44 $true '#FFFFFF' (EaseOut (Prog $t 8.2 8.7)) 0 245 $W 80
    # gold "subscribe" pill (pops in)
    $p = EaseOut (Prog $t 8.6 9.1)
    if ($p -gt 0) {
        $bw = 360 * (0.8 + 0.2 * $p); $bh = 84 * (0.8 + 0.2 * $p); $bx = $W / 2 - $bw / 2; $by = 395 - $bh / 2 + 40
        $path = RoundPath $bx $by $bw $bh ($bh / 2); $g.FillPath((New-Object Drawing.SolidBrush (C $GOLD ([int](255 * $p)))), $path); $path.Dispose()
        Text $g 'اشترك الآن' 40 $true '#FFFFFF' $p $bx $by $bw $bh
    }
    $nh = 54; $nw = $nh * $imgName.Width / $imgName.Height; $q = Prog $t 9.0 9.5
    # name logo is green: draw it on a cream pill so it stays readable on the green background
    if ($q -gt 0) {
        $path = RoundPath ($W / 2 - $nw / 2 - 30) 575 ($nw + 60) ($nh + 24) 20
        $g.FillPath((New-Object Drawing.SolidBrush (C $CREAM ([int](255 * $q)))), $path); $path.Dispose()
        DrawAlpha $g $imgName $q ($W / 2 - $nw / 2) 587 $nw $nh
    }
}

# Scene with cross-fades (0.35 s) between scenes.
$scenes = @(@{ f = 'Scene1'; a = 0.0; b = 2.2 }, @{ f = 'Scene2'; a = 2.0; b = 5.2 }, @{ f = 'Scene3'; a = 5.0; b = 8.2 }, @{ f = 'Scene4'; a = 8.0; b = 10.01 })
function Frame([double]$t) {
    $bmp = New-Object Drawing.Bitmap $W, $H
    $g = NewG $bmp
    $first = $true
    foreach ($s in $scenes) {
        if ($t -lt $s.a -or $t -ge $s.b) { continue }
        if ($first) { & $s.f $g $t; $first = $false; continue }
        $layer = New-Object Drawing.Bitmap $W, $H; $lg = NewG $layer; & $s.f $lg $t; $lg.Dispose()
        DrawAlpha $g $layer (Prog $t $s.a ($s.a + 0.35)) 0 0 $W $H; $layer.Dispose()
    }
    $g.Dispose(); $bmp
}

# ---- 1. frames ----
if (Test-Path $FramesDir) { Remove-Item "$FramesDir\f*.png" -ErrorAction SilentlyContinue } else { New-Item -ItemType Directory -Force $FramesDir | Out-Null }
$sw = [Diagnostics.Stopwatch]::StartNew()
for ($i = 0; $i -lt $N; $i++) {
    $bmp = Frame ($i / $FPS)
    $bmp.Save((Join-Path $FramesDir ('f{0:D4}.png' -f $i)), [Drawing.Imaging.ImageFormat]::Png)
    if ($i -eq [int](6.9 * $FPS)) {   # poster: all three points visible
        $enc = [Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object MimeType -eq 'image/jpeg'
        $ep = New-Object Drawing.Imaging.EncoderParameters 1; $ep.Param[0] = New-Object Drawing.Imaging.EncoderParameter ([Drawing.Imaging.Encoder]::Quality), ([long]90)
        $bmp.Save((Join-Path $here "${Out}_poster.jpg"), $enc, $ep)
    }
    $bmp.Dispose()
}
"frames: $N in $([int]$sw.Elapsed.TotalSeconds)s"

# ---- 2. MP4 (Windows.Media.Editing) ----
$asTask = ([System.WindowsRuntimeSystemExtensions].GetMethods() | Where-Object { $_.Name -eq 'AsTask' -and $_.GetParameters().Count -eq 1 -and $_.GetParameters()[0].ParameterType.Name -eq 'IAsyncOperation`1' })[0]
$asTaskP = ([System.WindowsRuntimeSystemExtensions].GetMethods() | Where-Object { $_.Name -eq 'AsTask' -and $_.GetParameters().Count -eq 1 -and $_.GetParameters()[0].ParameterType.Name -eq 'IAsyncOperationWithProgress`2' })[0]
function Await($op, [Type]$t) { $task = $asTask.MakeGenericMethod($t).Invoke($null, @($op)); $task.Wait(); $task.Result }
function AwaitP($op, [Type]$t, [Type]$p) { $task = $asTaskP.MakeGenericMethod($t, $p).Invoke($null, @($op)); $task.Wait(); $task.Result }
$null = [Windows.Media.Editing.MediaComposition, Windows.Media.Editing, ContentType = WindowsRuntime]
$null = [Windows.Storage.StorageFile, Windows.Storage, ContentType = WindowsRuntime]
$null = [Windows.Storage.StorageFolder, Windows.Storage, ContentType = WindowsRuntime]
$add = [System.Collections.Generic.ICollection[Windows.Media.Editing.MediaClip]].GetMethod('Add')
$comp = New-Object Windows.Media.Editing.MediaComposition
$dur = [TimeSpan]::FromTicks([long](10000000 / $FPS))
for ($i = 0; $i -lt $N; $i++) {
    $sf = Await ([Windows.Storage.StorageFile]::GetFileFromPathAsync((Join-Path $FramesDir ('f{0:D4}.png' -f $i)))) ([Windows.Storage.StorageFile])
    $clip = Await ([Windows.Media.Editing.MediaClip]::CreateFromImageFileAsync($sf, $dur)) ([Windows.Media.Editing.MediaClip])
    [void]$add.Invoke($comp.Clips, @($clip))
}
$folder = Await ([Windows.Storage.StorageFolder]::GetFolderFromPathAsync($here)) ([Windows.Storage.StorageFolder])
$file = Await ($folder.CreateFileAsync("$Out.mp4", [Windows.Storage.CreationCollisionOption]::ReplaceExisting)) ([Windows.Storage.StorageFile])
$prof = [Windows.Media.MediaProperties.MediaEncodingProfile]::CreateMp4([Windows.Media.MediaProperties.VideoEncodingQuality]::HD720p)
$prof.Audio = $null   # no sound track
$prof.Video.Bitrate = 2000000   # 2 Mbps: about 2.5 MB for 10 s, light for the web page
$r = AwaitP ($comp.RenderToFileAsync($file, [Windows.Media.Editing.MediaTrimmingPreference]::Precise, $prof)) ([Windows.Media.Transcoding.TranscodeFailureReason]) ([double])
"render: $r  ->  $here\$Out.mp4 ($((Get-Item "$here\$Out.mp4").Length) bytes) in $([int]$sw.Elapsed.TotalSeconds)s"
$imgCourse.Dispose(); $imgIcon.Dispose(); $imgName.Dispose()
