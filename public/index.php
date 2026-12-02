<?php
require_once '../src/lib/db.php';

$pdo = db();
$sql = "SELECT name FROM Users WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => 1]);

$user = $stmt->fetch();

echo $user['name'];
