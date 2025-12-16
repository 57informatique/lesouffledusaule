<?php
$video_src = $media_video_src ?? 'assets/videos/hero.mp4';
?>
<div class="feature-media feature-media-video">
  <div class="feature-media-video-inner">
    <video autoplay muted loop playsinline>
      <source src="<?php echo htmlspecialchars($video_src); ?>" type="video/mp4">
    </video>
  </div>
</div>
