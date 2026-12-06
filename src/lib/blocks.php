<?php

require_once __DIR__ . '/db.php';

function block_list(int $project_id): array {
    return db()->execute_query(
        'SELECT id, type, content, file_path FROM Blocks WHERE project_id = ? ORDER BY sort_order',
        [$project_id]
    )->fetch_all(MYSQLI_ASSOC);
}

function block_add_text(int $project_id, string $content): int {
    $mysql = db();

    // new block goes at the end: sort_order = (highest sort_order in this project) + 1
    $mysql->execute_query(
        "INSERT INTO Blocks (project_id, sort_order, type, content) " .
        "SELECT ?, COALESCE(MAX(sort_order), 0) + 1, 'text', ? FROM Blocks WHERE project_id = ?",
        [$project_id, $content, $project_id]
    );

    return (int) $mysql->insert_id;
}

function block_add_media(int $project_id, string $type, string $file_path, string $caption): int {
    $mysql = db();

    $mysql->execute_query(
        "INSERT INTO Blocks (project_id, sort_order, type, content, file_path) " .
        "SELECT ?, COALESCE(MAX(sort_order), 0) + 1, ?, ?, ? FROM Blocks WHERE project_id = ?",
        [$project_id, $type, $caption, $file_path, $project_id]
    );

    return (int) $mysql->insert_id;
}

function block_delete(int $block_id, int $user_id): ?string {
    $mysql = db();

    $block = $mysql->execute_query(
        'SELECT Blocks.file_path FROM Blocks ' .
        'JOIN Projects ON Blocks.project_id = Projects.id ' .
        'WHERE Blocks.id = ? AND Projects.user_id = ?',
        [$block_id, $user_id]
    )->fetch_assoc();

    if ($block === null) {
        return null;
    }

    $mysql->execute_query('DELETE FROM Blocks WHERE id = ?', [$block_id]);

    return (string) ($block['file_path'] ?? '');
}

function block_move(int $block_id, int $user_id, string $direction): bool {
    $mysql = db();

    $block = $mysql->execute_query(
        'SELECT Blocks.id, Blocks.project_id, Blocks.sort_order FROM Blocks ' .
        'JOIN Projects ON Blocks.project_id = Projects.id ' .
        'WHERE Blocks.id = ? AND Projects.user_id = ?',
        [$block_id, $user_id]
    )->fetch_assoc();

    if ($block === null) {
        return false;
    }

    if ($direction === 'up') {
        $sql = 'SELECT id, sort_order FROM Blocks WHERE project_id = ? AND sort_order < ? ORDER BY sort_order DESC LIMIT 1';
    } else {
        $sql = 'SELECT id, sort_order FROM Blocks WHERE project_id = ? AND sort_order > ? ORDER BY sort_order ASC LIMIT 1';
    }

    $neighbor = $mysql->execute_query($sql, [$block['project_id'], $block['sort_order']])->fetch_assoc();

    if ($neighbor === null) {
        return false;
    }

    $mysql->begin_transaction();
    try {
        $mysql->execute_query('UPDATE Blocks SET sort_order = ? WHERE id = ?', [$neighbor['sort_order'], $block['id']]);
        $mysql->execute_query('UPDATE Blocks SET sort_order = ? WHERE id = ?', [$block['sort_order'], $neighbor['id']]);
        $mysql->commit();
    } catch (mysqli_sql_exception $exception) {
        $mysql->rollback();
        throw $exception;
    }

    return true;
}
