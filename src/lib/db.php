<?php
declare(strict_types=1);

function db(): PDO {
    static $pdo = null;
    $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    ];

    if($pdo === null){
       $pdo = new PDO(
            'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('MYSQL_DATABASE') . ';charset=utf8mb4',
            getenv('MYSQL_USER'),
            getenv('MYSQL_PASSWORD'),
            $options
        );   
    }

    return $pdo;
} 

