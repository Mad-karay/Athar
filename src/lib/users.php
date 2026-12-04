<?php

require_once "mysql_err.php";
require_once "db.php";

function user_create(string $username, string $password): int {
    try {
        $mysql = db();
        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

        $mysql->execute_query(
            'INSERT INTO Users (name, password_hash) VALUES (?, ?)',
            [$username, $hashed_pass]
        );

        return (int) $mysql->insert_id;

    } catch (mysqli_sql_exception $exception) {
        if ($exception->getCode() === mysqli_error_code::duplicate_entry) {
            throw new RuntimeException('Username already taken.', 409);
        }
        throw $exception;
    }
}

function user_login(string $username, string $password): ?array {
    $mysql = db();

    $result = $mysql->execute_query(
        'SELECT id, name, password_hash FROM Users WHERE name = ? LIMIT 1',
        [$username]
    );

    $user = $result->fetch_assoc();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return null;
    }

    unset($user['password_hash']);
    return $user;
}
