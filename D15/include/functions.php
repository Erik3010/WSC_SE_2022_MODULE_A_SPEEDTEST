<?php
session_start();

/**
 * This function checks to see if a user is logged in and will
 * redirect to the login page if required.
 */
function checkLogin()
{
    if (!$_COOKIE['logged_in']) {
        header('Location:' . ROOT_LEVEL . 'login.php');
        exit;
    }
}

/**
 * This method attempts to connect to the database and returns a PDO
 * connection object.
 *
 * @return PDO
 */
function dbConnect()
{
    try {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=wsc_se_2022_module_a_d15;charset=utf8',
            'root',
            ''
        );
        return $pdo;
    } catch (Exception $e) {
        die($e->getMessage());
    }
}

/**
 * This function returns an array of information about the user who
 * is logged in.
 *
 * @return mixed
 */
function userInfo()
{
    $logged_in_user = unserialize($_COOKIE['logged_in']);

    $pdo = dbConnect();
    $query = $pdo->prepare("SELECT * FROM users WHERE token = :token");
    $query->bindParam(":token", $logged_in_user['token']);
    $query->execute();

    return $query->fetch();
}
