<?php
require_once '../src/lib/users.php';
require_once '../src/lib/projects.php';
require_once '../src/lib/blocks.php';

// escape anything that goes into HTML
if (!function_exists('e')) {
    function e(?string $s): string {
        return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
    }
}

$uuid = (isset($_GET['uuid']) && is_string($_GET['uuid'])) ? $_GET['uuid'] : '';
$id   = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$project = null;
$blocks = [];
$error = null;

try {
    $user_id = user_id_from_uuid($uuid);

    if ($user_id === null) {
        http_response_code(401);
        $error = 'Please login normally.';
    } elseif ($id === false || $id === null) {
        http_response_code(400);
        $error = 'Invalid project id.';
    } else {
        // only the owner allowed to edit
        $project = project_get($id, $user_id);

        if ($project === null) {
            http_response_code(404);
            $error = 'Project not found.';
        } else {
            $blocks = block_list($id);
        }
    }
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    $error = 'Something went wrong. Please try again later.';
}

function link_to(string $page, array $params): string {
    return e($page . '?' . http_build_query($params));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Athar - Edit <?= $error !== null ? 'Project' : e($project['title']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
</head>

<body>
    <?php if ($error !== null): ?>
        <a href="index.html">&larr; Login</a>
        <hr>
        <p class="error"><?= e($error) ?></p>
    <?php else: ?>
        <a href="<?= link_to('project_view.php', ['uuid' => $uuid, 'id' => (int) $project['id']]) ?>">&larr; Back to project</a>
        <hr>

        <h1>Editing: <?= e($project['title']) ?></h1>

        <form action="actions/update_project.php" method="post">
            <input type="hidden" name="uuid" value="<?= e($uuid) ?>">
            <input type="hidden" name="project_id" value="<?= (int) $project['id'] ?>">
            <fieldset>
                <legend>project info</legend>
                <label>Project title: <input type="text" name="title" value="<?= e($project['title']) ?>" required></label>
                <label>Description: <input type="text" name="desc" value="<?= e($project['description']) ?>" required></label>
                <label>Public: <input type="checkbox" name="public" <?= $project['is_public'] ? 'checked' : '' ?>></label>
                <input type="submit" value="Save">
            </fieldset>
        </form>

        <form action="actions/add_block.php" method="post">
            <input type="hidden" name="uuid" value="<?= e($uuid) ?>">
            <input type="hidden" name="project_id" value="<?= (int) $project['id'] ?>">
            <fieldset>
                <legend>add text</legend>
                <label>Text: <textarea name="content" rows="4" required></textarea></label>
                <input type="submit" value="Add">
            </fieldset>
        </form>

        <form action="actions/add_media.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="uuid" value="<?= e($uuid) ?>">
            <input type="hidden" name="project_id" value="<?= (int) $project['id'] ?>">
            <fieldset>
                <legend>add image or video or sound</legend>
                <label>File: <input type="file" name="media" accept="image/jpeg,image/png,image/gif,image/webp,video/mp4,video/webm,audio/mpeg,audio/ogg,audio/wav" required></label>
                <div id="preview"></div>
                <label>Caption: <input type="text" name="caption"></label>
                <input type="submit" value="Upload">
            </fieldset>
        </form>

        <h2>Blocks</h2>
        <?php if (count($blocks) === 0): ?>
            <p>No blocks yet.</p>
        <?php endif; ?>

        <?php foreach ($blocks as $block): ?>
            <form action="actions/move_block.php" method="post">
                <input type="hidden" name="uuid" value="<?= e($uuid) ?>">
                <input type="hidden" name="project_id" value="<?= (int) $project['id'] ?>">
                <input type="hidden" name="block_id" value="<?= (int) $block['id'] ?>">

                <fieldset>
                <legend><?= e($block['type']) ?></legend>
                <?php if ($block['type'] === 'text'): ?>
                    <p><?= nl2br(e($block['content'])) ?></p>
                <?php elseif ($block['type'] === 'image'): ?>
                    <img src="<?= e($block['file_path']) ?>" alt="<?= e($block['content']) ?>" style="max-width: 300px;">
                    <p><?= e($block['content']) ?></p>
                <?php elseif ($block['type'] === 'video'): ?>
                    <video src="<?= e($block['file_path']) ?>" controls style="max-width: 300px;"></video>
                    <p><?= e($block['content']) ?></p>
                <?php elseif ($block['type'] === 'audio'): ?>
                    <audio src="<?= e($block['file_path']) ?>" controls></audio>
                    <p><?= e($block['content']) ?></p>
                <?php endif; ?>

                <button name="direction" value="up">&uarr;</button>
                <button name="direction" value="down">&darr;</button>
                <button formaction="actions/delete_block.php" onclick="return confirm('Delete this block?')">Delete</button>
                </fieldset>
            </form>
        <?php endforeach; ?>
    <?php endif; ?>
</body>

</html>
