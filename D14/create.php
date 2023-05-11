<?php
require_once "HtmlToDoc.class.php";

$htmlToDoc = new HTML_TO_DOC();
if (isset($_POST['title']) && isset($_POST['description'])) {
    $html = "
        <h1>{$_POST['title']}</h1>
        <p>{$_POST['description']}</p>
    ";
    $htmlToDoc->createDoc($html, "{$_POST['title']}.doc", true);
}
