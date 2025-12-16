<?php
// app/config_site.php

// Domaine courant
$domain = $_SERVER['HTTP_HOST'] ?? 'monsite-demo.fr';

// Valeurs par défaut si pas de JSON ou JSON incomplet
$siteDefaults = [
  'https'          => 'https://',
  'domain'         => $domain,
  'company_name'   => 'Entreprise Démo',
  'company_slug'   => 'entreprise_demo',
  'tagline'        => 'Votre partenaire pour vos projets extérieurs et bien-être',
  'address_line1'  => '37 Rue du Gén Marulaz',
  'postal_code'    => '57430',
  'city'           => 'SARRALBE',
  'country'        => 'France',
  'phone'          => '03 87 97 24 98',
  'mobile'         => '',
  'email'          => 'contact@monsite-demo.fr',
  'email_admin'    => 'contact@monsite-demo.fr',
  'logo'           => '/assets/img/logo.png',
  'logo_mail'      => '/assets/img/logo-mail.jpg',
  'contact_photo'  => 'https://images.unsplash.com/photo-1525134479668-1bee5c7c6845?auto=format&fit=crop&w=600&q=80',
  'facebook'       => 'https://www.facebook.com',
  'linkedin'       => 'https://www.linkedin.com',
  'youtube'        => '',
  'instagram'      => '',
  'pinterest'      => '',
  'google_analytics_id' => '',
  'facebook_pixel'      => '',
  'cookie_name'         => 'master_framework_demo',
  'google_maps_api_key' => 'CLE_API_GOOGLE_A_REMPLACER',
  'google_maps_lat'     => '48.7000',
  'google_maps_lng'     => '7.0500',
  'ml_mentions_legales' => true,
  'ml_cookies'          => true,
  'ml_cgv'              => false,
  'ml_rgpd'             => true,
  'siren'               => '',
  'ape'                 => '',
  'tva'                 => '',
];

// Emplacement du JSON global
$configPath = __DIR__ . '/data/cms_config.json';

$jsonSite   = [];
$jsonPages  = [];

if (is_file($configPath)) {
  $raw = file_get_contents($configPath);
  $data = json_decode($raw, true);
  if (is_array($data)) {
    if (!empty($data['site']) && is_array($data['site'])) {
      $jsonSite = $data['site'];
    }
    if (!empty($data['pages']) && is_array($data['pages'])) {
      $jsonPages = $data['pages'];
    }
  }
}

// fusion site défaut + json
$site = array_merge($siteDefaults, $jsonSite);

// Pages / menu
if (!empty($jsonPages)) {
  $site['pages'] = $jsonPages;
} else {
  $site['pages'] = [
    [
      'id'           => 'home',
      'label'        => 'Accueil',
      'url'          => '/',
      'type'         => 'internal',
      'show_desktop' => true,
      'show_mobile'  => true,
    ],
    [
      'id'           => 'galerie',
      'label'        => 'Galerie',
      'url'          => '/galerie.php',
      'type'         => 'internal',
      'show_desktop' => true,
      'show_mobile'  => true,
    ],
    [
      'id'           => 'contact',
      'label'        => 'Contact',
      'url'          => '/contact.php',
      'type'         => 'internal',
      'show_desktop' => true,
      'show_mobile'  => true,
    ],
    [
      'id'           => 'modules',
      'label'        => 'Modules',
      'url'          => '/modules.php',
      'type'         => 'internal',
      'show_desktop' => false,
      'show_mobile'  => false,
    ],
    [
      'id'           => 'modules-grid',
      'label'        => 'Grille modules',
      'url'          => '/modules-grid.php',
      'type'         => 'internal',
      'show_desktop' => false,
      'show_mobile'  => false,
    ],
  ];
}

$site['menu'] = $site['pages'];

return $site;
