<?php
$sourcePath = 'd:/sifordes/assets/logo-deliserdang.jpg';
$outPath = 'd:/sifordes/assets/logo-deliserdang.png';
$outLogoPath = 'd:/sifordes/logo.png';

$src = imagecreatefromjpeg($sourcePath);
$width = imagesx($src);
$height = imagesy($src);

$dst = imagecreatetruecolor($width, $height);
imagealphablending($dst, false);
imagesavealpha($dst, true);

$transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);

for ($x = 0; $x < $width; $x++) {
    for ($y = 0; $y < $height; $y++) {
        $rgb = imagecolorat($src, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        // If pixel is near-white (background)
        if ($r > 235 && $g > 235 && $b > 235) {
            imagesetpixel($dst, $x, $y, $transparent);
        } else {
            $color = imagecolorallocatealpha($dst, $r, $g, $b, 0);
            imagesetpixel($dst, $x, $y, $color);
        }
    }
}

imagepng($dst, $outPath);
imagepng($dst, $outLogoPath);
imagedestroy($src);
imagedestroy($dst);

echo "White background removed successfully! Saved transparent PNG.\n";
