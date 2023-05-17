<?php

$videos = json_decode(@file_get_contents('videos.json')) ?? [];
?>

<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Video List Page</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="container">

        <h1 class="h2 py-5 text-center">Video List</h1>

        <div class="row">

            <?php foreach ($videos as $video) :
                if (!file_exists("previews/$video->preview.png")) {
                    imagepng(imagecreatefromgif("previews/$video->preview.gif"), "previews/$video->preview.png");
                }
            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-lg mb-4">
                        <div class="card-header py-3">
                            <span class="h6 fw-bold"><?= $video->title ?></span>
                        </div>
                        <img data-filename="<?= $video->preview ?>" src="previews/<?= $video->preview ?>.png" alt="preview media here" class="preview-img card-img rounded-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <i class="icon icon-clock me-2"></i>
                                <span class="me-3"><?= $video->duration ?></span>
                                <i class="icon icon-eye me-2"></i>
                                <span><?= number_format($video->views) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>

        </div>

    </div>

    <script src="main.js"></script>
</body>

</html>