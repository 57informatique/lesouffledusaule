<?php
$menu_items = $site['menu'] ?? [];

$phone      = $site['contact']['phone'] ?? '';
$phone_href = $phone ? 'tel:' . preg_replace('/\s+/', '', $phone) : '#';
$contact_url = '/contact.php';
$map_url     = '/contact.php#map';
?>
<div id="menu_appli_contenu">
  <ul>
    <?php
    $first = true;
    foreach ($menu_items as $item):
      if (!empty($item['show_mobile']) === false) { continue; }
      $href = $item['url'] ?? '#';
      $class = $first ? 'niv1' : 'niv2';
      $first = false;
    ?>
      <li class="<?php echo $class; ?>">
        <a href="<?php echo htmlspecialchars($href); ?>">
          <?php echo htmlspecialchars($item['label']); ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
  <div id="menu_appli_fermer"><span>x</span></div>
</div>

<div id="menu_appli">
  <div id="menu_appli_left">
    <div id="menu_appli_page" class="menu_item">
      <div class="menu_icon">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
       stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <line x1="3" y1="6" x2="21" y2="6"></line>
    <line x1="3" y1="12" x2="21" y2="12"></line>
    <line x1="3" y1="18" x2="21" y2="18"></line>
  </svg>
</div>

      <div class="menu_titre">Menu</div>
    </div>
    <div id="menu_appli_appel" class="menu_item">
      <a href="<?php echo htmlspecialchars($phone_href); ?>">
        <div class="menu_icon">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
       stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M22 16.92V21a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3 5.18 2 2 0 0 1 5 3h4.09a1 1 0 0 1 1 .75l1.35 5a1 1 0 0 1-.3 1L9.91 12.7a16 16 0 0 0 7.39 7.39l2-1.27a1 1 0 0 1 1 .05z"></path>
  </svg>
</div>

        <div class="menu_titre">Appel</div>
      </a>
    </div>
    <div id="menu_appli_plan" class="menu_item">
      <a href="<?php echo htmlspecialchars($map_url); ?>">
        <div class="menu_icon">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
       stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"></path>
    <circle cx="12" cy="10" r="3"></circle>
  </svg>
</div>


        <div class="menu_titre">Plan</div>
      </a>
    </div>
  </div>
  <div id="menu_appli_right">
    <a href="<?php echo htmlspecialchars($contact_url); ?>">Devis gratuit</a>
  </div>
</div>

<script>
(function(){
  const panel=document.getElementById('menu_appli_contenu');
  const openBtn=document.getElementById('menu_appli_page');
  const closeBtn=document.getElementById('menu_appli_fermer');
  if(!panel || !openBtn || !closeBtn)return;
  function open(){panel.style.display='block';}
  function close(){panel.style.display='none';}
  openBtn.addEventListener('click',open);
  closeBtn.addEventListener('click',close);
  panel.querySelectorAll('a').forEach(function(a){a.addEventListener('click',close);});
})();
</script>
