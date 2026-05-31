<?php
// Run from project root: php generate-icons.php
// Requires: GD extension (comes with Laragon)

if (!extension_loaded('gd')) {
    die("GD extension not loaded. Enable it in php.ini\n");
}

@mkdir(__DIR__ . '/public/icons', 0755, true);

function makeIcon(int $size): void {
    $img = imagecreatetruecolor($size, $size);
    imagealphablending($img, true);
    imagesavealpha($img, true);

    // Brand green background
    $bg = imagecolorallocate($img, 0, 105, 76);       // #00694C
    imagefilledrectangle($img, 0, 0, $size, $size, $bg);

    // Lighter green circle (subtle)
    $circle = imagecolorallocatealpha($img, 255, 255, 255, 100);
    imagefilledellipse($img, (int)($size*0.5), (int)($size*0.42), (int)($size*0.7), (int)($size*0.7), $circle);

    // White text "AS"
    $white = imagecolorallocate($img, 255, 255, 255);
    $font  = 5; // built-in GD font

    $text1 = 'AS';
    $tw1   = imagefontwidth($font) * strlen($text1);
    $th1   = imagefontheight($font);
    $x1    = (int)(($size - $tw1) / 2);
    $y1    = (int)($size * 0.33);
    imagestring($img, $font, $x1, $y1, $text1, $white);

    $text2 = 'Maligai';
    $tw2   = imagefontwidth(3) * strlen($text2);
    $x2    = (int)(($size - $tw2) / 2);
    $y2    = (int)($size * 0.55);
    imagestring($img, 3, $x2, $y2, $text2, $white);

    $path = __DIR__ . "/public/icons/icon-{$size}.png";
    imagepng($img, $path);
    imagedestroy($img);
    echo "✅ icon-{$size}.png\n";
}

makeIcon(192);
makeIcon(512);
makeIcon(180);
echo "Done! Icons saved to public/icons/\n";
