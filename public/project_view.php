<?php
require_once '../src/lib/db.php';
require_once '../src/lib/blocks.php';

if (!function_exists('e')) {
    function e(?string $s): string {
        return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
    }
}

$uuid = $_GET['uuid'] ?? null;
$id   = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$project = null;
$other_projects = [];
$blocks = [];
$error = null;

$uuid_ok = is_string($uuid)
    && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $uuid);

if (!$uuid_ok) {
    http_response_code(400);
    $error = 'Please login normally.';
} elseif ($id === false || $id === null) {
    http_response_code(400);
    $error = 'Invalid project id.';
} else {
    try {
        $mysql = db();

        $session = $mysql->execute_query(
            'SELECT user_id FROM Sessions WHERE id = UUID_TO_BIN(?)',
            [$uuid]
        )->fetch_assoc();

        if ($session === null) {
            http_response_code(401);
            $error = 'Session not found. Please login again.';
        } else {
            $user_id = (int) $session['user_id'];

            $project = $mysql->execute_query(
                'SELECT id, title, description, is_public FROM Projects WHERE id = ? AND user_id = ?',
                [$id, $user_id]
            )->fetch_assoc();

            if ($project === null) {
                http_response_code(404);
                $error = 'Project not found.';
            } else {
                $other_projects = $mysql->execute_query(
                    'SELECT id, title FROM Projects WHERE user_id = ? AND id <> ? ORDER BY id',
                    [$user_id, $id]
                )->fetch_all(MYSQLI_ASSOC);

                $blocks = block_list($id);
            }
        }
    } catch (mysqli_sql_exception $exception) {
        error_log($exception->getMessage());
        http_response_code(500);
        $error = 'Something went wrong. Please try again later.';
    }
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
    <title>Athar - <?= $error !== null ? 'Project' : e($project['title']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php if ($uuid_ok): ?>
        <a href="<?= link_to('main_menu.php', ['uuid' => $uuid]) ?>">&larr; Back</a>
    <?php else: ?>
        <a href="index.html">&larr; Login</a>
    <?php endif; ?>
    <hr>

    <?php if ($error !== null): ?>
        <p class="error"><?= e($error) ?></p>
    <?php else: ?>
        <h1><?= e($project['title']) ?></h1>
        <p><strong>Description:</strong> <?= e($project['description']) ?></p>
        <p><strong>Public:</strong> <?= $project['is_public'] ? 'Yes ✅' : 'No ❌' ?></p>
        <p><a href="<?= link_to('project_edit.php', ['uuid' => $uuid, 'id' => (int) $project['id']]) ?>">Edit project</a></p>

        <?php foreach ($blocks as $block): ?>
            <?php if ($block['type'] === 'text'): ?>
                <p><?= nl2br(e($block['content'])) ?></p>
            <?php elseif ($block['type'] === 'image'): ?>
                <figure>
                    <img src="<?= e($block['file_path']) ?>" alt="<?= e($block['content']) ?>" style="max-width: 100%;">
                    <?php if ($block['content'] !== null && $block['content'] !== ''): ?>
                        <figcaption><?= e($block['content']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php elseif ($block['type'] === 'video'): ?>
                <figure>
                    <video src="<?= e($block['file_path']) ?>" controls style="max-width: 100%;"></video>
                    <?php if ($block['content'] !== null && $block['content'] !== ''): ?>
                        <figcaption><?= e($block['content']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php elseif ($block['type'] === 'audio'): ?>
                <figure>
                    <audio src="<?= e($block['file_path']) ?>" controls></audio>
                    <?php if ($block['content'] !== null && $block['content'] !== ''): ?>
                        <figcaption><?= e($block['content']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>
        <?php endforeach; ?>
        <hr>

        <h2>Other projects</h2>
        <?php if (count($other_projects) === 0): ?>
            <p>No other projects.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($other_projects as $row): ?>
                    <li>
                        <a href="<?= link_to('project_view.php', ['uuid' => $uuid, 'id' => (int) $row['id']]) ?>">
                            <?= e($row['title']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php endif; ?>
</body>

</html>
