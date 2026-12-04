<!DOCTYPE html>
<html>
  <head>
      <title>Redirection Page</title>
      <script></script>
  </head>
  <body>
  <?php
  require_once "../src/lib/mysql_err.php";
  require_once "../src/lib/users.php";

  if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo "Should not be called with something else than post method";
    die;
  } 
 $mysql = db();
 $user_row = user_login( $_POST["username"] , $_POST["password"]);
 $session_row = $mysql->execute_query("SELECT BIN_TO_UUID(id) as id FROM Sessions WHERE user_id = ?" , [$user_row["id"]]);
 
 $session_uuid = ($session_row->num_rows == 1) ? 
                  $session_row->fetch_assoc()["id"] : 
                  $mysql->execute_query("INSERT INTO Sessions VALUES (UUID_TO_BIN(UUID()) , ?)" , [$user_row["id"]])["id"];

 if(is_null($user_row)) {
  die;
  }
  echo "<p>Login Successfuly switching Go to <a href='main_menu.php?uuid=$session_uuid'>main page</a>?</p>";
  ?>
  </body>
</html>