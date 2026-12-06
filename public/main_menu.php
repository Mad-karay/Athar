<?php
require_once '../src/lib/users.php';
//an idea to clean up the url
if (!function_exists('e')) {
    function e(?string $s): string {
        return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
    }
}

$uuid = (isset($_GET['uuid']) && is_string($_GET['uuid'])) ? $_GET['uuid'] : '';

$error = null;
$user_name = '';
$projects = [];

try {
    $user_id = user_id_from_uuid($uuid);

    if ($user_id === null) {
        http_response_code(401);
        $error = 'Please login normally.';
    } else {
        $mysql = db();

        $user_name = $mysql->execute_query(
            'SELECT name FROM Users WHERE id = ?',
            [$user_id]
        )->fetch_assoc()['name'] ?? '';

        $projects = $mysql->execute_query(
            'SELECT id, title, description, is_public FROM Projects WHERE user_id = ? ORDER BY id',
            [$user_id]
        )->fetch_all(MYSQLI_ASSOC);
    }
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    $error = 'Something went wrong. Please try again later.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Athar - Main Menu</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/app.js" defer></script>
</head>

<body>
  <?php if ($error !== null): ?>
    <p class="error"><?= e($error) ?></p>
    <a href="index.html">Go to login</a>
  <?php else: ?>
    <h1>Welcome <?= e($user_name) ?></h1>

    <a href="create_project.html?<?= e(http_build_query(['uuid' => $uuid])) ?>"><button>Add Project</button></a>
    <hr>

    <input type="search" id="search" placeholder="search projects...">

    <fieldset>
      <legend>projects</legend>
      <table>
        <tr>
          <th>No</th>
          <th>Title</th>
          <th class="desc">Description</th>
          <th>Public?</th>
          <th>Actions</th>
        </tr>
        <?php foreach ($projects as $i => $row): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td>
              <a href="project_view.php?<?= e(http_build_query(['uuid' => $uuid, 'id' => (int) $row['id']])) ?>">
                <?= e($row['title']) ?>
              </a>
            </td>
            <td class="desc"><?= e($row['description']) ?></td>
            <td><?= $row['is_public'] ? '✅' : '❌' ?></td>
            <td>
              <form action="project_edit.php" method="get">
                <input type="hidden" name="uuid" value="<?= e($uuid) ?>">
                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                <button>Edit</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </fieldset>
  <?php endif; ?>
</body>

</html>
