<?php
function site_head(string $title = 'Site vitrine') {
  global $theme, $site;
  $fontPresetKey = $theme['font_preset'] ?? 'preset1';
  $presets       = $theme['font_presets'] ?? [];
  $fontConf      = $presets[$fontPresetKey] ?? null;
  $cssFile = '/assets/css/front.css';
  $cssPath = __DIR__ . '/../../assets/css/front.css';
  $cssVer  = file_exists($cssPath) ? filemtime($cssPath) : time();
  ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <link rel="icon" type="image/png" href="/assets/images/favicon.png">
  <link rel="apple-touch-icon" href="/assets/images/favicon.png">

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
<link rel="stylesheet" href="<?php echo $cssFile . '?v=' . $cssVer; ?>">
</head>
<body>
<?php
}

function site_footer(array $site = []) {
  include __DIR__ . '/../../master/modules/mod_footer_premium.php';
  ?>
<button class="btn-backtotop" type="button" aria-label="Remonter en haut">↑</button>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
// Animation simple au scroll (reveals) + parallax + back-to-top
(function(){
  const revealEls = document.querySelectorAll('[data-anim]');
  const parallaxEls = document.querySelectorAll('.hero-bg--parallax, .section-bg--parallax');
  const backBtn = document.querySelector('.btn-backtotop');

  const onScroll = () => {
    const h = window.innerHeight || document.documentElement.clientHeight;
    const y = window.scrollY || window.pageYOffset || 0;

    revealEls.forEach(el => {
      const rect = el.getBoundingClientRect();
      if (rect.top < h - 80) el.classList.add('is-visible');
    });

    parallaxEls.forEach(el => {
      const speed = 0.25;
      const offset = (el.getBoundingClientRect().top + y) * speed * -1;
      el.style.transform = 'translate3d(0,'+offset+'px,0)';
    });

    if (backBtn) {
      if (y > 300) backBtn.classList.add('is-visible');
      else backBtn.classList.remove('is-visible');
    }
  };

  document.addEventListener('scroll', onScroll);
  document.addEventListener('DOMContentLoaded', onScroll);

  if (backBtn) {
    backBtn.addEventListener('click', function(){
      window.scrollTo({top:0, behavior:'smooth'});
    });
  }
})();
</script>
</body>
</html>
<?php
}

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
