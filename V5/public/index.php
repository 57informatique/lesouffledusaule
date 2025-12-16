<?php
require __DIR__ . '/../app/core/autoload.php';
require __DIR__ . '/../app/core/functions.php';
site_head('Accueil – Site vitrine exemple');
include __DIR__ . '/../master/modules/module_header_topbar.php';
?>
<?php include __DIR__ . '/../master/modules/module_hero_slideshow.php'; ?>
<?php include __DIR__ . '/../master/modules/module_section_2cols.php'; ?>
<?php include __DIR__ . '/../master/modules/module_pricing.php'; ?>

<?php site_footer(); ?>
