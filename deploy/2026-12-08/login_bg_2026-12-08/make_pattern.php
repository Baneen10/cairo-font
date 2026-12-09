<?php
// Build a login background: faint, staggered copies of 11-icon-white.png (its off-white square removed).
// php make_pattern.php <output.png>
$src = imagecreatefrompng('C:/Moodle/branding/11-icon-white.png');
imagealphablending($src, false);
imagesavealpha($src, true);
$w = imagesx($src); $h = imagesy($src);
// Off-white background square -> transparent, keep only the green arch, flame and book.
for ($x = 0; $x < $w; $x++) {
    for ($y = 0; $y < $h; $y++) {
        $c = imagecolorat($src, $x, $y);
        $r = ($c >> 16) & 255; $g = ($c >> 8) & 255; $b = $c & 255;
        if ($r > 230 && $g > 230 && $b > 220) {
            imagesetpixel($src, $x, $y, imagecolorallocatealpha($src, 0, 0, 0, 127));
        }
    }
}
$W = 1920; $H = 1080; $size = 130; $opacity = 0.10;
$icon = imagecreatetruecolor($size, $size);
imagealphablending($icon, false); imagesavealpha($icon, true);
imagefill($icon, 0, 0, imagecolorallocatealpha($icon, 0, 0, 0, 127));
imagecopyresampled($icon, $src, 0, 0, 0, 0, $size, $size, $w, $h);
// Apply opacity.
for ($x = 0; $x < $size; $x++) {
    for ($y = 0; $y < $size; $y++) {
        $c = imagecolorat($icon, $x, $y);
        $a = ($c >> 24) & 127;
        $na = 127 - (int)round((127 - $a) * $opacity);
        imagesetpixel($icon, $x, $y, imagecolorallocatealpha($icon, ($c >> 16) & 255, ($c >> 8) & 255, $c & 255, $na));
    }
}
$out = imagecreatetruecolor($W, $H);
imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
imagealphablending($out, true);
mt_srand(7);
$stepx = 380; $stepy = 300;
for ($row = 0, $y = 40; $y < $H; $y += $stepy, $row++) {
    for ($x = ($row % 2) ? 190 : 0; $x < $W; $x += $stepx) {
        $jx = mt_rand(-40, 40); $jy = mt_rand(-30, 30);
        imagecopy($out, $icon, $x + 60 + $jx, $y + $jy, 0, 0, $size, $size);
    }
}
imagepng($out, $argv[1]);
echo "saved {$argv[1]}\n";
