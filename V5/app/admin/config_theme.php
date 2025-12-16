<?php
// Configuration d'affichage (par projet)
$base = [

  // HEADER
  // - header_topbar
  // - header_centered
  // - header_overlay_bottomnav
  'site_header' => 'header_topbar',

  // HERO d'accueil (partie full screen)
  // - hero_image
  // - hero_video
  // - hero_slideshow
  // - hero_parallax_image
  // - hero_parallax_video
  // - hero_minimal
  // - hero_split
  'home_hero'   => 'hero_image',

  // Police par défaut
  'font_preset' => 'preset1',

  // 5 combos de Google Fonts
  'font_presets' => [
    'preset1' => [
      'label'       => 'Sans moderne (Poppins + Roboto)',
      'google_href' => 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@300;400;700&display=swap',
      'body_css'    => "'Roboto', system-ui, -apple-system, 'Segoe UI', sans-serif",
      'heading_css' => "'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif",
    ],
    'preset2' => [
      'label'       => 'Sans élégante (Nunito + Lato)',
      'google_href' => 'https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Nunito:wght@400;600;700&display=swap',
      'body_css'    => "'Lato', system-ui, -apple-system, 'Segoe UI', sans-serif",
      'heading_css' => "'Nunito', system-ui, -apple-system, 'Segoe UI', sans-serif",
    ],
    'preset3' => [
      'label'       => 'Titre fort (Montserrat + Open Sans)',
      'google_href' => 'https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&family=Open+Sans:wght@300;400;600&display=swap',
      'body_css'    => "'Open Sans', system-ui, -apple-system, 'Segoe UI', sans-serif",
      'heading_css' => "'Montserrat', system-ui, -apple-system, 'Segoe UI', sans-serif",
    ],
    'preset4' => [
      'label'       => 'Look magazine (Playfair + Source Sans)',
      'google_href' => 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Source+Sans+3:wght@300;400;600&display=swap',
      'body_css'    => "'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif",
      'heading_css' => "'Playfair Display', 'Times New Roman', serif",
    ],
    'preset5' => [
      'label'       => 'Tranquille (Quicksand + Raleway)',
      'google_href' => 'https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&family=Raleway:wght@300;500;700&display=swap',
      'body_css'    => "'Raleway', system-ui, -apple-system, 'Segoe UI', sans-serif",
      'heading_css' => "'Quicksand', system-ui, -apple-system, 'Segoe UI', sans-serif",
    ],
  ],
];

// Surcharge éventuelle via un fichier JSON écrit par l'admin (police)
$overrideFile = __DIR__ . '/theme_fonts.json';
if (is_file($overrideFile)) {
    $json = json_decode(file_get_contents($overrideFile), true);
    if (!empty($json['font_preset']) && isset($base['font_presets'][$json['font_preset']])) {
        $base['font_preset'] = $json['font_preset'];
    }
}

return $base;
