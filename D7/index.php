<?php

$date1 = $_GET['date1'];
$date2 = $_GET['date2'];

$start = new DateTime($date1);
$end = new DateTime($date2);

$diff = $end->diff($start)->format("%a");
echo $diff;
