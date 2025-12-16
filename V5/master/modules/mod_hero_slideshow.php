<section class="hero hero-slideshow">
  <div class="hero-slides">
    <div class="hero-slide is-active">
      <div class="hero-bg hero-bg--image">
        <img src="assets/images/slideshow/slide1.jpg" alt="Terrasses et jardins, un espace de vie au grand air" loading="lazy">
      </div>
      <div class="hero-overlay"></div>
      <div class="hero-content wrap-1200" data-anim="fade-up">
        <p class="hero-kicker">Terrasses & jardins</p>
        <h1>Un espace de vie<br>au grand air</h1>
        <p class="hero-text">Bois, pierre, végétaux et lumière : nous combinons les matières pour créer des ambiances uniques.</p>
        <div class="hero-actions">
          <a href="/galerie.php" class="btn-primary">S'inspirer</a>
          <a href="/contact.php" class="btn-ghost">Nous contacter</a>
        </div>
      </div>
    </div>

    <div class="hero-slide">
      <div class="hero-bg hero-bg--image">
        <img src="assets/images/slideshow/slide2.jpg" alt="Spas et bien-être, votre refuge à deux pas du salon" loading="lazy">
      </div>
      <div class="hero-overlay"></div>
      <div class="hero-content wrap-1200" data-anim="fade-up">
        <p class="hero-kicker">Spas & bien-être</p>
        <h1>Votre refuge<br>à deux pas du salon</h1>
        <p class="hero-text">Une eau chaude, une lumière douce, un environnement végétal : tout est pensé pour vous apaiser.</p>
        <div class="hero-actions">
          <a href="/custom1.php" class="btn-primary">Voir les prestations</a>
          <a href="/contact.php" class="btn-ghost">Demander un rendez-vous</a>
        </div>
      </div>
    </div>

    <div class="hero-slide">
      <div class="hero-bg hero-bg--image">
        <img src="assets/images/slideshow/slide3.jpg" alt="Éclairage et ambiance pour prolonger les soirées" loading="lazy">
      </div>
      <div class="hero-overlay"></div>
      <div class="hero-content wrap-1200" data-anim="fade-up">
        <p class="hero-kicker">Eclairage & ambiance</p>
        <h1>Prolongez les soirées<br>jusqu'à la dernière lumière</h1>
        <p class="hero-text">Des éclairages subtils pour mettre en valeur vos plantations, vos bassins et vos zones de vie.</p>
        <div class="hero-actions">
          <a href="/galerie.php" class="btn-primary">Galerie photos</a>
          <a href="/contact.php" class="btn-ghost">Un projet ?</a>
        </div>
      </div>
    </div>
  </div>

  <div class="hero-dots">
    <button class="dot is-active" data-slide="0" aria-label="Slide 1"></button>
    <button class="dot" data-slide="1" aria-label="Slide 2"></button>
    <button class="dot" data-slide="2" aria-label="Slide 3"></button>
  </div>
</section>
<script>
(function(){
  const root=document.querySelector('.hero-slideshow');
  if(!root)return;
  const slides=root.querySelectorAll('.hero-slide');
  const dots=root.querySelectorAll('.dot');
  let index=0;
  const show=i=>{
    slides.forEach((s,idx)=>s.classList.toggle('is-active',idx===i));
    dots.forEach((d,idx)=>d.classList.toggle('is-active',idx===i));
    index=i;
  };
  dots.forEach((d,idx)=>d.addEventListener('click',()=>show(idx)));
  setInterval(()=>show((index+1)%slides.length),8000);
})();
</script>
