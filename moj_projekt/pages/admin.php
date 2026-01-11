<?php
require_once __DIR__ . '/../include/db.php';

function e($value) {
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if (!isAdmin()) {
  echo '<h1 class="page-title">Admin</h1>';
  echo '<div class="alert error">Nemate pristup ovoj stranici.</div>';
  return;
}

$action = $_GET['a'] ?? 'list';

try {
  $pdo = db();
} catch (Throwable $e) {
  echo '<h1 class="page-title">Admin</h1>';
  echo '<div class="alert error">Greška: ' . e($e->getMessage()) . '</div>';
  return;
}

if ($action === 'delete') {
  $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
  if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
    $stmt->execute([$id]);
  }
  header('Location: index.php?menu=8');
  exit;
}

$errors = [];
$success = false;

$title = '';
$summary = '';
$content = '';
$image = '';
$published_at = date('Y-m-d');

$edit_id = 0;

if ($action === 'edit') {
  $edit_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

  if ($edit_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ? LIMIT 1");
    $stmt->execute([$edit_id]);
    $row = $stmt->fetch();

    if ($row) {
      $title = $row['title'];
      $summary = $row['summary'];
      $content = $row['content'];
      $image = $row['image'];
      $published_at = $row['published_at'];
    } else {
      $action = 'list';
    }
  } else {
    $action = 'list';
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $form_action = $_POST['form_action'] ?? 'create';
  $edit_id = (int)($_POST['id'] ?? 0);

  $title = trim($_POST['title'] ?? '');
  $summary = trim($_POST['summary'] ?? '');
  $content = trim($_POST['content'] ?? '');
  $image = trim($_POST['image'] ?? '');
  $published_at = trim($_POST['published_at'] ?? '');

  if ($title === '') $errors[] = 'Naslov je obavezan.';
  if ($summary === '') $errors[] = 'Sažetak je obavezan.';
  if ($content === '') $errors[] = 'Sadržaj je obavezan.';
  if ($image === '') $errors[] = 'Putanja slike je obavezna (npr. img/news1.jpg).';
  if ($published_at === '') $errors[] = 'Datum je obavezan.';

  if (count($errors) === 0) {
    if ($form_action === 'update' && $edit_id > 0) {
      $stmt = $pdo->prepare("UPDATE news SET title = ?, summary = ?, content = ?, image = ?, published_at = ? WHERE id = ?");
      $stmt->execute([$title, $summary, $content, $image, $published_at, $edit_id]);
      $success = true;
      $action = 'list';
    } else {
      $stmt = $pdo->prepare("INSERT INTO news (title, summary, content, image, published_at) VALUES (?, ?, ?, ?, ?)");
      $stmt->execute([$title, $summary, $content, $image, $published_at]);
      $success = true;
      $title = '';
      $summary = '';
      $content = '';
      $image = '';
      $published_at = date('Y-m-d');
      $action = 'list';
    }
  }
}

$stmt = $pdo->query("SELECT id, title, published_at FROM news ORDER BY published_at DESC, id DESC");
$all_news = $stmt->fetchAll();
?>

<section class="admin">
  <h1 class="page-title">Admin</h1>

  <?php if ($success): ?>
    <div class="alert success">Spremanje je uspješno.</div>
  <?php endif; ?>

  <?php if (count($errors) > 0): ?>
    <div class="alert error">
      <ul>
        <?php foreach ($errors as $err): ?>
          <li><?php echo e($err); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="admin-grid">
    <div class="admin-left">
      <h2 class="admin-title">Sve vijesti</h2>

      <?php if (count($all_news) === 0): ?>
        <p>Nema vijesti u bazi.</p>
      <?php else: ?>
        <div class="admin-list">
          <?php foreach ($all_news as $n): ?>
            <div class="admin-item">
              <div>
                <div class="admin-item-title"><?php echo e($n['title']); ?></div>
                <div class="admin-item-meta"><?php echo e($n['published_at']); ?></div>
              </div>

              <div class="admin-actions">
                <a class="btn small" href="index.php?menu=8&a=edit&id=<?php echo (int)$n['id']; ?>">Edit</a>
                <a class="btn small danger" href="index.php?menu=8&a=delete&id=<?php echo (int)$n['id']; ?>" onclick="return confirm('Jeste li sigurni da želite obrisati vijest?');">Delete</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="admin-right">
      <?php if ($action === 'edit'): ?>
        <h2 class="admin-title">Uredi vijest</h2>
        <form method="post" action="index.php?menu=8" class="form">
          <input type="hidden" name="form_action" value="update">
          <input type="hidden" name="id" value="<?php echo (int)$edit_id; ?>">

          <div class="form-row">
            <label for="title">Naslov</label>
            <input type="text" id="title" name="title" value="<?php echo e($title); ?>" required>
          </div>

          <div class="form-row">
            <label for="summary">Sažetak</label>
            <input type="text" id="summary" name="summary" value="<?php echo e($summary); ?>" required>
          </div>

          <div class="form-row">
            <label for="content">Sadržaj</label>
            <textarea id="content" name="content" rows="6" required><?php echo e($content); ?></textarea>
          </div>

          <div class="form-row">
            <label for="image">Putanja slike</label>
            <input type="text" id="image" name="image" value="<?php echo e($image); ?>" placeholder="img/news1.jpg" required>
          </div>

          <div class="form-row">
            <label for="published_at">Datum</label>
            <input type="date" id="published_at" name="published_at" value="<?php echo e($published_at); ?>" required>
          </div>

          <button type="submit" class="btn">Spremi promjene</button>
          <a class="btn small" href="index.php?menu=8">Odustani</a>
        </form>
      <?php else: ?>
        <h2 class="admin-title">Dodaj novu vijest</h2>
        <form method="post" action="index.php?menu=8" class="form">
          <input type="hidden" name="form_action" value="create">

          <div class="form-row">
            <label for="title">Naslov</label>
            <input type="text" id="title" name="title" value="<?php echo e($title); ?>" required>
          </div>

          <div class="form-row">
            <label for="summary">Sažetak</label>
            <input type="text" id="summary" name="summary" value="<?php echo e($summary); ?>" required>
          </div>

          <div class="form-row">
            <label for="content">Sadržaj</label>
            <textarea id="content" name="content" rows="6" required><?php echo e($content); ?></textarea>
          </div>

          <div class="form-row">
            <label for="image">Putanja slike</label>
            <input type="text" id="image" name="image" value="<?php echo e($image); ?>" placeholder="img/news1.jpg" required>
          </div>

          <div class="form-row">
            <label for="published_at">Datum</label>
            <input type="date" id="published_at" name="published_at" value="<?php echo e($published_at); ?>" required>
          </div>

          <button type="submit" class="btn">Dodaj vijest</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>
