<?php

$db = new mysqli(getenv("DB_HOST") , getenv("MYSQL_USER") , getenv("MYSQL_PASSWORD") , getenv("MYSQL_DATABASE") );
$results =  $db->execute_query("SELECT * FROM Projects");

foreach ($results as $row ) {
  printf("<p>Table id: %d</p>", $row["id"]);
  printf("<p>Table Title: %s</p>", $row["title"]);
  printf("<p>Table Public: %d</p>", $row["is_public"]);
  echo "<hr>";
}
?>
