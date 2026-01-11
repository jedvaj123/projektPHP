<?php
$errors = [];
$success = false;

$login = '';

function e($value) {
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if (isLoggedIn()) {
  $u = currentUser();
  echo '<h1 class="page-title">Sign In</h1>';
  echo '<div class="alert success">Već si prijavljen kao <strong>' . e($u['username']) . '</strong>.</div>';
  echo '<p><a class="btn small" href="index.php?action=logout">Logout</a></p>';
  return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login = trim($_POST['login'] ?? '');
  $password = (string)($_POST['password'] ?? '');

  if ($login === '') $errors[] = 'Unesite korisničko ime ili e-mail.';
  if ($password === '') $errors[] = 'Unesite lozinku.';

  if (count($errors) === 0) {
    $user = findUserByLogin($login);

    if (!$user) {
      $errors[] = 'Korisnik ne postoji.';
    } else {
      $hash = (string)($user['password_hash'] ?? '');
      if (!password_verify($password, $hash)) {
        $errors[] = 'Pogrešna lozinka.';
      } else {
        loginUser($user);
        $success = true;
        $login = '';
      }
    }
  }
}
?>

<section class="auth">
  <h1 class="page-title">Sign In</h1>

  <?php if ($success): ?>
    <div class="alert success">Uspješno si prijavljen. Idi na <a href="index.php?menu=1">Home</a>.</div>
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

  <form method="post" action="index.php?menu=6" class="form">
    <div class="form-row">
      <label for="login">Korisničko ime ili e-mail</label>
      <input type="text" id="login" name="login" value="<?php echo e($login); ?>" required>
    </div>

    <div class="form-row">
      <label for="password">Lozinka</label>
      <input type="password" id="password" name="password" required>
    </div>

    <button type="submit" class="btn">Prijavi se</button>
  </form>
</section>
