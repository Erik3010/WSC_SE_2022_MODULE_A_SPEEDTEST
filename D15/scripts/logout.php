<?php

/**
 * define the number of ../ to get to the root folder
 */
define('ROOT_LEVEL', '../');

/**
 * require the general functions file
 */
require(ROOT_LEVEL . 'include/functions.php');


/**
 * remove token from database
 */
$logged_in_user = unserialize($_COOKIE['logged_in']);
$pdo = dbConnect();
$query = $pdo->prepare('UPDATE users SET token = NULL where token = :token');
$query->bindParam(':token', $logged_in_user['token']);
$query->execute();

/*
 * remove the user cookie info and redirect to the login page.
 */
setcookie('logged_in', '', time() - 3600, '/');
header('Location:' . ROOT_LEVEL . 'login.php');
