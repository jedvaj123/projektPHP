<?php
require_once __DIR__ . '/../include/db.php';

$errors = [];
$success = false;

$first_name = '';
$last_name = '';
$email = '';
$username = '';

function e($value) {
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $first_name = trim($_POST['first_name'] ?? '');
  $last_name = trim($_POST['last_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $password = (string)($_POST['password'] ?? '');

  if ($first_name === '') $errors[] = 'Ime je obavezno.';
  if ($last_name === '') $errors[] = 'Prezime je obavezno.';
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Unesite ispravan e-mail.';
  if ($username === '') $errors[] = 'Korisničko ime je obavezno.';
  if (strlen($username) < 5 || strlen($username) > 10) $errors[] = 'Korisničko ime mora imati 5 do 10 znakova.';
  if ($password === '') $errors[] = 'Lozinka je obavezna.';
  if (strlen($password) < 4) $errors[] = 'Lozinka mora imati minimalno 4 znaka.';

  if (count($errors) === 0) {
    try {
      $pdo = db();

      $stmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM users WHERE email = ? OR username = ?");
      $stmt->execute([$email, $username]);
      $row = $stmt->fetch();
      $cnt = (int)($row['cnt'] ?? 0);

      if ($cnt > 0) {
        $errors[] = 'E-mail ili korisničko ime već postoji.';
      } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, username, password_hash, role) VALUES (?, ?, ?, ?, ?, 'user')");
        $stmt->execute([$first_name, $last_name, $email, $username, $hash]);

        $success = true;
        $first_name = '';
        $last_name = '';
        $email = '';
        $username = '';
      }
    } catch (Throwable $e) {
      $errors[] = 'Greška kod spremanja u bazu: ' . $e->getMessage();
    }
  }
}
?>

<section class="auth">
  <h1 class="page-title">Register</h1>

  <?php if ($success): ?>
    <div class="alert success">Registracija je uspješna. Sada se možeš prijaviti na Sign In.</div>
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

  <form method="post" action="index.php?menu=5" class="form">
    <div class="two-col">
      <div class="form-row">
        <label for="first_name">Ime</label>
        <input type="text" id="first_name" name="first_name" value="<?php echo e($first_name); ?>" required>
      </div>

      <div class="form-row">
        <label for="last_name">Prezime</label>
        <input type="text" id="last_name" name="last_name" value="<?php echo e($last_name); ?>" required>
      </div>
    </div>

    <div class="form-row">
      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" value="<?php echo e($email); ?>" required>
    </div>

    <div class="form-row">
      <label for="username">Korisničko ime (5–10 znakova)</label>
      <input type="text" id="username" name="username" value="<?php echo e($username); ?>" minlength="5" maxlength="10" required>
    </div>

    <div class="form-row">
      <label for="password">Lozinka (min 4 znaka)</label>
      <input type="password" id="password" name="password" minlength="4" required>
    </div>

    <button type="submit" class="btn">Registriraj se</button>
  </form>
</section>
