<?php
require __DIR__ . '/../app/core/autoload.php';
require __DIR__ . '/../app/core/functions.php';
site_head('Galerie photos');
include __DIR__ . '/../master/modules/module_header_topbar.php';
?>
<section class="section">
  <div class="wrap-1200">
    <h1>Galerie</h1>
    <p>Exemple de grille d'images (placeholder). Plus tard : Masonry / lightbox.</p>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
      <div class="media-placeholder">Image 1</div>
      <div class="media-placeholder">Image 2</div>
      <div class="media-placeholder">Image 3</div>
      <div class="media-placeholder">Image 4</div>
      <div class="media-placeholder">Image 5</div>
      <div class="media-placeholder">Image 6</div>
    </div>
  </div>
</section>

<?php site_footer(); ?>
