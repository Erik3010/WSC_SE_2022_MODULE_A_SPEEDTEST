<?php

if (!file_exists('log.json')) {
    file_put_contents('log.json', json_encode([], JSON_PRETTY_PRINT));
}

$logs = json_decode(file_get_contents('log.json'));

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $content = $_POST['content'];

    $logs[] = ['name' => $name, 'content' => $content, 'date' => date('d M Y')];
    file_put_contents('log.json', json_encode($logs, JSON_PRETTY_PRINT));

    $logs = json_decode(file_get_contents('log.json'));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D17</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="app">
        <h1>Notice Board</h1>
        <form action="" method="POST">
            <div class="form-control">
                <label for="name">Name</label>
                <input type="text" name="name" id="name">
            </div>
            <div class="form-control">
                <label for="content">Content</label>
                <textarea name="content" id="content" cols="30" rows="10"></textarea>
            </div>
            <button type="submit" name="submit" value="submit">Submit</button>
        </form>
        <hr>
        <section>
            <h2>Posts</h2>
            <?php foreach ($logs as $log) : ?>
                <article>
                    <h3><?= $log->name ?></h3>
                    <small>Date: <?= $log->date ?></small>
                    <p><?= $log->content ?></p>
                </article>
            <?php endforeach  ?>
        </section>
    </div>
</body>

</html>