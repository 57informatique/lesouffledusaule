<?php
$src  = $media_src_main  ?? 'assets/images/hero/hero.jpg';
$alt  = $media_alt_main  ?? 'Image de mise en avant';
?>
<div class="feature-media feature-media-1img">
  <div class="feature-media-main">
    <img src="<?php echo htmlspecialchars($src); ?>"
         alt="<?php echo htmlspecialchars($alt); ?>"
         loading="lazy"
         class="img-rounded">
  </div>
</div>
