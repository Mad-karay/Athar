<?php

require_once '../../src/lib/users.php';
require_once '../../src/lib/blocks.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Should not be called with something else than post method";
    exit;
}

$uuid       = $_POST["uuid"] ?? null;
$project_id = (int) ($_POST["project_id"] ?? 0);
$block_id   = (int) ($_POST["block_id"] ?? 0);

if ($project_id <= 0 || $block_id <= 0) {
    http_response_code(400);
    echo "Project and block are required.";
    exit;
}

try {
    $user_id = user_id_from_uuid($uuid);

    if ($user_id === null) {
        http_response_code(401);
        echo "Session not found. Please login again.";
        exit;
    }

    $file_path = block_delete($block_id, $user_id);

    if ($file_path === null) {
        http_response_code(404);
        echo "Block not found.";
        exit;
    }

    if ($file_path !== '' && str_starts_with($file_path, 'uploads/') && !str_contains($file_path, '..')) {
        $full_path = __DIR__ . '/../' . $file_path;
        if (is_file($full_path)) {
            unlink($full_path);
        }
    }

    header('Location: /project_edit.php?' . http_build_query(['uuid' => $uuid, 'id' => $project_id]));
    exit;

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Internal server error.";
}
