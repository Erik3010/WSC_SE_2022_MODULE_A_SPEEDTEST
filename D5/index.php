<?php

if (isset($_GET['image'])) {
    $image_name = $_GET['image'];
    $image = imagecreatefromjpeg("media/$image_name");
    $watermark = imagecreatefrompng("media/watermark.png");

    $watermark_width = imagesx($watermark);
    $watermark_height = imagesy($watermark);

    $image_width = imagesx($image);
    $image_height = imagesy($image);

    $margin = 50;

    imagecopy($image, $watermark, ($image_width - $watermark_width) - $margin, ($image_height - $watermark_height) - $margin, 0, 0, $watermark_width, $watermark_height);

    header("Content-type: image/png");
    imagepng($image);
    imagedestroy($image);
}
