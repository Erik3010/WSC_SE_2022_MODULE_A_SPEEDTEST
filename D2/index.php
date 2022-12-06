<?php

$factor = @$_GET['factor'] ?? 2;
$array = range(1, 40);

$modified_array = array_map(function ($num) use ($factor) {
    return $num % $factor === 0 ? "$num is a multiple of $factor" : $num;
}, $array);

echo "<pre>";
print_r($modified_array);
echo "</pre>";
