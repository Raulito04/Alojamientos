<?php
session_start();
if (empty($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}

$ua_id = intval($_POST['ua_id'] ?? 0);
if ($ua_id <= 0) {
    header('Location: /account.php');
    exit;
}

$pdo = require __DIR__ . '/../src/db.php';

// Eliminar solo si la association pertenece al usuario
$del = $pdo->prepare('DELETE FROM user_accommodations WHERE id = ? AND user_id = ?');
$del->execute([$ua_id, $_SESSION['user']['id']]);

header('Location: /account.php');
exit;
