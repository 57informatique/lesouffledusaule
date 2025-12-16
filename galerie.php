<?php
$theme = require __DIR__ . '/app/config_theme.php';
$site  = require __DIR__ . '/app/config_site.php';
require __DIR__ . '/app/core/autoload.php';
require __DIR__ . '/app/core/functions.php';
site_head('Galerie photos');
include __DIR__ . '/master/modules/mod_' . $theme['site_header'] . '.php';
?>
<?php include __DIR__ . '/master/modules/mod_section_galerie_grid.php'; ?>
<?php include __DIR__ . '/master/modules/mod_section_parallax_texte.php'; ?>

<?php site_footer($site); ?>
