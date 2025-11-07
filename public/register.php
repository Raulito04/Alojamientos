<?php
require_once __DIR__ . '/../templates/header.php';
$pdo = require __DIR__ . '/../src/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) $errors[] = 'Completa todos los campos.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email ya registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $insert->execute([$name, $email, $hash]);
            header('Location: /login.php');
            exit;
        }
    }
}
?>
<h2>Registro</h2>
<?php if($errors): ?><div class="errors"><?php foreach($errors as $e) echo '<p>'.htmlspecialchars($e).'</p>'; ?></div><?php endif; ?>
<form method="post">
  <label>Nombre<br><input name="name" required></label><br>
  <label>Email<br><input name="email" type="email" required></label><br>
  <label>Contraseña<br><input name="password" type="password" required></label><br>
  <button type="submit">Registrarse</button>
</form>

<?php require_once __DIR__ . '/../templates/footer.php';
