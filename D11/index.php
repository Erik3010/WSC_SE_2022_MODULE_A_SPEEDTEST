<?php

class BarChart
{
    const Y_LABEL_COUNT = 5;

    public $data = [];
    public $y_label = [];
    public $highest_value = 0;

    public $width = 600;
    public $height = 400;

    public $canvas;
    public $colors = [];

    public $padding = ['x' => 40, 'y' => 50];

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

    public function getChartAreaHeight()
    {
        return $this->height - ($this->padding['y'] * 2);
    }

    public function getChartAreaWidth()
    {
        return $this->width - ($this->padding['x'] * 2);
    }

    public function getCanvasBottom()
    {
        return $this->height - $this->padding['y'];
    }

    public function render()
    {
        $max_y_position = max($this->y_label);
        $width = $this->getChartAreaWidth() / count($this->data);
        $bar_gap = 7;

        foreach ($this->data as $index => $data) {
            $startY = $data['value'] / $max_y_position * $this->getChartAreaHeight();
            $startX = ($this->padding['x'] + $index * $width);

            imagefilledrectangle(
                $this->canvas,
                $startX + $bar_gap,
                $this->getCanvasBottom() - $startY,
                ($startX + $width) - $bar_gap,
                $this->getCanvasBottom(),
                $this->getRandomColor()
            );

            // draw X axis label
            $letter_width = imagefontwidth(2);
            $letter_height = imagefontheight(2);
            $text_width = strlen($data['name']) * $letter_width;
            imagestring(
                $this->canvas,
                2,
                ($startX + $bar_gap) + ($width / 2 - $bar_gap) - ($text_width / 2),
                $this->getCanvasBottom() + ($letter_height / 2),
                $data['name'],
                $this->colors['black']
            );
        }

        // draw Y axis
        imageline($this->canvas, $this->padding['x'], $this->padding['y'], $this->padding['x'], $this->getCanvasBottom(), $this->colors['black']);
        $height_per_step = $this->getChartAreaHeight() / (count($this->y_label) - 1);

        $text_height = imagefontheight(4);
        foreach ($this->y_label as $index => $label) {
            imagestring(
                $this->canvas,
                4,
                10,
                ($this->getCanvasBottom() - ($index * $height_per_step)) - ($text_height / 2),
                $label,
                $this->colors['black']
            );
        }

        // draw X axis
        imageline(
            $this->canvas,
            $this->padding['x'],
            $this->getCanvasBottom(),
            $this->width - $this->padding['x'],
            $this->getCanvasBottom(),
            $this->colors['black']
        );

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
