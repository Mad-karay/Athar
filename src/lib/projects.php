<?php

require_once  'mysql_err.php';
require_once  'db.php';

function project_create(int $user_id, string $title, string $description, bool $is_public): int {
    try {
        $mysql = db();

        $mysql->execute_query(
            'INSERT INTO Projects (user_id, title, description, is_public) VALUES (?, ?, ?, ?)',
            [$user_id, $title, $description, (int) $is_public]
        );

        return (int) $mysql->insert_id;

    } catch (mysqli_sql_exception $exception) {
        if ($exception->getCode() === mysqli_error_code::duplicate_entry->value) {
            throw new RuntimeException('Project already registered.', 409);
        }
        throw $exception;
    }
}

function project_get(int $project_id, int $user_id): ?array {
    $project = db()->execute_query(
        'SELECT id, title, description, is_public FROM Projects WHERE id = ? AND user_id = ?',
        [$project_id, $user_id]
    )->fetch_assoc();

    return $project ?: null;
}

function project_update(int $project_id, int $user_id, string $title, string $description, bool $is_public): void {
    try {
        db()->execute_query(
            'UPDATE Projects SET title = ?, description = ?, is_public = ? WHERE id = ? AND user_id = ?',
            [$title, $description, (int) $is_public, $project_id, $user_id]
        );

    } catch (mysqli_sql_exception $exception) {
        if ($exception->getCode() === mysqli_error_code::duplicate_entry->value) {
            throw new RuntimeException('Project already registered.', 409);
        }
        throw $exception;
    }
}
