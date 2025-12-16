<?php
function site_head(string $title = 'Site vitrine') {
  global $theme, $site;
  $fontPresetKey = $theme['font_preset'] ?? 'preset1';
  $presets       = $theme['font_presets'] ?? [];
  $fontConf      = $presets[$fontPresetKey] ?? null;
  ?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($title); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php if ($fontConf && !empty($fontConf['google_href'])): ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="<?php echo htmlspecialchars($fontConf['google_href'], ENT_QUOTES); ?>" rel="stylesheet">
    <style>
      :root{
        --font-body: <?php echo $fontConf['body_css']; ?>;
        --font-heading: <?php echo $fontConf['heading_css']; ?>;
      }
    </style>
  <?php endif; ?>
  <link rel="stylesheet" href="/assets/css/front.css">
</head>
<body>
<?php
}

/**
 * Footer global + scripts front
 */
function site_footer(array $site = []) {
  include __DIR__ . '/../../master/modules/mod_footer_premium.php';
  ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
// Animation simple au scroll (reveals)
const revealEls = document.querySelectorAll('[data-anim]');
const onScroll = () => {
  const h = window.innerHeight || document.documentElement.clientHeight;
  revealEls.forEach(el => {
    const rect = el.getBoundingClientRect();
    if (rect.top < h - 80) el.classList.add('is-visible');
  });
};
document.addEventListener('scroll', onScroll);
document.addEventListener('DOMContentLoaded', onScroll);
</script>
</body>
</html>
<?php
}

/**
 * Rendu dynamique des sections en fonction d'un fichier JSON (admin light)
 * app/sections.json :
 * {
 *   "index": [
 *     "mod_section_3_col_services",
 *     "mod_section_chiffres_cles"
 *   ]
 * }
 */
function render_sections(string $pageKey): void {
  $file = __DIR__ . '/../sections.json';
  if (!is_file($file)) {
    return;
  }
  $json = json_decode(file_get_contents($file), true);
  if (empty($json[$pageKey]) || !is_array($json[$pageKey])) {
    return;
  }
  foreach ($json[$pageKey] as $modName) {
    $modName = preg_replace('/[^a-zA-Z0-9_]/', '', $modName);
    if ($modName === '') continue;
    $path = __DIR__ . '/../../master/modules/' . $modName . '.php';
    if (is_file($path)) {
      include $path;
    }
  }
}
