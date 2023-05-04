<?php

$evenNumbers = [];

if (isset($_POST['submit'])) {
    $numbers = explode("\n", $_POST['numbers']);

    foreach ($numbers as $number) {
        $number = trim($number);
        if (is_numeric($number) && $number % 2 === 0) {
            $evenNumbers[] = $number / 2;
        }
    }
    sort($evenNumbers);
}

$formattedNumbers = "";
foreach ($evenNumbers as $key => $number) {
    $formattedNumbers .= $number;
    if ($key !== count($evenNumbers)) $formattedNumbers .= "\n";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D9</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="app">
        <h1>List of Even Numbers</h1>
        <form action="" method="POST">
            <div class="form-control">
                <label for="textarea">List of numbers (one per line)</label>
                <textarea name="numbers" id="numbers" cols="50" rows="10"><?= $formattedNumbers ?></textarea>
            </div>
            <button type="submit" name="submit" value="submit">Submit</button>
        </form>
    </div>
</body>

</html>