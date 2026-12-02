<?php
require_once 'db.php';

function user_create(string $username, string $password): int {
    $pdo = db(); 

    $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

    $s_stmt = $pdo->prepare('INSERT INTO Users (name, password_hash) VALUES (?, ?)');
    try {
        $s_stmt->execute([$username, $hashed_pass]);
    } catch (PDOException $e) {
        if($e->errorInfo[1] === 1062){
            return -1;
        }
    }
        
    return $pdo->lastInserId();

}

