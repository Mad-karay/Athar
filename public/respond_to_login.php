<?php

require_once "../src/lib/mysql_err.php";
if ($_SERVER["REQUEST_METHOD"] != "POST") {
  echo "Should not be called with something else than post method";
  die;
} 

$username = $_POST["username"];
$password = $_POST["password"];

try {
  $db = new mysqli(getenv("DB_HOST") , getenv("MYSQL_USER") , getenv("MYSQL_PASSWORD") , getenv("MYSQL_DATABASE"));
  $result = $db->execute_query("SELECT name , password_hash FROM Users WHERE name = ? AND password_hash = ?" , [$username , $password]);

  echo '<p>Login Successfuly switching Go to <a href="main-menu.html">main page</a>?</p>';
} catch(mysqli_sql_exception $exception) {
  $errcode = $exception->getCode();
  if($errcode == mysqli_error_code::empty_query) {
    echo "<p>Incorrect username or password please reenter before proceding</p>";
    die;
  }
  throw $exception;
}

