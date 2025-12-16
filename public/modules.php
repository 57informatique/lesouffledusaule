<?php
require __DIR__ . '/../app/core/autoload.php';
require __DIR__ . '/../app/core/functions.php';
site_head('Tous les modules – Démo');
include __DIR__ . '/../master/modules/module_header_topbar.php';
?>
<section class="section">
  <div class="wrap-1200">
    <h1>Démo de tous les modules</h1>
    <p>Cette page affiche l'ensemble des modules disponibles sous forme de sections, pour visualiser rapidement le rendu.</p>
  </div>
</section>
<?php include __DIR__ . '/../master/modules/module_hero_slideshow.php'; ?>
<?php include __DIR__ . '/../master/modules/module_section_2cols.php'; ?>
<?php include __DIR__ . '/../master/modules/module_pricing.php'; ?>

<?php site_footer(); ?>
