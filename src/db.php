<?php
$config = require __DIR__ . '/../config.php';

$dsn = "mysql:host={$config['host']};dbname={$config['db']};charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Si la DB no existe o hay problema, mostrar mensaje entendible
    http_response_code(500);
    echo "Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage());
    exit;
}

return $pdo;
