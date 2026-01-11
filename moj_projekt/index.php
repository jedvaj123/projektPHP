<?php
session_start();
include 'include/auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
  logoutUser();
  header('Location: index.php?menu=1');
  exit;
}

$menu = isset($_GET['menu']) ? (int)$_GET['menu'] : 1;

if ($menu < 1) {
  $menu = 1;
}

$page = 'pages/home.php';

switch ($menu) {
  case 1: $page = 'pages/home.php'; break;
  case 2:
    $page = isset($_GET['id']) ? 'pages/news_detail.php' : 'pages/news.php';
    break;
  case 3: $page = 'pages/contact.php'; break;
  case 4: $page = 'pages/about.php'; break;
  case 5: $page = 'pages/register.php'; break;
  case 6: $page = 'pages/signin.php'; break;
  case 7: $page = 'pages/gallery.php'; break;
  case 8: $page = 'pages/admin.php'; break;

  default: $page = 'pages/home.php'; break;
}
$titles = [
  1 => 'Home',
  2 => 'News',
  3 => 'Contact',
  4 => 'About',
  5 => 'Register',
  6 => 'Sign In',
  7 => 'Gallery',
  8 => 'Admin'
];

$pageTitle = $titles[$menu] ?? 'Home';


$menu = isset($_GET['menu']) ? (int)$_GET['menu'] : 1;


if ($menu < 1) {
  $menu = 1;
}


$page = 'pages/home.php'; 

switch ($menu) {
  case 1: $page = 'pages/home.php'; break;
 case 2:
  $page = isset($_GET['id']) ? 'pages/news_detail.php' : 'pages/news.php';
  break;

  case 3: $page = 'pages/contact.php'; break;
  case 4: $page = 'pages/about.php'; break;
  case 5: $page = 'pages/register.php'; break;
  case 6: $page = 'pages/signin.php'; break;

  case 7: $page = 'pages/gallery.php'; break;
  case 8: $page = 'pages/admin.php'; break;


  default: $page = 'pages/home.php'; break;
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Moj Projekt - <?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>

  <link rel="icon" href="favicon.ico">

  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php

include 'include/header.php';
?>

<main class="container">
  <?php
 
  include $page;
  ?>
</main>

<?php include 'include/footer.php'; ?>

</body>
</html>
