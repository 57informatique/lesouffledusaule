<?php
$theme = require __DIR__ . '/app/config_theme.php';
$site  = require __DIR__ . '/app/config_site.php';
require __DIR__ . '/app/core/autoload.php';
require __DIR__ . '/app/core/functions.php';
site_head('Services – Exemple');
include __DIR__ . '/master/modules/mod_' . $theme['site_header'] . '.php';
?>
<?php include __DIR__ . '/master/modules/mod_section_texte_image_gauche.php'; ?>
<?php include __DIR__ . '/master/modules/mod_section_4_icones.php'; ?>
<?php include __DIR__ . '/master/modules/mod_section_process.php'; ?>

<?php site_footer($site); ?>
