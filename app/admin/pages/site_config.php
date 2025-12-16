<?php
// app/admin/pages/site_config.php

session_start();

// --- Login simple protégé par email + mot de passe ---
$CONFIG_EMAIL    = 'contact@57informatique.fr';
$CONFIG_PASSWORD = 'Sdfklm789';

$configFile = __DIR__ . '/../../data/site_config.json';
if (!is_dir(dirname($configFile))) {
    @mkdir(dirname($configFile), 0775, true);
}

$config = [
    'logo_path'       => 'assets/images/logo.png',
    'header_type'     => 'hero_image',
    'header_title'    => 'Créez un lieu de vie à ciel ouvert',
    'header_subtitle' => 'Terrasses, spas, piscines et jardins pour profiter pleinement de vos extérieurs.',
    'header_cta_label'=> 'Demander un devis',
    'header_cta_url'  => '/contact.php',
    'header_bg_image' => 'assets/images/hero/hero.jpg',
    'header_bg_video' => 'assets/videos/hero.mp4',
    'font_pair'       => 'pair1',
    'social_facebook' => '',
    'social_instagram'=> '',
    'social_linkedin' => '',
    'social_youtube'  => '',
    'analytics_id'    => '',
    'theme_mode'      => 'dark',
    'contact_fields'  => ['nom','prenom','email','telephone','sujet','message'],
    'company_name'    => '',
    'company_slogan'  => '',
    'company_address' => '',
    'company_zip'     => '',
    'company_city'    => '',
    'company_phone'   => '',
    'company_mobile'  => '',
    'company_email'   => '',
    'company_siren'   => '',
    'company_ape'     => '',
    'company_tva'     => '',
];

// Charger le JSON s'il existe
if (file_exists($configFile)) {
    $json = file_get_contents($configFile);
    $stored = json_decode($json, true);
    if (is_array($stored)) {
        $config = array_merge($config, $stored);
    }
}

// Gestion login
$logged = !empty($_SESSION['site_config_logged']) && $_SESSION['site_config_logged'] === true;
$login_error = '';

if (!$logged && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = trim($_POST['email'] ?? '');
    $pass  = trim($_POST['password'] ?? '');
    if ($email === $CONFIG_EMAIL && $pass === $CONFIG_PASSWORD) {
        $_SESSION['site_config_logged'] = true;
        $logged = true;
    } else {
        $login_error = 'Identifiants incorrects.';
    }
}

// Déconnexion éventuelle
if ($logged && isset($_GET['logout']) && $_GET['logout'] === '1') {
    $_SESSION['site_config_logged'] = false;
    $logged = false;
    header('Location: index.php?page=site_config');
    exit;
}

// Enregistrement config
$save_message = '';
if ($logged && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {

    $config['logo_path']       = trim($_POST['logo_path'] ?? $config['logo_path']);
    $config['header_type']     = trim($_POST['header_type'] ?? $config['header_type']);
    $config['header_title']    = trim($_POST['header_title'] ?? $config['header_title']);
    $config['header_subtitle'] = trim($_POST['header_subtitle'] ?? $config['header_subtitle']);
    $config['header_cta_label']= trim($_POST['header_cta_label'] ?? $config['header_cta_label']);
    $config['header_cta_url']  = trim($_POST['header_cta_url'] ?? $config['header_cta_url']);
    $config['header_bg_image'] = trim($_POST['header_bg_image'] ?? $config['header_bg_image']);
    $config['header_bg_video'] = trim($_POST['header_bg_video'] ?? $config['header_bg_video']);

    $config['font_pair']       = trim($_POST['font_pair'] ?? $config['font_pair']);

    $config['social_facebook'] = trim($_POST['social_facebook'] ?? '');
    $config['social_instagram']= trim($_POST['social_instagram'] ?? '');
    $config['social_linkedin'] = trim($_POST['social_linkedin'] ?? '');
    $config['social_youtube']  = trim($_POST['social_youtube'] ?? '');

    $config['analytics_id']    = trim($_POST['analytics_id'] ?? '');

    $config['theme_mode']      = in_array($_POST['theme_mode'] ?? '', ['dark','light'], true) ? $_POST['theme_mode'] : 'dark';

    $config['contact_fields']  = isset($_POST['contact_fields']) && is_array($_POST['contact_fields'])
                                 ? array_values($_POST['contact_fields'])
                                 : [];

    $config['company_name']    = trim($_POST['company_name'] ?? '');
    $config['company_slogan']  = trim($_POST['company_slogan'] ?? '');
    $config['company_address'] = trim($_POST['company_address'] ?? '');
    $config['company_zip']     = trim($_POST['company_zip'] ?? '');
    $config['company_city']    = trim($_POST['company_city'] ?? '');
    $config['company_phone']   = trim($_POST['company_phone'] ?? '');
    $config['company_mobile']  = trim($_POST['company_mobile'] ?? '');
    $config['company_email']   = trim($_POST['company_email'] ?? '');
    $config['company_siren']   = trim($_POST['company_siren'] ?? '');
    $config['company_ape']     = trim($_POST['company_ape'] ?? '');
    $config['company_tva']     = trim($_POST['company_tva'] ?? '');

    file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $save_message = 'Configuration enregistrée.';
}

// Fonctions utilitaires locales
function sc_checked($arr, $value) {
    return in_array($value, (array)$arr, true) ? 'checked' : '';
}
?>
<div class="admin-page">

  <?php if (!$logged): ?>

    <h1>Configuration du site</h1>
    <p>Accès protégé. Merci de vous identifier.</p>
    <?php if ($login_error): ?>
      <p class="admin-error"><?php echo htmlspecialchars($login_error); ?></p>
    <?php endif; ?>

    <form method="post" class="admin-login-form">
      <input type="hidden" name="action" value="login">
      <div class="admin-form-row">
        <label>Email</label>
        <input type="email" name="email" required value="">
      </div>
      <div class="admin-form-row">
        <label>Mot de passe</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn-primary">Se connecter</button>
    </form>

  <?php else: ?>

    <div class="admin-header-row">
      <h1>Configuration du site</h1>
      <a href="index.php?page=site_config&amp;logout=1" class="btn-secondary">Se déconnecter</a>
    </div>

    <?php if ($save_message): ?>
      <p class="admin-success"><?php echo htmlspecialchars($save_message); ?></p>
    <?php endif; ?>

    <form method="post" class="admin-config-form">
      <input type="hidden" name="action" value="save">

      <!-- 1. Choix du logo -->
      <section class="admin-section">
        <h2>1. Logo</h2>
        <p>Le fichier du logo doit s’appeler <strong>logo.png</strong> ou <strong>logo.jpg</strong> et être placé dans <code>assets/images/</code>. Ce champ permet de rappeler le chemin utilisé dans les modules.</p>
        <div class="admin-form-row">
          <label>Chemin du logo</label>
          <input type="text" name="logo_path" value="<?php echo htmlspecialchars($config['logo_path']); ?>">
        </div>
      </section>

      <!-- 2. Header -->
      <section class="admin-section">
        <h2>2. Type de header & contenu</h2>
        <div class="admin-form-row">
          <label>Type de header</label>
          <select name="header_type">
            <option value="hero_image" <?php echo $config['header_type']==='hero_image'?'selected':''; ?>>Hero image fixe</option>
            <option value="hero_video" <?php echo $config['header_type']==='hero_video'?'selected':''; ?>>Hero vidéo</option>
            <option value="hero_slideshow" <?php echo $config['header_type']==='hero_slideshow'?'selected':''; ?>>Hero diaporama</option>
            <option value="hero_parallax_image" <?php echo $config['header_type']==='hero_parallax_image'?'selected':''; ?>>Hero parallax image</option>
            <option value="hero_parallax_video" <?php echo $config['header_type']==='hero_parallax_video'?'selected':''; ?>>Hero parallax vidéo</option>
          </select>
        </div>
        <div class="admin-form-row">
          <label>Titre (H1)</label>
          <input type="text" name="header_title" value="<?php echo htmlspecialchars($config['header_title']); ?>">
        </div>
        <div class="admin-form-row">
          <label>Texte d’accroche</label>
          <textarea name="header_subtitle" rows="3"><?php echo htmlspecialchars($config['header_subtitle']); ?></textarea>
        </div>
        <div class="admin-form-row">
          <label>Texte du bouton principal</label>
          <input type="text" name="header_cta_label" value="<?php echo htmlspecialchars($config['header_cta_label']); ?>">
        </div>
        <div class="admin-form-row">
          <label>URL du bouton principal</label>
          <input type="text" name="header_cta_url" value="<?php echo htmlspecialchars($config['header_cta_url']); ?>">
        </div>
        <div class="admin-form-row">
          <label>Image de fond (hero image / slideshow)</label>
          <input type="text" name="header_bg_image" value="<?php echo htmlspecialchars($config['header_bg_image']); ?>">
        </div>
        <div class="admin-form-row">
          <label>Vidéo de fond (hero vidéo / parallax vidéo)</label>
          <input type="text" name="header_bg_video" value="<?php echo htmlspecialchars($config['header_bg_video']); ?>">
        </div>
      </section>

      <!-- 3. Couples de polices -->
      <section class="admin-section">
        <h2>3. Couples de polices Google Fonts</h2>
        <p>Ces couples sont à relier à <code>config_theme.php</code> (heading / body).</p>
        <div class="admin-form-row">
          <label>Choix du couple</label>
          <select name="font_pair">
            <option value="pair1" <?php echo $config['font_pair']==='pair1'?'selected':''; ?>>Pair 1 : Poppins / Inter</option>
            <option value="pair2" <?php echo $config['font_pair']==='pair2'?'selected':''; ?>>Pair 2 : Playfair Display / Roboto</option>
            <option value="pair3" <?php echo $config['font_pair']==='pair3'?'selected':''; ?>>Pair 3 : Montserrat / Open Sans</option>
            <option value="pair4" <?php echo $config['font_pair']==='pair4'?'selected':''; ?>>Pair 4 : Lora / Source Sans Pro</option>
            <option value="pair5" <?php echo $config['font_pair']==='pair5'?'selected':''; ?>>Pair 5 : Raleway / Nunito</option>
          </select>
        </div>
      </section>

      <!-- 4. Réseaux sociaux -->
      <section class="admin-section">
        <h2>4. Réseaux sociaux</h2>
        <div class="admin-form-row">
          <label>Facebook</label>
          <input type="text" name="social_facebook" value="<?php echo htmlspecialchars($config['social_facebook']); ?>">
        </div>
        <div class="admin-form-row">
          <label>Instagram</label>
          <input type="text" name="social_instagram" value="<?php echo htmlspecialchars($config['social_instagram']); ?>">
        </div>
        <div class="admin-form-row">
          <label>LinkedIn</label>
          <input type="text" name="social_linkedin" value="<?php echo htmlspecialchars($config['social_linkedin']); ?>">
        </div>
        <div class="admin-form-row">
          <label>YouTube</label>
          <input type="text" name="social_youtube" value="<?php echo htmlspecialchars($config['social_youtube']); ?>">
        </div>
      </section>

      <!-- 5. Google Analytics -->
      <section class="admin-section">
        <h2>5. Identifiant Google Analytics</h2>
        <div class="admin-form-row">
          <label>ID GA4 (ex : G-XXXXXXX)</label>
          <input type="text" name="analytics_id" value="<?php echo htmlspecialchars($config['analytics_id']); ?>">
        </div>
      </section>

      <!-- 6. Thème clair / sombre -->
      <section class="admin-section">
        <h2>6. Thème</h2>
        <div class="admin-form-row">
          <label>Mode</label>
          <select name="theme_mode">
            <option value="dark" <?php echo $config['theme_mode']==='dark'?'selected':''; ?>>Sombre</option>
            <option value="light" <?php echo $config['theme_mode']==='light'?'selected':''; ?>>Clair</option>
          </select>
        </div>
      </section>

      <!-- 7. Champs du formulaire de contact -->
      <section class="admin-section">
        <h2>7. Champs du formulaire de contact</h2>
        <p>Cocher les champs à afficher dans le formulaire.</p>
        <div class="admin-form-row admin-form-checkboxes">
          <label><input type="checkbox" name="contact_fields[]" value="nom" <?php echo sc_checked($config['contact_fields'],'nom'); ?>> Nom</label>
          <label><input type="checkbox" name="contact_fields[]" value="prenom" <?php echo sc_checked($config['contact_fields'],'prenom'); ?>> Prénom</label>
          <label><input type="checkbox" name="contact_fields[]" value="email" <?php echo sc_checked($config['contact_fields'],'email'); ?>> Email</label>
          <label><input type="checkbox" name="contact_fields[]" value="telephone" <?php echo sc_checked($config['contact_fields'],'telephone'); ?>> Téléphone</label>
          <label><input type="checkbox" name="contact_fields[]" value="adresse" <?php echo sc_checked($config['contact_fields'],'adresse'); ?>> Adresse</label>
          <label><input type="checkbox" name="contact_fields[]" value="cp" <?php echo sc_checked($config['contact_fields'],'cp'); ?>> Code postal</label>
          <label><input type="checkbox" name="contact_fields[]" value="ville" <?php echo sc_checked($config['contact_fields'],'ville'); ?>> Ville</label>
          <label><input type="checkbox" name="contact_fields[]" value="entreprise" <?php echo sc_checked($config['contact_fields'],'entreprise'); ?>> Société</label>
          <label><input type="checkbox" name="contact_fields[]" value="sujet" <?php echo sc_checked($config['contact_fields'],'sujet'); ?>> Sujet</label>
          <label><input type="checkbox" name="contact_fields[]" value="message" <?php echo sc_checked($config['contact_fields'],'message'); ?>> Message</label>
        </div>
      </section>

      <!-- 8. Infos société -->
      <section class="admin-section">
        <h2>8. Informations de la société</h2>
        <div class="admin-form-row">
          <label>Raison sociale</label>
          <input type="text" name="company_name" value="<?php echo htmlspecialchars($config['company_name']); ?>">
        </div>
        <div class="admin-form-row">
          <label>Slogan / accroche</label>
          <input type="text" name="company_slogan" value="<?php echo htmlspecialchars($config['company_slogan']); ?>">
        </div>
        <div class="admin-form-row">
          <label>Adresse</label>
          <input type="text" name="company_address" value="<?php echo htmlspecialchars($config['company_address']); ?>">
        </div>
        <div class="admin-form-row">
          <label>Code postal</label>
          <input type="text" name="company_zip" value="<?php echo htmlspecialchars($config['company_zip']); ?>">
        </div>
        <div class="admin-form-row">
          <label>Ville</label>
          <input type="text" name="company_city" value="<?php echo htmlspecialchars($config['company_city']); ?>">
        </div>
        <div class="admin-form-row">
          <label>Téléphone</label>
          <input type="text" name="company_phone" value="<?php echo htmlspecialchars($config['company_phone']); ?>">
        </div>
        <div class="admin-form-row">
          <label>Mobile</label>
          <input type="text" name="company_mobile" value="<?php echo htmlspecialchars($config['company_mobile']); ?>">
        </div>
        <div class="admin-form-row">
          <label>Email</label>
          <input type="email" name="company_email" value="<?php echo htmlspecialchars($config['company_email']); ?>">
        </div>
        <div class="admin-form-row">
          <label>SIREN</label>
          <input type="text" name="company_siren" value="<?php echo htmlspecialchars($config['company_siren']); ?>">
        </div>
        <div class="admin-form-row">
          <label>APE</label>
          <input type="text" name="company_ape" value="<?php echo htmlspecialchars($config['company_ape']); ?>">
        </div>
        <div class="admin-form-row">
          <label>N° TVA</label>
          <input type="text" name="company_tva" value="<?php echo htmlspecialchars($config['company_tva']); ?>">
        </div>
      </section>

      <div class="admin-actions">
        <button type="submit" class="btn-primary">💾 Enregistrer la configuration</button>
      </div>

    </form>

  <?php endif; ?>

</div>

<style>
.admin-page{font-size:15px;color:#e5e7eb;}
.admin-page h1{margin-bottom:8px;font-size:1.5rem;}
.admin-header-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;}
.admin-form-row{margin-bottom:10px;display:flex;flex-direction:column;gap:4px;}
.admin-form-row label{font-size:.85rem;color:#9ca3af;}
.admin-form-row input,.admin-form-row textarea,.admin-form-row select{border-radius:6px;border:1px solid #374151;background:#020617;color:#e5e7eb;padding:7px 9px;font-size:.9rem;}
.admin-section{border:1px solid #1f2937;border-radius:10px;padding:12px 12px 14px;margin-bottom:14px;background:#020617;}
.admin-section h2{margin:0 0 6px;font-size:1.05rem;}
.admin-section p{margin:0 0 8px;font-size:.85rem;color:#9ca3af;}
.admin-form-checkboxes{display:flex;flex-wrap:wrap;gap:8px;}
.admin-form-checkboxes label{font-size:.8rem;}
.admin-actions{margin-top:14px;}
.admin-login-form{max-width:340px;border:1px solid #1f2937;border-radius:10px;padding:14px;background:#020617;}
.admin-error{color:#f87171;font-size:.9rem;margin-bottom:10px;}
.admin-success{color:#34d399;font-size:.9rem;margin-bottom:10px;}
.btn-primary{display:inline-block;padding:8px 16px;border-radius:999px;border:none;background:#0ea5e9;color:#020617;font-weight:600;cursor:pointer;font-size:.9rem;}
.btn-primary:hover{filter:brightness(1.05);}
.btn-secondary{display:inline-block;padding:6px 12px;border-radius:999px;border:1px solid #4b5563;background:transparent;color:#e5e7eb;font-size:.8rem;text-decoration:none;}
.btn-secondary:hover{background:#111827;}
</style>
