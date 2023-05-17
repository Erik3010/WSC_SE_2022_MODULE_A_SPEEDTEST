<?php

/**
 * define the number of ../ to get to the root folder
 */
define('ROOT_LEVEL', '../');

/**
 * require the general functions file
 */
require(ROOT_LEVEL . 'include/functions.php');

/*
 * look up the user
 */

$rateLimitTime = 30;
$maxLoginAttempt = 3;

$pdo = dbConnect();
$query = $pdo->prepare("SELECT `id`, `username` FROM `users` WHERE `username`= :username");
$query->bindParam(':username', $_POST['username']);
$query->execute();

$user = $query->fetch();

/**
 * Check if the login attempts is more than 3 attempts
 */
if (isset($_SESSION['login_attempts']) && isset($_SESSION['last_login_attempts'])) {
    $diffTime = time() - $_SESSION['last_login_attempts'];
    if ($_SESSION['login_attempts'] >= $maxLoginAttempt && $diffTime <= $rateLimitTime) {
        $waitTime = $rateLimitTime - $diffTime;
        $_SESSION['error'] = "Too many login attempts. Try again in $waitTime seconds";
        header('Location:' . ROOT_LEVEL . 'login.php');
        exit;
    } else if ($_SESSION['login_attempts'] >= $maxLoginAttempt) {
        unset($_SESSION['login_attempts']);
        unset($_SESSION['last_login_attempts']);
    }
}

/*
 * if no user is found, redirect to the login page with an error,
 * otherwise, save the info in a cookie
 */
if (!$user || password_verify($_POST['password'], $user['password'])) {
    $lastLoginAttempts = $_SESSION['last_login_attempts'] ?? time();
    $diffTime = time() - $lastLoginAttempts;

    if ($diffTime > $rateLimitTime) {
        unset($_SESSION['login_attempts']);
    }

    $_SESSION['login_attempts'] = (($_SESSION['login_attempts'] ?? 0) + 1);
    $_SESSION['last_login_attempts'] = time();

    $remainingLoginAttempts = $maxLoginAttempt - $_SESSION['login_attempts'];
    $_SESSION['error'] = "Incorrect username or password. $remainingLoginAttempts login attempts left";

    header('Location:' . ROOT_LEVEL . 'login.php');
    exit;
} else {
    unset($_SESSION['login_attempts']);
    unset($_SESSION['last_login_attempts']);
    unset($_SESSION['error']);

    $token = md5($user['username']);

    $query = $pdo->prepare("UPDATE users SET token = :token WHERE id = :id");
    $query->bindParam(":token", $token);
    $query->bindParam(":id", $user['id']);
    $query->execute();

    setcookie('logged_in', serialize(['token' => $token]), 0, '/');
    header('Location:' . ROOT_LEVEL . 'index.php');
    exit;
}
