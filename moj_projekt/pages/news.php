<?php
require_once __DIR__ . '/../include/db.php';

function e($value) {
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

try {
  $pdo = db();
  $stmt = $pdo->query("SELECT id, title, summary, image, published_at FROM news ORDER BY published_at DESC, id DESC");
  $news = $stmt->fetchAll();
} catch (Throwable $e) {
  echo '<h1 class="page-title">News</h1>';
  echo '<div class="alert error">Greška kod čitanja iz baze: ' . e($e->getMessage()) . '</div>';
  return;
}
?>

<section class="news">
  <h1 class="page-title">News</h1>

  <div class="news-list">
    <?php if (count($news) === 0): ?>
      <p>Nema vijesti u bazi.</p>
    <?php endif; ?>

    <?php foreach ($news as $item): ?>
      <article class="news-card">
        <img class="news-img" src="<?php echo e($item['image']); ?>" alt="<?php echo e($item['title']); ?>">

        <div class="news-body">
          <h2 class="news-title"><?php echo e($item['title']); ?></h2>
          <p class="news-meta">Datum: <?php echo e($item['published_at']); ?></p>
          <p class="news-excerpt"><?php echo e($item['summary']); ?></p>

          <a class="btn small" href="index.php?menu=2&id=<?php echo (int)$item['id']; ?>">More</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
