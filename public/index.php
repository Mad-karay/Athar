<?php
    $db = new mysqli(null , null, null, "athar" );
    $results = $db.execute_query("SELECT * FROM Project");
    
    foreach ($results as $row) {
      printf("<p>Project id: %d</p>" , $row["id"] );
      printf("<p>Project Title: %s</p>" , $row["title"] );
      printf("<p>public: %d</p>" , $row["is_public"] );
      echo "<hr>";
    }
?>
