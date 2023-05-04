<?php

if (isset($_POST['submit'])) {
    $newString = implode("", array_map(function ($letter) {
        if (!is_numeric($letter)) return $letter;
    }, str_split($_POST['text'])));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D10</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="app">
        <h2>Remove Number</h2>
        <form action="" method="POST">
            <input type="text" name="text" id="text" value="<?= $newString ?? '' ?>">
            <button type="submit" name="submit" value="submit">Remove Number</button>
        </form>
    </div>
</body>

</html>