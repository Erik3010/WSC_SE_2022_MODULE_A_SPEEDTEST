<?php

if (isset($_GET['image'])) {
    $image_name = $_GET['image'];
    $image = imagecreatefromjpeg("media/$image_name");

    // $watermark = imagecreatefrompng("media/watermark.png");
    // $watermark_width = imagesx($watermark);
    // $watermark_height = imagesy($watermark);

    $image_width = imagesx($image);
    $image_height = imagesy($image);

    $rect_height = $image_width * 3 / 100;
    $watermark_color = imagecolorallocate($image, 255, 255, 255);
    imagefilledrectangle($image, 0, $image_height - $rect_height, $image_width, $image_height, $watermark_color);

    $font_size = 5;
    $text_color = imagecolorallocate($image, 0, 0, 0);
    imagestring($image, $font_size, $image_width - 150, $image_height - ($rect_height / 2) - $font_size, "WorldSkills", $text_color);

    // $margin = 50;
    // imagecopy($image, $watermark, ($image_width - $watermark_width) - $margin, ($image_height - $watermark_height) - $margin, 0, 0, $watermark_width, $watermark_height);

    header("Content-type: image/png");
    imagepng($image);
    imagedestroy($image);
}
