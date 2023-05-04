<?php

$correct = 0;
function getCSVData($file_name)
{
    $data = [];
    $file = fopen($file_name, "r");
    while (!feof($file)) {
        $data[] = fgetcsv($file);
    }
    fclose($file);

    return $data;
}

function flatArray($array)
{
    return array_reduce($array, function ($acc, $item) {
        return array_merge($acc, $item);
    }, []);
}

$actual_answer = flatArray(getCSVData("csv/actual_answer.csv"));
$submitted_answer = flatArray(getCSVData("csv/submitted_answer.csv"));

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D1</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="app">
        <h2>Answer Checker</h2>

        <table border="1">
            <thead>
                <tr>
                    <th>Question</th>
                    <th>Actual Answer</th>
                    <th>Submitted Answer</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($actual_answer as $key => $answer) :
                    if ($submitted_answer[$key] === $answer) $correct++;
                ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= $answer ?></td>
                        <td><?= $submitted_answer[$key] ?? "" ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <p class="output">Score: <?= $correct ?>/<?= count($actual_answer) ?></p>
    </div>
</body>

</html>