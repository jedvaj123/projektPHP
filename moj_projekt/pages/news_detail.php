<?php
require_once __DIR__ . '/../include/db.php';

function e($value) {
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
  echo '<h1 class="page-title">Vijest ne postoji</h1>';
  echo '<p>Vrati se na <a href="index.php?menu=2">News</a>.</p>';
  return;
}

try {
  $pdo = db();
  $stmt = $pdo->prepare("SELECT id, title, content, image, published_at FROM news WHERE id = ? LIMIT 1");
  $stmt->execute([$id]);
  $item = $stmt->fetch();
} catch (Throwable $e) {
  echo '<h1 class="page-title">News</h1>';
  echo '<div class="alert error">Greška kod čitanja iz baze: ' . e($e->getMessage()) . '</div>';
  return;
}

if (!$item) {
  echo '<h1 class="page-title">Vijest ne postoji</h1>';
  echo '<p>Vrati se na <a href="index.php?menu=2">News</a>.</p>';
  return;
}
?>

<section class="news-detail">
  <h1 class="page-title"><?php echo e($item['title']); ?></h1>
  <p class="news-meta">Datum: <?php echo e($item['published_at']); ?></p>

  <div class="news-detail-card">
    <img src="<?php echo e($item['image']); ?>" alt="<?php echo e($item['title']); ?>">
    <div class="news-detail-content">
      <p><?php echo nl2br(e($item['content'])); ?></p>
      <p><a class="link" href="index.php?menu=2">← Natrag na News</a></p>
    </div>
  </div>
</section>
