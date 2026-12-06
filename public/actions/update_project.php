<?php

require_once  '../../src/lib/users.php';
require_once  '../../src/lib/projects.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Should not be called with something else than post method";
    exit;
}

$uuid        = $_POST["uuid"] ?? null;
$project_id  = (int) ($_POST["project_id"] ?? 0);
$title       = trim($_POST["title"] ?? '');
$description = trim($_POST["desc"] ?? '');
$is_public   = isset($_POST["public"]);

if ($project_id <= 0 || $title === '' || $description === '') {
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

    // make sure the project is really this users
    if (project_get($project_id, $user_id) === null) {
        http_response_code(404);
        echo "Project not found.";
        exit;
    }

    project_update($project_id, $user_id, $title, $description, $is_public);

    header('Location: /project_edit.php?' . http_build_query(['uuid' => $uuid, 'id' => $project_id]));
    exit;

} catch (RuntimeException $e) {
    http_response_code($e->getCode() ?: 400);
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Internal server error.";
}
