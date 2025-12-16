<?php
/**
 * SECTION PRINCIPALE FEATURE
 *
 * Personnalisation par classes sur <section> :
 *  - section--dark / section--light
 *  - section--boxed-1200 / section--boxed-1600 / section--full
 *  - section--reverse pour inverser texte / média sur desktop
 *
 * Choix du module média :
 *  - définir avant include :
 *      $feature_media_module = 'mod_media_image_simple.php';
 *    (ou une autre variante ci-dessous)
 *
 * Variables média disponibles pour les modules :
 *  - $media_src_main
 *  - $media_src_secondary
 *  - $media_src_third
 *  - $media_alt_main
 *  - $media_alt_secondary
 *  - $media_alt_third
 *  - $media_slider_images = [ ['src'=>..., 'alt'=>...], ... ]
 *  - $media_youtube_id
 *  - $media_video_src
 */

// mod_media_image_simple | mod_media_images_overlap | mod_media_images_triple | mod_media_slider_basic | mod_media_video_youtube | mod_media_video_local
$feature_media_module = 'mod_media_video_youtube.php';
if (!isset($feature_media_module) || !$feature_media_module) {$feature_media_module = 'mod_media_image_simple.php';}
if (empty($media_alt_main)) { $media_alt_main = 'Créez un lieu de vie à ciel ouvert';}
if (empty($media_src_main)) { $media_src_main = 'assets/images/hero/hero.jpg';}


// Double
$media_src_main       = 'assets/images/hero/hero.jpg';
$media_src_secondary  = 'assets/images/hero/hero-parallax.jpg';
$media_alt_main       = 'Terrasse bois & spa';
$media_alt_secondary  = 'Piscine & jardin éclairé';


// Triple
$media_src_main      = 'assets/images/slideshow/slide1.jpg';
$media_src_secondary = 'assets/images/slideshow/slide2.jpg';
$media_src_third     = 'assets/images/slideshow/slide3.jpg';
$media_alt_main      = 'Eclairage jardin';
$media_alt_secondary = 'Spa extérieur';
$media_alt_third     = 'Terrasse moderne';


// Slider
$media_slider_images  = [
  ['src' => 'assets/images/slideshow/slide1.jpg', 'alt' => 'Jardin de jour'],
  ['src' => 'assets/images/slideshow/slide2.jpg', 'alt' => 'Ambiance spa'],
  ['src' => 'assets/images/slideshow/slide3.jpg', 'alt' => 'Terrasse de nuit'],
];

// Youtube
$media_youtube_id     = 'dQw4w9WgXcQ';

// Local vidéo
$media_video_src = 'assets/videos/hero.mp4'; // ta vidéo locale

?>
<section class="section section-feature section--dark section--boxed-1200" data-anim="fade-up">
  <div class="section-inner">
    <div class="section-body">
      <!-- COLONNE TEXTE -->
      <div class="col col-text">
        <p class="section-kicker">Aménagements extérieurs &amp; bien-être</p>
        <h2>Créez un lieu de vie à ciel ouvert</h2>
        <hr>
        <p>Terrasses, spas, piscines, coins détente et jardins sur-mesure. Nous imaginons et réalisons des espaces extérieurs pensés pour l’été, mais agréables toute l’année.</p>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed posuere, lacus eget porta ultricies, urna risus malesuada nulla, ut fermentum elit quam in risus.</p>
        <p>Curabitur commodo, ex sed facilisis fringilla, metus ipsum vehicula elit, a molestie elit lacus sed nisl.</p>
        <div class="hero-actions">
          <a href="/contact.php" class="btn-primary">Demander un devis</a>
          <a href="/galerie.php" class="btn-ghost">Voir les réalisations</a>
        </div>
      </div>

      <!-- COLONNE MEDIA -->
      <div class="col col-media media-middle">
        <?php
          // Sécurisation minimale : on force dans master/modules/
          $media_path = __DIR__ . '/' . basename($feature_media_module);
          if (is_file($media_path)) {
            include $media_path;
          } else {
            // fallback simple image si module introuvable
            include __DIR__ . '/mod_media_image_simple.php';
          }
        ?>
      </div>
    </div>
  </div>
</section>
