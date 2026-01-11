<?php
if (!isset($menu)) {
  $menu = 1;
}

function activeClass($current, $menu) {
  return ($current === (int)$menu) ? 'active' : '';
}

$user = currentUser();
?>

<header class="site-header">
  <div class="container header-inner">
    <div class="logo">Svemir</div>

    <nav class="nav">
      <ul>
        <li><a class="<?php echo activeClass(1, $menu); ?>" href="index.php?menu=1">Home</a></li>
        <li><a class="<?php echo activeClass(2, $menu); ?>" href="index.php?menu=2">News</a></li>
        <li><a class="<?php echo activeClass(3, $menu); ?>" href="index.php?menu=3">Contact</a></li>
        <li><a class="<?php echo activeClass(4, $menu); ?>" href="index.php?menu=4">About</a></li>
        <li><a class="<?php echo activeClass(7, $menu); ?>" href="index.php?menu=7">Gallery</a></li>

        <?php if (!$user): ?>
          <li><a class="<?php echo activeClass(5, $menu); ?>" href="index.php?menu=5">Register</a></li>
          <li><a class="<?php echo activeClass(6, $menu); ?>" href="index.php?menu=6">Sign In</a></li>
        <?php else: ?>
          <?php if (isAdmin()): ?>
            <li><a class="<?php echo activeClass(8, $menu); ?>" href="index.php?menu=8">Admin</a></li>
          <?php endif; ?>
          <li class="nav-user">Prijavljen: <strong><?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?></strong></li>
          <li><a href="index.php?action=logout">Logout</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</header>
