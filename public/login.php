<?php
require_once __DIR__ . '/../templates/header.php';
$pdo = require __DIR__ . '/../src/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) $errors[] = 'Completa todos los campos.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            // iniciar sesión
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'is_admin' => $user['is_admin']
            ];
            header('Location: /account.php');
            exit;
        } else {
            $errors[] = 'Credenciales inválidas.';
        }
    }
}
?>
<h2>Iniciar sesión</h2>
<?php if($errors): ?><div class="errors"><?php foreach($errors as $e) echo '<p>'.htmlspecialchars($e).'</p>'; ?></div><?php endif; ?>
<form method="post">
  <label>Email<br><input name="email" type="email" required></label><br>
  <label>Contraseña<br><input name="password" type="password" required></label><br>
  <button type="submit">Entrar</button>
</form>

<?php require_once __DIR__ . '/../templates/footer.php';
