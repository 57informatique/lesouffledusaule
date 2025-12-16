<?php
session_start();

// Identifiants fixes
$CMS_LOGIN_EMAIL = 'contact@57informatique.fr';
$CMS_LOGIN_PASS  = 'Sdfklm789';

// Emplacement JSON
$configPath = __DIR__ . '/app/data/cms_config.json';

// Charger config JSON ou valeurs par défaut
$defaultConfig = [
  'site' => [
    'https'          => 'https://',
    'domain'         => $_SERVER['HTTP_HOST'] ?? 'monsite-demo.fr',
    'company_name'   => 'Entreprise Démo',
    'company_slug'   => 'entreprise_demo',
    'tagline'        => 'Votre partenaire pour vos projets extérieurs et bien-être',
    'address_line1'  => '',
    'postal_code'    => '',
    'city'           => '',
    'country'        => 'France',
    'phone'          => '',
    'mobile'         => '',
    'email'          => '',
    'email_admin'    => '',
    'logo'           => '/assets/img/logo.png',
    'logo_mail'      => '/assets/img/logo-mail.jpg',
    'contact_photo'  => 'https://images.unsplash.com/photo-1525134479668-1bee5c7c6845?auto=format&fit=crop&w=600&q=80',
    'facebook'       => '',
    'linkedin'       => '',
    'youtube'        => '',
    'instagram'      => '',
    'pinterest'      => '',
    'google_analytics_id' => '',
    'facebook_pixel'      => '',
    'cookie_name'         => 'master_framework_demo',
    'google_maps_api_key' => '',
    'google_maps_lat'     => '',
    'google_maps_lng'     => '',
    'ml_mentions_legales' => true,
    'ml_cookies'          => true,
    'ml_cgv'              => false,
    'ml_rgpd'             => true,
    'siren'               => '',
    'ape'                 => '',
    'tva'                 => ''
  ],
  'theme' => [
    'site_header' => 'header_topbar',
    'home_hero'   => 'hero_image',
    'theme_mode'  => 'dark',
    'font_pair'   => 'pair1'
  ],
  'contact_form' => [
    'fields' => ['nom','prenom','email','telephone','sujet','message']
  ],
  'pages' => [
    [
      'id'           => 'home',
      'label'        => 'Accueil',
      'url'          => '/',
      'type'         => 'internal',
      'show_desktop' => true,
      'show_mobile'  => true
    ],
    [
      'id'           => 'galerie',
      'label'        => 'Galerie',
      'url'          => '/galerie.php',
      'type'         => 'internal',
      'show_desktop' => true,
      'show_mobile'  => true
    ],
    [
      'id'           => 'contact',
      'label'        => 'Contact',
      'url'          => '/contact.php',
      'type'         => 'internal',
      'show_desktop' => true,
      'show_mobile'  => true
    ],
    [
      'id'           => 'mentions',
      'label'        => 'Mentions légales',
      'url'          => '/mentions-legales.php',
      'type'         => 'internal',
      'show_desktop' => false,
      'show_mobile'  => false
    ],
    [
      'id'           => 'modules',
      'label'        => 'Modules',
      'url'          => '/modules.php',
      'type'         => 'internal',
      'show_desktop' => false,
      'show_mobile'  => false
    ],
    [
      'id'           => 'modules-grid',
      'label'        => 'Grille modules',
      'url'          => '/modules-grid.php',
      'type'         => 'internal',
      'show_desktop' => false,
      'show_mobile'  => false
    ]
  ]
];

$config = $defaultConfig;

if (is_file($configPath)) {
  $raw = file_get_contents($configPath);
  $data = json_decode($raw, true);
  if (is_array($data)) {
    $config = array_merge($defaultConfig, $data);
    if (!empty($data['site']) && is_array($data['site'])) {
      $config['site'] = array_merge($defaultConfig['site'], $data['site']);
    }
    if (!empty($data['theme']) && is_array($data['theme'])) {
      $config['theme'] = array_merge($defaultConfig['theme'], $data['theme']);
    }
    if (!empty($data['contact_form']) && is_array($data['contact_form'])) {
      $config['contact_form'] = array_merge($defaultConfig['contact_form'], $data['contact_form']);
    }
    if (!empty($data['pages']) && is_array($data['pages'])) {
      $config['pages'] = $data['pages'];
    }
  }
}

function cfg(array $arr, string $key, $default = '') {
  return array_key_exists($key, $arr) ? $arr[$key] : $default;
}

// LOGIN
$logged = !empty($_SESSION['cms_logged']) && $_SESSION['cms_logged'] === true;
$login_error = '';

if (!$logged && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
  $email = trim($_POST['email'] ?? '');
  $pass  = trim($_POST['password'] ?? '');
  if ($email === $CMS_LOGIN_EMAIL && $pass === $CMS_LOGIN_PASS) {
    $_SESSION['cms_logged'] = true;
    $logged = true;
  } else {
    $login_error = 'Identifiants incorrects.';
  }
}

if ($logged && isset($_GET['logout']) && $_GET['logout'] === '1') {
  $_SESSION['cms_logged'] = false;
  header('Location: admin-cms.php');
  exit;
}

// SAUVEGARDE
$save_message = '';

if ($logged && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {

  // SITE
  $config['site']['company_name']  = trim($_POST['company_name'] ?? '');
  $config['site']['company_slug']  = trim($_POST['company_slug'] ?? '');
  $config['site']['tagline']       = trim($_POST['tagline'] ?? '');
  $config['site']['address_line1'] = trim($_POST['address_line1'] ?? '');
  $config['site']['postal_code']   = trim($_POST['postal_code'] ?? '');
  $config['site']['city']          = trim($_POST['city'] ?? '');
  $config['site']['country']       = trim($_POST['country'] ?? '');
  $config['site']['phone']         = trim($_POST['phone'] ?? '');
  $config['site']['mobile']        = trim($_POST['mobile'] ?? '');
  $config['site']['email']         = trim($_POST['email'] ?? '');
  $config['site']['email_admin']   = trim($_POST['email_admin'] ?? '');
  $config['site']['logo']          = trim($_POST['logo'] ?? '');
  $config['site']['logo_mail']     = trim($_POST['logo_mail'] ?? '');
  $config['site']['contact_photo'] = trim($_POST['contact_photo'] ?? '');
  $config['site']['facebook']      = trim($_POST['facebook'] ?? '');
  $config['site']['instagram']     = trim($_POST['instagram'] ?? '');
  $config['site']['linkedin']      = trim($_POST['linkedin'] ?? '');
  $config['site']['youtube']       = trim($_POST['youtube'] ?? '');
  $config['site']['pinterest']     = trim($_POST['pinterest'] ?? '');
  $config['site']['google_analytics_id'] = trim($_POST['google_analytics_id'] ?? '');
  $config['site']['facebook_pixel']      = trim($_POST['facebook_pixel'] ?? '');
  $config['site']['cookie_name']         = trim($_POST['cookie_name'] ?? 'master_framework_demo');
  $config['site']['siren']         = trim($_POST['siren'] ?? '');
  $config['site']['ape']           = trim($_POST['ape'] ?? '');
  $config['site']['tva']           = trim($_POST['tva'] ?? '');
  $config['site']['ml_mentions_legales'] = isset($_POST['ml_mentions_legales']);
  $config['site']['ml_cookies']          = isset($_POST['ml_cookies']);
  $config['site']['ml_cgv']              = isset($_POST['ml_cgv']);
  $config['site']['ml_rgpd']             = isset($_POST['ml_rgpd']);

  // THEME
  $config['theme']['site_header'] = $_POST['site_header'] ?? 'header_topbar';
  $config['theme']['home_hero']   = $_POST['home_hero'] ?? 'hero_image';
  $config['theme']['theme_mode']  = ($_POST['theme_mode'] ?? 'dark') === 'light' ? 'light' : 'dark';
  $config['theme']['font_pair']   = $_POST['font_pair'] ?? 'pair1';

  // FORMULAIRE DE CONTACT (champs)
  $fields = isset($_POST['contact_fields']) && is_array($_POST['contact_fields']) ? array_values($_POST['contact_fields']) : [];
  $config['contact_form']['fields'] = $fields;

  // Écriture JSON
  if (!is_dir(dirname($configPath))) {
    mkdir(dirname($configPath), 0775, true);
  }
  file_put_contents($configPath, json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
  $save_message = 'Configuration enregistrée.';
}

$contactFields = $config['contact_form']['fields'] ?? [];
function cf_checked(array $fields, string $value) {
  return in_array($value, $fields, true) ? 'checked' : '';
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Admin CMS</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:#020617;color:#e5e7eb;}
    a{color:#38bdf8;text-decoration:none;}
    .cms-wrap{max-width:960px;margin:0 auto;padding:20px 16px 40px;}
    h1{font-size:1.6rem;margin:0 0 8px;}
    h2{font-size:1.15rem;margin:0 0 6px;}
    p{font-size:.9rem;margin:0 0 8px;}
    .card{border:1px solid #1f2937;border-radius:10px;padding:12px 12px 14px;margin-bottom:14px;background:#020617;}
    .row{margin-bottom:10px;display:flex;flex-direction:column;gap:4px;}
    .row label{font-size:.8rem;color:#9ca3af;}
    .row input,.row textarea,.row select{border-radius:6px;border:1px solid #374151;background:#020617;color:#e5e7eb;padding:7px 9px;font-size:.9rem;}
    .btn-primary{display:inline-block;padding:8px 16px;border-radius:999px;border:none;background:#0ea5e9;color:#020617;font-weight:600;cursor:pointer;font-size:.9rem;}
    .btn-primary:hover{filter:brightness(1.05);}
    .btn-secondary{display:inline-block;padding:6px 12px;border-radius:999px;border:1px solid #4b5563;background:transparent;color:#e5e7eb;font-size:.75rem;}
    .btn-secondary:hover{background:#111827;}
    .topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
    .msg-error{color:#f97373;font-size:.85rem;margin-bottom:10px;}
    .msg-ok{color:#34d399;font-size:.85rem;margin-bottom:10px;}
    .checkbox-grid{display:flex;flex-wrap:wrap;gap:8px;font-size:.8rem;}
    .checkbox-grid label{display:flex;align-items:center;gap:4px;}
    .login-box{max-width:340px;margin:80px auto;border:1px solid #1f2937;border-radius:10px;padding:16px;background:#020617;}
    .login-box h1{text-align:center;margin-bottom:6px;}
    .login-box p{text-align:center;margin-bottom:14px;}
  </style>
</head>
<body>
<?php if (!$logged): ?>
  <div class="login-box">
    <h1>Admin CMS</h1>
    <p>Accès réservé.</p>
    <?php if ($login_error): ?><p class="msg-error"><?php echo htmlspecialchars($login_error); ?></p><?php endif; ?>
    <form method="post">
      <input type="hidden" name="action" value="login">
      <div class="row">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
      <div class="row">
        <label>Mot de passe</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn-primary">Se connecter</button>
    </form>
  </div>
<?php else: ?>
  <div class="cms-wrap">
    <div class="topbar">
      <div>
        <h1>Configuration du site</h1>
        <p style="margin:0;font-size:.8rem;color:#9ca3af;">Domaine : <?php echo htmlspecialchars($config['site']['domain']); ?></p>
      </div>
      <div>
        <a href="admin-cms.php?logout=1" class="btn-secondary">Se déconnecter</a>
      </div>
    </div>

    <?php if ($save_message): ?><p class="msg-ok"><?php echo htmlspecialchars($save_message); ?></p><?php endif; ?>

    <form method="post">
      <input type="hidden" name="action" value="save">

      <div class="card">
        <h2>1. Logo</h2>
        <div class="row"><label>Logo</label><input type="text" name="logo" value="<?php echo htmlspecialchars($config['site']['logo']); ?>"></div>
        <div class="row"><label>Logo mail</label><input type="text" name="logo_mail" value="<?php echo htmlspecialchars($config['site']['logo_mail']); ?>"></div>
        <div class="row"><label>Photo contact</label><input type="text" name="contact_photo" value="<?php echo htmlspecialchars($config['site']['contact_photo']); ?>"></div>
      </div>

      <div class="card">
        <h2>2. Header & Hero</h2>
        <div class="row">
          <label>Type de header</label>
          <select name="site_header">
            <option value="header_topbar" <?php echo $config['theme']['site_header']==='header_topbar'?'selected':''; ?>>Header topbar</option>
            <option value="header_centered" <?php echo $config['theme']['site_header']==='header_centered'?'selected':''; ?>>Header centré</option>
            <option value="header_overlay_bottomnav" <?php echo $config['theme']['site_header']==='header_overlay_bottomnav'?'selected':''; ?>>Header overlay bas</option>
          </select>
        </div>
        <div class="row">
          <label>Hero accueil</label>
          <select name="home_hero">
            <option value="hero_image" <?php echo $config['theme']['home_hero']==='hero_image'?'selected':''; ?>>Hero image</option>
            <option value="hero_video" <?php echo $config['theme']['home_hero']==='hero_video'?'selected':''; ?>>Hero vidéo</option>
            <option value="hero_slideshow" <?php echo $config['theme']['home_hero']==='hero_slideshow'?'selected':''; ?>>Hero diaporama</option>
            <option value="hero_parallax_image" <?php echo $config['theme']['home_hero']==='hero_parallax_image'?'selected':''; ?>>Hero parallax image</option>
            <option value="hero_parallax_video" <?php echo $config['theme']['home_hero']==='hero_parallax_video'?'selected':''; ?>>Hero parallax vidéo</option>
            <option value="hero_minimal" <?php echo $config['theme']['home_hero']==='hero_minimal'?'selected':''; ?>>Hero minimal</option>
            <option value="hero_split" <?php echo $config['theme']['home_hero']==='hero_split'?'selected':''; ?>>Hero split</option>
          </select>
        </div>
      </div>

      <div class="card">
        <h2>3. Couples de polices</h2>
        <div class="row">
          <label>Couple de polices</label>
          <select name="font_pair">
            <option value="pair1" <?php echo $config['theme']['font_pair']==='pair1'?'selected':''; ?>>Poppins / Inter</option>
            <option value="pair2" <?php echo $config['theme']['font_pair']==='pair2'?'selected':''; ?>>Playfair Display / Roboto</option>
            <option value="pair3" <?php echo $config['theme']['font_pair']==='pair3'?'selected':''; ?>>Montserrat / Open Sans</option>
            <option value="pair4" <?php echo $config['theme']['font_pair']==='pair4'?'selected':''; ?>>Lora / Source Sans Pro</option>
            <option value="pair5" <?php echo $config['theme']['font_pair']==='pair5'?'selected':''; ?>>Raleway / Nunito</option>
          </select>
        </div>
      </div>

      <div class="card">
        <h2>4. Réseaux sociaux</h2>
        <div class="row"><label>Facebook</label><input type="text" name="facebook" value="<?php echo htmlspecialchars($config['site']['facebook']); ?>"></div>
        <div class="row"><label>Instagram</label><input type="text" name="instagram" value="<?php echo htmlspecialchars($config['site']['instagram']); ?>"></div>
        <div class="row"><label>LinkedIn</label><input type="text" name="linkedin" value="<?php echo htmlspecialchars($config['site']['linkedin']); ?>"></div>
        <div class="row"><label>YouTube</label><input type="text" name="youtube" value="<?php echo htmlspecialchars($config['site']['youtube']); ?>"></div>
      </div>

      <div class="card">
        <h2>5. Google Analytics</h2>
        <div class="row"><label>ID GA4</label><input type="text" name="google_analytics_id" value="<?php echo htmlspecialchars($config['site']['google_analytics_id']); ?>"></div>
      </div>

      <div class="card">
        <h2>6. Thème</h2>
        <div class="row">
          <label>Mode</label>
          <select name="theme_mode">
            <option value="dark" <?php echo $config['theme']['theme_mode']==='dark'?'selected':''; ?>>Sombre</option>
            <option value="light" <?php echo $config['theme']['theme_mode']==='light'?'selected':''; ?>>Clair</option>
          </select>
        </div>
      </div>

      <div class="card">
        <h2>7. Champs du formulaire de contact</h2>
        <p>Cocher les champs à afficher.</p>
        <div class="checkbox-grid">
          <label><input type="checkbox" name="contact_fields[]" value="nom" <?php echo cf_checked($contactFields,'nom'); ?>> Nom</label>
          <label><input type="checkbox" name="contact_fields[]" value="prenom" <?php echo cf_checked($contactFields,'prenom'); ?>> Prénom</label>
          <label><input type="checkbox" name="contact_fields[]" value="email" <?php echo cf_checked($contactFields,'email'); ?>> Email</label>
          <label><input type="checkbox" name="contact_fields[]" value="telephone" <?php echo cf_checked($contactFields,'telephone'); ?>> Téléphone</label>
          <label><input type="checkbox" name="contact_fields[]" value="adresse" <?php echo cf_checked($contactFields,'adresse'); ?>> Adresse</label>
          <label><input type="checkbox" name="contact_fields[]" value="cp" <?php echo cf_checked($contactFields,'cp'); ?>> Code postal</label>
          <label><input type="checkbox" name="contact_fields[]" value="ville" <?php echo cf_checked($contactFields,'ville'); ?>> Ville</label>
          <label><input type="checkbox" name="contact_fields[]" value="entreprise" <?php echo cf_checked($contactFields,'entreprise'); ?>> Société</label>
          <label><input type="checkbox" name="contact_fields[]" value="sujet" <?php echo cf_checked($contactFields,'sujet'); ?>> Sujet</label>
          <label><input type="checkbox" name="contact_fields[]" value="message" <?php echo cf_checked($contactFields,'message'); ?>> Message</label>
        </div>
      </div>

      <div class="card">
        <h2>8. Infos société</h2>
        <div class="row"><label>Nom de la société</label><input type="text" name="company_name" value="<?php echo htmlspecialchars($config['site']['company_name']); ?>"></div>
        <div class="row"><label>Slug</label><input type="text" name="company_slug" value="<?php echo htmlspecialchars($config['site']['company_slug']); ?>"></div>
        <div class="row"><label>Accroche / slogan</label><input type="text" name="tagline" value="<?php echo htmlspecialchars($config['site']['tagline']); ?>"></div>
        <div class="row"><label>Adresse</label><input type="text" name="address_line1" value="<?php echo htmlspecialchars($config['site']['address_line1']); ?>"></div>
        <div class="row"><label>Code postal</label><input type="text" name="postal_code" value="<?php echo htmlspecialchars($config['site']['postal_code']); ?>"></div>
        <div class="row"><label>Ville</label><input type="text" name="city" value="<?php echo htmlspecialchars($config['site']['city']); ?>"></div>
        <div class="row"><label>Pays</label><input type="text" name="country" value="<?php echo htmlspecialchars($config['site']['country']); ?>"></div>
        <div class="row"><label>Téléphone</label><input type="text" name="phone" value="<?php echo htmlspecialchars($config['site']['phone']); ?>"></div>
        <div class="row"><label>Mobile</label><input type="text" name="mobile" value="<?php echo htmlspecialchars($config['site']['mobile']); ?>"></div>
        <div class="row"><label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($config['site']['email']); ?>"></div>
        <div class="row"><label>Email admin</label><input type="email" name="email_admin" value="<?php echo htmlspecialchars($config['site']['email_admin']); ?>"></div>
        <div class="row"><label>SIREN</label><input type="text" name="siren" value="<?php echo htmlspecialchars($config['site']['siren']); ?>"></div>
        <div class="row"><label>APE</label><input type="text" name="ape" value="<?php echo htmlspecialchars($config['site']['ape']); ?>"></div>
        <div class="row"><label>TVA</label><input type="text" name="tva" value="<?php echo htmlspecialchars($config['site']['tva']); ?>"></div>
      </div>

      <div style="margin-top:14px;">
        <button type="submit" class="btn-primary">💾 Enregistrer</button>
      </div>

    </form>
  </div>
<?php endif; ?>
</body>
</html>
