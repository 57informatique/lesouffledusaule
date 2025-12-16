<?php
require __DIR__ . '/../app/core/autoload.php';
require __DIR__ . '/../app/core/functions.php';
site_head('Page custom 2');
include __DIR__ . '/../master/modules/module_header_topbar.php';
?>
<section class="section">
  <div class="wrap-1200">
    <h1>Page custom 2</h1>
    <p>Autre type de contenu générique avec texte latin pour avoir un rendu global rapidement.</p>
  </div>
</section>
<?php include __DIR__ . '/../master/modules/module_pricing.php'; ?>

<?php site_footer(); ?>
