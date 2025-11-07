<?php
// Script para crear la base de datos y tablas, y sembrar datos de ejemplo.
// Edita `config.php` para ajustar credenciales antes de ejecutar.

$config = require __DIR__ . '/config.php';

try {
    // Conexión sin DB para crearla si hace falta
    $pdo = new PDO("mysql:host={$config['host']};charset=utf8mb4", $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $dbName = $config['db'];
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Base de datos '{$dbName}' creada o ya existente.\n";

    // Usar la base creada
    $pdo->exec("USE `{$dbName}`");

    // Crear tablas
    $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS accommodations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS user_accommodations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  accommodation_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (accommodation_id) REFERENCES accommodations(id) ON DELETE CASCADE
);
SQL
    );

    echo "Tablas creadas (users, accommodations, user_accommodations).\n";

    // Insertar datos ejemplo: admin y user y algunos alojamientos
    $insertUser = $pdo->prepare('INSERT IGNORE INTO users (name, email, password, is_admin) VALUES (?, ?, ?, ?)');
    $insertUser->execute(['Admin', 'admin@example.com', password_hash('admin123', PASSWORD_DEFAULT), 1]);
    $insertUser->execute(['Usuario', 'user@example.com', password_hash('user123', PASSWORD_DEFAULT), 0]);

    $insertAcc = $pdo->prepare('INSERT IGNORE INTO accommodations (title, description, price) VALUES (?, ?, ?)');
    $insertAcc->execute(['Cabaña en la montaña', 'Acogedora cabaña con vistas.', 80.00]);
    $insertAcc->execute(['Departamento céntrico', 'Departamento a 2 cuadras de la plaza.', 60.00]);
    $insertAcc->execute(['Hostal económico', 'Hostal con habitaciones compartidas.', 25.00]);

    echo "Datos de ejemplo insertados (admin, user y alojamientos).\n";

    echo "Listo. Ahora puedes arrancar el servidor: php -S 127.0.0.1:8000 -t public\n";

} catch (PDOException $e) {
    echo "Error en setup: " . $e->getMessage() . "\n";
    exit(1);
}
