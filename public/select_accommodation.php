<?php
session_start();
if (empty($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}

$id = intval($_POST['accommodation_id'] ?? 0);
if ($id <= 0) {
    header('Location: /');
    exit;
}

$pdo = require __DIR__ . '/../src/db.php';

// prevenir duplicados
$stmt = $pdo->prepare('SELECT id FROM user_accommodations WHERE user_id = ? AND accommodation_id = ?');
$stmt->execute([$_SESSION['user']['id'], $id]);
if (!$stmt->fetch()) {
    $ins = $pdo->prepare('INSERT INTO user_accommodations (user_id, accommodation_id) VALUES (?, ?)');
    $ins->execute([$_SESSION['user']['id'], $id]);
}

header('Location: /account.php');
exit;
