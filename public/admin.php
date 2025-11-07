<?php
require_once __DIR__ . '/../templates/header.php';
$pdo = require __DIR__ . '/../src/db.php';

if (empty($_SESSION['user']) || empty($_SESSION['user']['is_admin'])) {
    http_response_code(403);
    echo '<p>No autorizado. Solo administradores.</p>';
    require_once __DIR__ . '/../templates/footer.php';
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    if (!$title) $errors[] = 'El título es requerido.';
    if (empty($errors)) {
        $ins = $pdo->prepare('INSERT INTO accommodations (title, description, price) VALUES (?, ?, ?)');
        $ins->execute([$title, $desc, $price]);
        header('Location: /admin.php');
        exit;
    }
}

$stmt = $pdo->query('SELECT * FROM accommodations ORDER BY created_at DESC');
$accommodations = $stmt->fetchAll();

?>
<h2>Panel Admin - Agregar alojamientos</h2>
<?php if($errors): ?><div class="errors"><?php foreach($errors as $e) echo '<p>'.htmlspecialchars($e).'</p>'; ?></div><?php endif; ?>
<form method="post">
  <label>Título<br><input name="title" required></label><br>
  <label>Descripción<br><textarea name="description"></textarea></label><br>
  <label>Precio<br><input name="price" type="number" step="0.01" value="0"></label><br>
  <button type="submit">Agregar</button>
</form>

<h3>Alojamientos existentes</h3>
<ul>
  <?php foreach($accommodations as $a): ?>
    <li><?php echo htmlspecialchars($a['title']).' - $'.htmlspecialchars($a['price']); ?></li>
  <?php endforeach; ?>
</ul>

<?php require_once __DIR__ . '/../templates/footer.php';
