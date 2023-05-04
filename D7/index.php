<?php

if (isset($_GET['submit'])) {
    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];

    $start = new DateTime($date1);
    $end = new DateTime($date2);

    $diff = $end->diff($start)->format("%a days");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D7</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="app">
        <form action="" method="GET">
            <div class="form-control">
                <label for="date1">Start</label>
                <input type="date" name="date1" id="date1" value="<?= @$_GET['date1'] ?? '' ?>">
            </div>
            <div class="form-control">
                <label for="date2">End</label>
                <input type="date" name="date2" id="date2" value="<?= @$_GET['date2'] ?? '' ?>">
            </div>
            <button type="submit" name="submit" value="submit">Submit</button>
        </form>
        <?php if ($diff) : ?>
            <p>Output: <?= $diff ?></p>
        <?php endif ?>
    </div>
</body>

</html>