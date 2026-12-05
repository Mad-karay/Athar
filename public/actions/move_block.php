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
$direction  = $_POST["direction"] ?? '';

if ($project_id <= 0 || $block_id <= 0 || ($direction !== 'up' && $direction !== 'down')) {
    http_response_code(400);
    echo "Project, block and direction are required.";
    exit;
}

try {
    $user_id = user_id_from_uuid($uuid);

    if ($user_id === null) {
        http_response_code(401);
        echo "Session not found. Please login again.";
        exit;
    }

    block_move($block_id, $user_id, $direction);

    header('Location: /project_edit.php?' . http_build_query(['uuid' => $uuid, 'id' => $project_id]));
    exit;

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Internal server error.";
}
