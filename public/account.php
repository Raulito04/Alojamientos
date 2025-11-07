<?php
require_once __DIR__ . '/../templates/header.php';
$pdo = require __DIR__ . '/../src/db.php';

if (empty($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}

$userId = $_SESSION['user']['id'];

// obtener alojamientos seleccionados por el usuario
$stmt = $pdo->prepare('SELECT ua.id as ua_id, a.* FROM user_accommodations ua JOIN accommodations a ON ua.accommodation_id = a.id WHERE ua.user_id = ?');
$stmt->execute([$userId]);
$selected = $stmt->fetchAll();

?>
<h2>Mi cuenta</h2>
<p>Bienvenido, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></p>

<h3>Alojamientos en mi cuenta</h3>
<?php if($selected): ?>
  <ul>
    <?php foreach($selected as $s): ?>
      <li>
        <strong><?php echo htmlspecialchars($s['title']); ?></strong>
        - $<?php echo htmlspecialchars($s['price']); ?>
        <form action="/remove_selection.php" method="post" style="display:inline">
          <input type="hidden" name="ua_id" value="<?php echo $s['ua_id']; ?>">
          <button type="submit">Eliminar</button>
        </form>
      </li>
    <?php endforeach; ?>
  </ul>
<?php else: ?>
  <p>No tienes alojamientos seleccionados.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../templates/footer.php';
