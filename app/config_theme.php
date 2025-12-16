<?php
// app/config_theme.php

// Valeurs par défaut
$themeDefaults = [
  'site_header' => 'header_topbar',
  'home_hero'   => 'hero_image',
  'theme_mode'  => 'dark',
  'font_pair'   => 'pair1',
];

// Emplacement du JSON global
$configPath = __DIR__ . '/data/cms_config.json';

$jsonTheme = [];

if (is_file($configPath)) {
  $raw = file_get_contents($configPath);
  $data = json_decode($raw, true);
  if (is_array($data) && !empty($data['theme']) && is_array($data['theme'])) {
    $jsonTheme = $data['theme'];
  }
}

$theme = array_merge($themeDefaults, $jsonTheme);

return $theme;
