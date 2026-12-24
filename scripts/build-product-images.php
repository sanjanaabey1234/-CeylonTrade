<?php

/*
 * Turns the originals in Ceylon_Trade_Product_Images into square, web-sized files:
 *   public/img/products/{department}/{subcategory}-{n}.webp       (640 px)
 *   public/img/products/{department}/{subcategory}-{n}-s.webp     (160 px)
 * Run again after adding or replacing originals:  php scripts/build-product-images.php
 * Optional arguments "part of" split the work: php scripts/build-product-images.php 0 4
 */

require __DIR__.'/../vendor/autoload.php';

use App\Support\Catalog;
use App\Support\ProductPhotos;

ini_set('memory_limit', '1G');
$root = __DIR__.'/../Ceylon_Trade_Product_Images/';
[$part, $of] = [(int) ($argv[1] ?? 0), (int) ($argv[2] ?? 1)];
$bySlug = array_flip(array_map(fn ($d) => $d['name'], Catalog::departments()));

$csv = fopen($root.'Image_sources.csv', 'r');
fgetcsv($csv, 0, ',', '"', '');
$count = [];
$i = 0;
while ($row = fgetcsv($csv, 0, ',', '"', '')) {
    [$main, $sub, , , $file] = $row;
    $dept = $bySlug[$main];
    $n = $count[$main.$sub] = ($count[$main.$sub] ?? 0) + 1;
    if ($i++ % $of !== $part) {
        continue;
    }
    $src = imagecreatefromstring(file_get_contents($root.$file));
    imagepalettetotruecolor($src);
    [$w, $h] = [imagesx($src), imagesy($src)];

    // A plain backdrop (or a book cover) is padded to a square; a scene is cropped to one.
    $edge = [];
    foreach ([[0, 0], [1, 0], [0, 1], [1, 1], [.5, 0], [0, .5], [1, .5], [.5, 1]] as [$x, $y]) {
        $c = imagecolorsforindex($src, imagecolorat($src, (int) ($x * ($w - 1)), (int) ($y * ($h - 1))));
        $edge[] = $c['alpha'] > 60 ? [255, 255, 255] : [$c['red'], $c['green'], $c['blue']];
    }
    $corners = array_slice($edge, 0, 4);
    $spread = max(array_map(fn ($ch) => max(array_column($corners, $ch)) - min(array_column($corners, $ch)), [0, 1, 2]));
    $plain = $spread < 14 && min(array_merge(...$corners)) > 200;
    $bg = $plain ? array_map(fn ($ch) => (int) round(array_sum(array_column($corners, $ch)) / 4), [0, 1, 2]) : [241, 239, 234];
    $pad = $plain || in_array($sub, ['Fiction', 'Non-fiction', 'Children’s books'], true);

    foreach ([640 => ['', 76], 160 => ['-s', 70]] as $size => [$suffix, $quality]) {
        $out = imagecreatetruecolor($size, $size);
        imagefill($out, 0, 0, imagecolorallocate($out, ...$bg));
        if ($pad) {
            $q = $size / max($w, $h) * ($plain ? 1 : .9);
            imagecopyresampled($out, $src, (int) (($size - $w * $q) / 2), (int) (($size - $h * $q) / 2), 0, 0, (int) round($w * $q), (int) round($h * $q), $w, $h);
        } else {
            $side = min($w, $h);
            imagecopyresampled($out, $src, 0, 0, (int) (($w - $side) / 2), (int) (($h - $side) * .3), $size, $size, $side, $side);
        }
        $to = __DIR__.'/../public'.str_replace('.webp', $suffix.'.webp', ProductPhotos::path($dept, $sub, $n));
        is_dir(dirname($to)) || mkdir(dirname($to), 0755, true);
        imagewebp($out, $to, $quality);
    }
}
echo "Done: part $part of $of\n";
