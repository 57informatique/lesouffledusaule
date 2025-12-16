<?php
$site  = require __DIR__ . '/app/config_site.php';
$theme = require __DIR__ . '/app/config_theme.php';
require __DIR__ . '/app/core/functions.php';

site_head('Grille de modules - ' . ($site['company_name'] ?? 'Mon Site'));
include __DIR__ . '/master/modules/mod_' . $theme['site_header'] . '.php';
?>

<main class="modules-grid-page">
  <div class="wrap-1200" style="padding:32px 16px 8px;">
    <h1>Grille de modules (aperçu rapide)</h1>
    <p class="page-banner-sub">
      Visualisez tous les modules dans une grille. Cliquez sur le nom pour copier le code source.
    </p>
  </div>

  <?php
  $files = glob(__DIR__ . '/master/modules/mod_*.php');
  $modules = [];
  foreach ($files as $file) {
    $modules[] = basename($file);
  }
  sort($modules);
  ?>

  <div class="wrap-1200" style="padding:16px;">
    <div class="modules-grid">
      <?php foreach ($modules as $filename): ?>
        <?php
          $path = __DIR__ . '/master/modules/' . $filename;
          if (!is_file($path)) { continue; }
          $html_source = file_get_contents($path);
          $mod_name    = substr($filename, 0, -4);
        ?>
        <div class="modules-grid-item">
          <div class="module-preview">
            <button type="button"
                    class="module-label"
                    data-snippet="<?php echo htmlspecialchars($html_source, ENT_QUOTES); ?>">
              <?php echo htmlspecialchars($mod_name); ?>
            </button>
            <div class="module-preview-inner">
              <?php include $path; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<script>
(function(){
  const labels=document.querySelectorAll('.module-label');
  if(!labels.length)return;
  labels.forEach(function(btn){
    btn.dataset.original=btn.textContent;
    btn.addEventListener('click',function(){
      const snippet=this.getAttribute('data-snippet');
      if(!snippet)return;
      if(navigator.clipboard && navigator.clipboard.writeText){
        navigator.clipboard.writeText(snippet);
      }else{
        const ta=document.createElement('textarea');
        ta.value=snippet;
        document.body.appendChild(ta);
        ta.select();
        try{document.execCommand('copy');}catch(err){}
        document.body.removeChild(ta);
      }
      this.textContent='Copié !';
      setTimeout(()=>{this.textContent=this.dataset.original||'Copier';},1200);
    });
  });
})();
</script>

<?php site_footer($site); ?>
