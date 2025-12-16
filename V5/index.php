<?php
$theme = require __DIR__ . '/app/config_theme.php';
$site  = require __DIR__ . '/app/config_site.php';
require __DIR__ . '/app/core/autoload.php';
require __DIR__ . '/app/core/functions.php';
site_head('Accueil – Site vitrine exemple');
include __DIR__ . '/master/modules/mod_' . $theme['site_header'] . '.php';
?>
<?php
include __DIR__ . '/master/modules/mod_' . $theme['home_hero'] . '.php';
?>

<?php include __DIR__ . '/master/modules/mod_section_3_col_services.php'; ?>
<?php include __DIR__ . '/master/modules/mod_section_chiffres_cles.php'; ?>
<?php include __DIR__ . '/master/modules/mod_section_cards.php'; ?>
<?php include __DIR__ . '/master/modules/mod_section_cta_full.php'; ?>

<?php site_footer($site); ?>
