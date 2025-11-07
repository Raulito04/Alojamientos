<?php
require_once __DIR__ . '/../templates/header.php';

$pdo = require __DIR__ . '/../src/db.php';

$stmt = $pdo->query('SELECT * FROM accommodations ORDER BY created_at DESC');
$accommodations = $stmt->fetchAll();

?>
<h2>Landing - Alojamientos</h2>
<div class="grid">
  <?php foreach($accommodations as $a): ?>
    <div class="card">
      <h3><?php echo htmlspecialchars($a['title']); ?></h3>
      <p><?php echo nl2br(htmlspecialchars($a['description'])); ?></p>
      <p><strong>Precio:</strong> $<?php echo htmlspecialchars($a['price']); ?></p>
      <?php if(!empty($_SESSION['user'])): ?>
        <form method="post" action="/select_accommodation.php">
          <input type="hidden" name="accommodation_id" value="<?php echo $a['id']; ?>">
          <button type="submit">Agregar a mi cuenta</button>
        </form>
      <?php else: ?>
        <p><a href="/login.php">Inicia sesión</a> para agregarlo a tu cuenta.</p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../templates/footer.php';
