<?php

require_once "../../src/lib/mysql_err.php";
require_once "../../src/lib/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Should not be called with something else than post method";
    die;
}

$username = trim($_POST["username"]);
$password = $_POST["password"];

if ($username === '' || $password === '') {
    echo "Username and password are required.";
    die;
}

try {
    $user = user_login($username, $password);

    if ($user === null) {
        echo "Incorrect username or password.";
        die;
    }

    echo (
        'redirect /main_menu.html'
    );

} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "Internal server error.";
}
