<?php
$site  = require __DIR__ . '/app/config_site.php';
$theme = require __DIR__ . '/app/config_theme.php';
require __DIR__ . '/app/core/functions.php';

site_head('Bibliothèque de modules - ' . ($site['company_name'] ?? 'Mon Site'));
include __DIR__ . '/master/modules/mod_' . $theme['site_header'] . '.php';
?>

<main class="modules-page">
  <div class="wrap-1200" style="padding:32px 16px 8px;">
    <h1>Bibliothèque de modules</h1>
    <p class="page-banner-sub">Utilisez le nom indiqué sur chaque module pour l'inclure dans vos pages.</p>
  </div>

  <?php
  $modules = [
    'mod_hero_image',
    'mod_hero_video',
    'mod_hero_slideshow',
    'mod_hero_parallax_image',
    'mod_hero_parallax_video',

    'mod_page_banner_simple',
    'mod_page_banner_image',
    'mod_page_banner_small',
    'mod_page_banner_center',
    'mod_page_banner_breadcrumb',

    'mod_section_3_col_services',
    'mod_section_chiffres_cles',
    'mod_section_texte_image_gauche',
    'mod_section_texte_image_droite',
    'mod_section_cards',
    'mod_section_process',
    'mod_section_etapes',
    'mod_section_faq',
    'mod_section_team',
    'mod_section_temoignages',
    'mod_section_ecom_categories',
    'mod_section_ecom_produits_grid',
    'mod_section_galerie_grid',
    'mod_section_cta_full',
    'mod_section_newsletter',
  ];

  foreach ($modules as $mod) {
      $path = __DIR__ . '/master/modules/' . $mod . '.php';
      if (!is_file($path)) continue;
      echo '<div class="module-preview">';
      echo '<div class="module-label">' . htmlspecialchars($mod) . '</div>';
      include $path;
      echo '</div>';
  }
  ?>
</main>

<?php site_footer($site); ?>
