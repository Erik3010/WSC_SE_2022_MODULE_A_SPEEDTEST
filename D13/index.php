<?php

if (isset($_POST['submit'])) {
    $base64 = $_POST['code'];

    base64_to_image($base64);
}

function base64_to_image($base64)
{
    $extension = explode("/", mime_content_type($base64))[1];
    $filename = "img/" . time() . ".$extension";

    $base64_content = explode(",", $base64)[1];
    $decoded = base64_decode($base64_content);

    if (!is_dir("img")) {
        mkdir("img");
    }
    file_put_contents($filename, $decoded);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D13</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="app">
        <h1>Base64 to Image</h1>
        <form action="" method="POST">
            <div class="form-control">
                <label for="code">Base64 Code:</label>
                <textarea name="code" id="code" cols="30" rows="10"></textarea>
            </div>
            <button type="submit" name="submit" value="submit">Convert</button>
        </form>
    </div>
</body>

</html>