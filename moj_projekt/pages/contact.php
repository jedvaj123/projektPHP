<?php
require_once __DIR__ . '/../include/db.php';

$errors = [];
$success = false;

$first_name = '';
$last_name = '';
$email = '';
$country = '';
$newsletter = false;
$message = '';

function e($value) {
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $first_name = trim($_POST['first_name'] ?? '');
  $last_name = trim($_POST['last_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $country = trim($_POST['country'] ?? '');
  $newsletter = isset($_POST['newsletter']);
  $message = trim($_POST['message'] ?? '');

  if ($first_name === '') $errors[] = 'Ime je obavezno.';
  if ($last_name === '') $errors[] = 'Prezime je obavezno.';
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Unesite ispravan e-mail.';
  if ($country === '') $errors[] = 'Odaberite državu.';
  if ($message === '') $errors[] = 'Poruka je obavezna.';

  if (count($errors) === 0) {
    try {
      $pdo = db();
      $stmt = $pdo->prepare("INSERT INTO contact_messages (first_name, last_name, email, country, newsletter, message) VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->execute([$first_name, $last_name, $email, $country, $newsletter ? 1 : 0, $message]);

      $success = true;

      $first_name = '';
      $last_name = '';
      $email = '';
      $country = '';
      $newsletter = false;
      $message = '';
    } catch (Throwable $e) {
      $errors[] = 'Greška kod spremanja u bazu: ' . $e->getMessage();
    }
  }
}
?>

<section class="contact">
  <h1 class="page-title">Kontakt</h1>

  <div class="contact-grid">
    <div class="contact-map">
      <div class="map-frame">
        <iframe
          src="https://www.google.com/maps?q=Zagreb%2C%20Croatia&output=embed"
          title="Google mapa"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
      <p class="map-caption">Primjer uvezene Google mape (možeš promijeniti lokaciju).</p>
    </div>

    <div class="contact-form">
      <?php if ($success): ?>
        <div class="alert success">Poruka je uspješno poslana i spremljena u bazu.</div>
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

      <form method="post" action="index.php?menu=3" class="form">
        <div class="form-row">
          <label for="first_name">Ime</label>
          <input type="text" id="first_name" name="first_name" value="<?php echo e($first_name); ?>" required>
        </div>

        <div class="form-row">
          <label for="last_name">Prezime</label>
          <input type="text" id="last_name" name="last_name" value="<?php echo e($last_name); ?>" required>
        </div>

        <div class="form-row">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" value="<?php echo e($email); ?>" required>
        </div>

        <div class="form-row">
          <label for="country">Država</label>
          <select id="country" name="country" required>
            <option value="">Odaberi...</option>
            <option value="Croatia" <?php echo ($country === 'Croatia') ? 'selected' : ''; ?>>Hrvatska</option>
            <option value="Slovenia" <?php echo ($country === 'Slovenia') ? 'selected' : ''; ?>>Slovenija</option>
            <option value="Austria" <?php echo ($country === 'Austria') ? 'selected' : ''; ?>>Austrija</option>
            <option value="Germany" <?php echo ($country === 'Germany') ? 'selected' : ''; ?>>Njemačka</option>
            <option value="Italy" <?php echo ($country === 'Italy') ? 'selected' : ''; ?>>Italija</option>
          </select>
        </div>

        <div class="form-row checkbox-row">
          <label class="checkbox">
            <input type="checkbox" name="newsletter" <?php echo $newsletter ? 'checked' : ''; ?>>
            Želim primati newsletter
          </label>
        </div>

        <div class="form-row">
          <label for="message">Poruka</label>
          <textarea id="message" name="message" rows="5" required><?php echo e($message); ?></textarea>
        </div>

        <button type="submit" class="btn">Pošalji</button>
      </form>
    </div>
  </div>
</section>
