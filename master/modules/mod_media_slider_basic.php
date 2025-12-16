<?php
// $media_slider_images = [ ['src'=>'...', 'alt'=>'...'], ... ]
if (empty($media_slider_images) || !is_array($media_slider_images)) {
  $media_slider_images = [
    ['src' => 'assets/images/hero/hero.jpg',                'alt' => 'Vue 1'],
    ['src' => 'assets/images/slideshow/slide2.jpg',         'alt' => 'Vue 2'],
    ['src' => 'assets/images/slideshow/slide3.jpg',         'alt' => 'Vue 3'],
  ];
}
?>
<div class="feature-media feature-media-slider">
  <div class="feature-slider">
    <?php foreach ($media_slider_images as $idx => $img): ?>
      <div class="feature-slide<?php echo $idx === 0 ? ' is-active' : ''; ?>">
        <img src="<?php echo htmlspecialchars($img['src']); ?>"
             alt="<?php echo htmlspecialchars($img['alt']); ?>"
             loading="lazy">
      </div>
    <?php endforeach; ?>
  </div>
  <div class="feature-slider-dots">
    <?php foreach ($media_slider_images as $idx => $img): ?>
      <button type="button" class="<?php echo $idx === 0 ? 'is-active' : ''; ?>"></button>
    <?php endforeach; ?>
  </div>
</div>

<script>
(function(){
  const slider=document.querySelector('.feature-media-slider .feature-slider');
  if(!slider)return;
  const slides=slider.querySelectorAll('.feature-slide');
  const dots=slider.parentElement.querySelectorAll('.feature-slider-dots button');
  let index=0;
  function show(i){
    slides.forEach(function(s,idx){s.classList.toggle('is-active',idx===i);});
    dots.forEach(function(d,idx){d.classList.toggle('is-active',idx===i);});
    index=i;
  }
  dots.forEach(function(d,idx){d.addEventListener('click',function(){show(idx);});});
  show(0);
  setInterval(function(){show((index+1)%slides.length);},7000);
})();
</script>
