<?php

require_once  'mysql_err.php';
require_once  'db.php';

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
        if ($exception->getCode() === mysqli_error_code::duplicate_entry->value) {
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

/**
 * Returns the users session uuid as a string creating the session row
 * if the user dont have one yet
 */
function session_uuid_for_user(int $user_id): string {
    $mysql = db();

    $mysql->execute_query(
        'INSERT INTO Sessions (id, user_id) VALUES (UUID_TO_BIN(UUID()), ?) ' .
        'ON DUPLICATE KEY UPDATE user_id = user_id',
        [$user_id]
    );

    $row = $mysql->execute_query(
        'SELECT BIN_TO_UUID(id) AS id FROM Sessions WHERE user_id = ?',
        [$user_id]
    )->fetch_assoc();

    return $row['id'];
}

/**
 * turns a uuid from the url form into a user id
 * returns null if the uuid is missing malformed or doesnt exist
 */
function user_id_from_uuid(?string $uuid): ?int {
    // check the format first.
    if (!is_string($uuid) ||
        !preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $uuid)) { //THIS WAS ANNOYING
        return null;
    }

    $row = db()->execute_query(
        'SELECT user_id FROM Sessions WHERE id = UUID_TO_BIN(?)',
        [$uuid]
    )->fetch_assoc();

    return $row ? (int) $row['user_id'] : null;
}
