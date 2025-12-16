<?php
$youtube_id = $media_youtube_id ?? 'XXXXXXXXXXX';
?>
<div class="feature-media feature-media-video">
  <div class="feature-media-video-inner">
    <iframe src="https://www.youtube.com/embed/<?php echo htmlspecialchars($youtube_id); ?>"
            title="Présentation vidéo"
            loading="lazy"
            allowfullscreen></iframe>
  </div>
</div>
