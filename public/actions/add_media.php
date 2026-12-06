<?php

require_once '../../src/lib/users.php';
require_once '../../src/lib/projects.php';
require_once '../../src/lib/blocks.php';

$allowed = [
    'image/jpeg' => ['image', 'jpg'],
    'image/png'  => ['image', 'png'],
    'image/gif'  => ['image', 'gif'],
    'image/webp' => ['image', 'webp'],
    'video/mp4'  => ['video', 'mp4'],
    'video/webm' => ['video', 'webm'],
    'audio/mpeg' => ['audio', 'mp3'],
    'audio/ogg'  => ['audio', 'ogg'],
    'audio/wav'  => ['audio', 'wav'],
    'audio/x-wav' => ['audio', 'wav'],
];
$max_bytes = 50 * 1024 * 1024;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Should not be called with something else than post method";
    exit;
}

if (empty($_POST) && empty($_FILES) && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    http_response_code(413);
    echo "File is too large.";
    exit;
}

$uuid       = $_POST["uuid"] ?? null;
$project_id = (int) ($_POST["project_id"] ?? 0);
$caption    = trim($_POST["caption"] ?? '');
$file       = $_FILES["media"] ?? null;

if ($project_id <= 0 || $file === null) {
    http_response_code(400);
    echo "Project and file are required.";
    exit;
}

try {
    $user_id = user_id_from_uuid($uuid);

    if ($user_id === null) {
        http_response_code(401);
        echo "Session not found. Please login again.";
        exit;
    }

    if (project_get($project_id, $user_id) === null) {
        http_response_code(404);
        echo "Project not found.";
        exit;
    }

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > $max_bytes) {
        http_response_code(413);
        echo "File is too large.";
        exit;
    }
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        http_response_code(400);
        echo "Please choose a file.";
        exit;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo "Upload failed.";
        exit;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        http_response_code(415);
        echo "Only JPG, PNG, GIF, WEBP, MP4, WEBM, MP3, OGG and WAV files are allowed.";
        exit;
    }

    [$type, $extension] = $allowed[$mime];

    $folder = 'uploads/' . $project_id;
    $dir    = __DIR__ . '/../' . $folder;

    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        throw new RuntimeException("Could not create the folder $dir");
    }

    $name = bin2hex(random_bytes(16)) . '.' . $extension;

    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        throw new RuntimeException("Could not save the file in $dir");
    }

    try {
        block_add_media($project_id, $type, $folder . '/' . $name, $caption);
    } catch (Throwable $e) {
        unlink($dir . '/' . $name);
        throw $e;
    }

    header('Location: /project_edit.php?' . http_build_query(['uuid' => $uuid, 'id' => $project_id]));
    exit;

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Internal server error.";
}
