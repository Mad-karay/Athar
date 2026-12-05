<?php
require_once '../src/lib/users.php';
require_once '../src/lib/projects.php';
require_once '../src/lib/blocks.php';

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
        // only the owner can open the edit page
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
    <title>Athar - Edit <?= $error !== null ? 'Project' : e($project['title']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php if ($error !== null): ?>
        <a href="index.html">&larr; Login</a>
        <hr>
        <p><?= e($error) ?></p>
    <?php else: ?>
        <a href="<?= link_to('project_view.php', ['uuid' => $uuid, 'id' => (int) $project['id']]) ?>">&larr; Back to project</a>
        <hr>

        <h1>Editing: <?= e($project['title']) ?></h1>

        <h2>Add text</h2>
        <form action="actions/add_block.php" method="post">
            <input type="hidden" name="uuid" value="<?= e($uuid) ?>">
            <input type="hidden" name="project_id" value="<?= (int) $project['id'] ?>">
            <label>Text: <textarea name="content" rows="4" required></textarea></label>
            <input type="submit" value="Add">
        </form>
        <hr>

        <h2>Blocks</h2>
        <?php if (count($blocks) === 0): ?>
        <?php endif; ?>

        <?php foreach ($blocks as $block): ?>
            <!-- One form per block; each button picks which action it sends to. -->
            <form action="actions/move_block.php" method="post">
                <input type="hidden" name="uuid" value="<?= e($uuid) ?>">
                <input type="hidden" name="project_id" value="<?= (int) $project['id'] ?>">
                <input type="hidden" name="block_id" value="<?= (int) $block['id'] ?>">

                <?php if ($block['type'] === 'text'): ?>
                    <p><?= nl2br(e($block['content'])) ?></p>
                <?php else: ?>
                    <p>[<?= e($block['type']) ?> block]</p>
                <?php endif; ?>

                <button name="direction" value="up">&uarr;</button>
                <button name="direction" value="down">&darr;</button>
                <button formaction="actions/delete_block.php" onclick="return confirm('Delete this block?')">Delete</button>
            </form>
            <hr>
        <?php endforeach; ?>
    <?php endif; ?>
</body>

</html>
