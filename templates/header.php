<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Alojamientos</title>
  <link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
<header class="site-header">
  <h1><a href="/">Alojamientos</a></h1>
  <nav>
    <?php if(!empty($_SESSION['user'])): ?>
      <a href="/account.php">Mi cuenta</a>
      <?php if(!empty($_SESSION['user']['is_admin'])): ?>
        <a href="/admin.php">Admin</a>
      <?php endif; ?>
      <a href="/logout.php">Salir</a>
    <?php else: ?>
      <a href="/login.php">Iniciar sesión</a>
      <a href="/register.php">Registrarse</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
