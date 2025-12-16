<?php
$theme = require __DIR__ . '/app/config_theme.php';
$site  = require __DIR__ . '/app/config_site.php';
require __DIR__ . '/app/core/autoload.php';
require __DIR__ . '/app/core/functions.php';
site_head('Page custom 2');
include __DIR__ . '/master/modules/mod_' . $theme['site_header'] . '.php';
?>
<?php include __DIR__ . '/master/modules/mod_section_blog_list.php'; ?>
<?php include __DIR__ . '/master/modules/mod_section_newsletter.php'; ?>

<?php site_footer($site); ?>
