<?php

function db(): mysqli {
    static $conn = null;

    if($conn === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conn = new mysqli(getenv("DB_HOST") , getenv("MYSQL_USER") , getenv("MYSQL_PASSWORD") , getenv("MYSQL_DATABASE"));
        $conn->set_charset("utf8mb4");
    }

    return $conn;
}
