<!DOCTYPE html>
<?php

$file_name = "game-state.json";
$row = 3;
$col = 3;

$player = "X";
$computer = "O";

$winner = null;

$board = [];
if (!file_exists($file_name)) initBoard();
else $board = json_decode(file_get_contents($file_name));

if (isset($_POST['update-board'])) {
    updateBoard();
} else if (isset($_POST['reset-board'])) {
    initBoard();
}

function initBoard()
{
    global $row, $col, $board;
    for ($y = 0; $y < $row; $y++) {
        for ($x = 0; $x < $col; $x++) {
            $board[$y][$x] = null;
        }
    }

    updateFile();
}

function updateFile()
{
    global $board, $file_name;

    $gameStateFile = fopen($file_name, "w");
    fwrite($gameStateFile, json_encode($board, JSON_PRETTY_PRINT));
    fclose($gameStateFile);
}

function isFull()
{
    global $board;

    foreach ($board as $row) {
        foreach ($row as $col) {
            if ($col === null) return false;
        }
    }

    return true;
}

function putCell($y, $x, $type)
{
    global $board, $winner;

    $board[$y][$x] = $type;
    $winner = getWinner();
}

function updateBoard()
{
    global $row, $col, $board, $player, $computer, $winner;

    $y = $_POST['y'];
    $x = $_POST['x'];

    putCell($y, $x, $player);

    if (!isFull() && $winner === null) {
        do {
            $computerY = rand(0, $row - 1);
            $computerX = rand(0, $col - 1);
        } while ($board[$computerY][$computerX] !== null);
        putCell($computerY, $computerX, $computer);
    }

    updateFile();
}

function inBounds($y, $x)
{
    global $row, $col;
    return $y >= 0 && $y < $row && $x >= 0 && $x < $col;
}

function getWinner()
{
    global $board;

    $directions = [
        [-1, 0],
        [-1, 1],
        [0, 1],
        [1, 1],
        [1, 0],
        [1, -1],
        [0, -1],
        [-1, -1]
    ];

    foreach ($board as $y => $row) {
        foreach ($row as $x => $col) {
            foreach ($directions as $dir) {
                $dirY = $dir[0];
                $dirX = $dir[1];

                $count = 0;
                $nextY = $y;
                $nextX = $x;
                while ($col !== null && inBounds($nextY, $nextX) && $board[$nextY][$nextX] === $col) {
                    $nextY += $dirY;
                    $nextX += $dirX;

                    $count++;
                }

                if ($count > 2) {
                    return $col;
                }
            }
        }
    }

    return null;
}

?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D3</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div id="app">
        <h1>Tic Tac Toe</h1>
        <div class="game">
            <?php if ($winner) : ?>
                <div class="winner">
                    <span><?= $winner ?></span> Win!
                </div>
            <?php endif ?>
            <div class="board">
                <?php foreach ($board as $y => $row) : ?>
                    <?php foreach ($row as $x => $col) : ?>
                        <form action="" method="POST" class="cell">
                            <input type="hidden" name="y" value="<?= $y ?>">
                            <input type="hidden" name="x" value="<?= $x ?>">
                            <button type="submit" name="update-board" value="update" <?= ($board[$y][$x] !== null || $winner) ? 'disabled' : '' ?>>
                                <?= $board[$y][$x] ?>
                            </button>
                        </form>
                    <?php endforeach; ?>
                <?php endforeach ?>
            </div>
            <form action="" method="POST">
                <button class="btn-reset" type="submit" name="reset-board" value="reset">Reset</button>
            </form>
        </div>
    </div>
</body>

</html>