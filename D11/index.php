<?php

class BarChart
{
    const Y_LABEL_COUNT = 5;

    public $data = [];
    public $y_label = [];
    public $highest_value = 0;

    public $width = 700;
    public $height = 400;

    public $canvas;

    public $colors = [];

    public function __construct($data)
    {
        $this->data = $data;
        $this->generateYLabel();

        $this->canvas = imagecreatetruecolor($this->width, $this->height);

        $this->setupColors();
        $this->setupCanvas();
    }

    public function setupColors()
    {
        $this->colors['white'] = imagecolorallocate($this->canvas, 255, 255, 255);
        $this->colors['black'] = imagecolorallocate($this->canvas, 0, 0, 0);

        $this->colors['red'] = imagecolorallocate($this->canvas, 234, 153, 153);
        $this->colors['pink'] = imagecolorallocate($this->canvas, 213, 166, 189);
        $this->colors['blue'] = imagecolorallocate($this->canvas, 159, 197, 248);
        $this->colors['orange'] = imagecolorallocate($this->canvas, 249, 203, 156);
        $this->colors['purple'] = imagecolorallocate($this->canvas, 180, 167, 214);
        $this->colors['yellow'] = imagecolorallocate($this->canvas, 255, 229, 153);
        $this->colors['green'] = imagecolorallocate($this->canvas, 182, 215, 168);
    }

    public function setupCanvas()
    {
        imagefill($this->canvas, 0, 0, $this->colors['white']);
    }

    public function getRandomColor()
    {
        $color_name = array_keys($this->colors);
        unset($color_name[array_search('white', $color_name)]);
        unset($color_name[array_search('black', $color_name)]);


        shuffle($color_name);

        return $this->colors[$color_name[0]];
    }

    public function generateYLabel()
    {
        $this->highest_value = max(array_column($this->data, 'value'));

        $step = ceil(($this->highest_value / BarChart::Y_LABEL_COUNT) / 10) * 10;
        // if ($this->highest_value % BarChart::Y_LABEL_COUNT !== 0) {
        //     $step = ceil($step / 10) * 10;
        // }

        $this->y_label = range(0, $step * BarChart::Y_LABEL_COUNT, $step);
    }

    public function render()
    {
        $max_y_position = max($this->y_label);
        $width = 80;

        foreach ($this->data as $key => $data) {
            $startY = $data['value'] / $max_y_position * $this->height;
            imagefilledrectangle($this->canvas,  $key * $width, $this->height - $startY, $key * $width + $width, $this->height, $this->getRandomColor());
        }

        imageline($this->canvas, 10, 10, 10, $this->height - 10, $this->colors['black']);

        header('Content-Type: image/jpeg');
        imagejpeg($this->canvas);
        imagedestroy($this->canvas);
    }
}

$data = [
    ['name' => 'Charlotte', 'value' => 380],
    ['name' => 'Joshua', 'value' => 320],
    ['name' => 'Olivia', 'value' => 370],
    ['name' => 'Daisy', 'value' => 290],
    ['name' => 'Samuel', 'value' => 200],
    ['name' => 'Michael', 'value' => 430],
    ['name' => 'Sophie', 'value' => 470],
];
$chart = new BarChart($data);
$chart->render();
