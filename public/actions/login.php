<?php

require_once  '../../src/lib/users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Should not be called with something else than post method";
    exit;
}

$username = trim($_POST["username"] ?? '');
$password = $_POST["password"] ?? '';

if ($username === '' || $password === '') {
    http_response_code(400);
    echo "Username and password are required.";
    exit;
}

try {
    $user = user_login($username, $password);

    if ($user === null) {
        http_response_code(401);
        echo "Incorrect username or password.";
        exit;
    }

    $uuid = session_uuid_for_user((int) $user['id']);

    header('Location: /main_menu.php?uuid=' . urlencode($uuid));
    exit;

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Internal server error.";
}
