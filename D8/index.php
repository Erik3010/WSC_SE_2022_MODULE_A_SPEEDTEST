<?php

if (isset($_POST['submit'])) {
    $red = $_POST['red'];
    $green = $_POST['green'];
    $blue = $_POST['blue'];

    $hex = hexcolor($red, $green, $blue);
}

function hexcolor($red, $green, $blue)
{
    return sprintf("#%02x%02x%02x", $red, $green, $blue);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D8</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="app">
        <h1>RGB to HEX</h1>

        <form action="" method="POST">
            <div class="form-control">
                <label for="RGB">RGB</label>
                <input type="number" name="red" value="<?= @$_POST['red'] ?? '' ?>">
                <input type="number" name="green" value="<?= @$_POST['green'] ?? '' ?>">
                <input type="number" name="blue" value="<?= @$_POST['blue'] ?? '' ?>">
            </div>
            <button type="submit" name="submit" value="submit">Submit</button>
        </form>
        <p>Output: <span><?= strtoupper($hex ?? "") ?></span></p>
    </div>
</body>

</html>