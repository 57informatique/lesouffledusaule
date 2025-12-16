<?php
require __DIR__ . '/../app/core/autoload.php';
require __DIR__ . '/../app/core/functions.php';
site_head('Page custom 1');
include __DIR__ . '/../master/modules/module_header_topbar.php';
?>
<section class="section">
  <div class="wrap-1200">
    <h1>Page custom 1</h1>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam non elit id est placerat cursus. Praesent accumsan ultrices lacus a cursus.</p>
  </div>
</section>
<?php include __DIR__ . '/../master/modules/module_section_2cols.php'; ?>

<?php site_footer(); ?>
