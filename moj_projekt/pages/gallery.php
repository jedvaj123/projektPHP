<?php
$images = [
  ['src' => 'img/gallery1.jpg', 'alt' => 'Galerija slika 1', 'title' => 'Jupiter'],
  ['src' => 'img/gallery2.jpg', 'alt' => 'Galerija slika 2', 'title' => 'Saturn'],
  ['src' => 'img/gallery3.jpg', 'alt' => 'Galerija slika 3', 'title' => 'Zemlja'],
  ['src' => 'img/gallery4.jpg', 'alt' => 'Galerija slika 4', 'title' => 'Venera'],
  ['src' => 'img/gallery5.jpg', 'alt' => 'Galerija slika 5', 'title' => 'Neptun'],
  ['src' => 'img/gallery6.jpg', 'alt' => 'Galerija slika 6', 'title' => 'Mars'],
];

function e($value) {
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<section class="gallery">
  <h1 class="page-title">Gallery</h1>
  <p class="page-lead">Slike planeta u Sunčevom sustavu</p>

  <div class="gallery-grid">
    <?php foreach ($images as $img): ?>
      <figure class="gallery-item">
        <img src="<?php echo e($img['src']); ?>" alt="<?php echo e($img['alt']); ?>">
        <figcaption><?php echo e($img['title']); ?></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
</section>
