<!DOCTYPE html>
<html lang="en">

<head>
  <title>Athar- Main Menu</title>

</head>

<body>
  <?php
  require_once "../src/lib/db.php";
  $uuid = $_GET["uuid"];
  if (is_null($uuid)) {
    echo "Please Login Normally";
    die;
  }
  $user_row = db()->execute_query(
    "SELECT Users.name FROM Sessions JOIN Users ON Sessions.user_id = Users.id WHERE Sessions.id = UUID_TO_BIN(?)",
    [$uuid]
  )->fetch_assoc();
  printf("<h1>Welcome %s</h1>", $user_row["name"]);
  ?>
  <a href="create_project.html?uuid=<?= htmlspecialchars($uuid, ENT_QUOTES) ?>"><button>Add Project</button></a>
  <hr>
  <!-- Here will The Project list. -->
  <table>
    <tr>
      <th>No</th>
      <th>Title</th>
      <th>Description</th>
      <th>Public?</th>
    </tr>
    <?php
    require_once "../src/lib/db.php";
    require_once "../src/lib/users.php";

    $uuid = $_GET["uuid"];
    if (is_null($uuid)) {
      echo "Please Login Normally";
      die;
    }

    try {
      $mysql = db();
      $result = $mysql->execute_query(
        "SELECT Projects.id,title,description,is_public FROM Sessions JOIN Projects ON Sessions.user_id = Projects.user_id WHERE Sessions.id = UUID_TO_BIN(?)",
        [$uuid]
      );
      $i = 1;
      foreach ($result as $row) {
        $format = "<tr>" .
          "<td>%d</td>" .
          "<td><a onclick='window.location=\"project_view.php\"+window.location.search + \"&id=%d\"'>%s</a></td>" .
          "<td>%s</td>" .
          "<td>%s</td>" .
          "</tr>";
        $is_public_emoji = $row["is_public"] ? '✅' : '❌';
        printf($format, $i++, $row["id"], $row["title"], $row["description"], $is_public_emoji);
      }
    } catch (mysqli_sql_exception $exception) {
      printf("<script>alert('%s');</script>", $exception->getMessage());
    }
    ?>
  </table>
</body>

</html>
