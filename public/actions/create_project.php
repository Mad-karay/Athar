<?php

require_once  '../../src/lib/users.php';
require_once  '../../src/lib/projects.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Should not be called with something else than post method";
    exit;
}

$uuid        = $_POST["uuid"] ?? null;
$title       = trim($_POST["title"] ?? '');
$description = trim($_POST["desc"] ?? '');
$is_public   = isset($_POST["public"]);

if ($title === '' || $description === '') {
    http_response_code(400);
    echo "Title and Description are required.";
    exit;
}

try {
    $user_id = user_id_from_uuid($uuid);

    if ($user_id === null) {
        http_response_code(401);
        echo "Session not found. Please login again.";
        exit;
    }

    project_create($user_id, $title, $description, $is_public);

    header('Location: /main_menu.php?uuid=' . urlencode($uuid));
    exit;

} catch (RuntimeException $e) {
    http_response_code($e->getCode() ?: 400);
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Internal server error.";
}
