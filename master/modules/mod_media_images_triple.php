<?php
$src_main  = $media_src_main      ?? 'assets/images/hero/hero.jpg';
$alt_main  = $media_alt_main      ?? 'Image principale';
$src_sec   = $media_src_secondary ?? $src_main;
$alt_sec   = $media_alt_secondary ?? $alt_main;
$src_third = $media_src_third     ?? $src_main;
$alt_third = $media_alt_third     ?? $alt_main;
?>
<div class="feature-media feature-media-3img media-offset-down">
  <div class="feature-media-main">
    <img src="<?php echo htmlspecialchars($src_main); ?>"
         alt="<?php echo htmlspecialchars($alt_main); ?>"
         loading="lazy"
         class="img-rounded">
  </div>
  <div class="feature-media-secondary">
    <img src="<?php echo htmlspecialchars($src_sec); ?>"
         alt="<?php echo htmlspecialchars($alt_sec); ?>"
         loading="lazy"
         class="img-rounded">
  </div>
  <div class="feature-media-third">
    <img src="<?php echo htmlspecialchars($src_third); ?>"
         alt="<?php echo htmlspecialchars($alt_third); ?>"
         loading="lazy"
         class="img-rounded">
  </div>
</div>
