<?php
$theme = require __DIR__ . '/app/config_theme.php';
$site  = require __DIR__ . '/app/config_site.php';
require __DIR__ . '/app/core/autoload.php';
require __DIR__ . '/app/core/functions.php';
site_head('Boutique – Exemple');
include __DIR__ . '/master/modules/mod_' . $theme['site_header'] . '.php';
?>
<?php include __DIR__ . '/master/modules/mod_page_banner_simple.php'; ?>
<?php include __DIR__ . '/master/modules/mod_section_ecom_categories.php'; ?>
<?php include __DIR__ . '/master/modules/mod_section_ecom_produits_grid.php'; ?>

<?php site_footer($site); ?>
