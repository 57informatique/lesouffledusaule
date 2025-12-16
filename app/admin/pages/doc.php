<?php
require __DIR__ . '/../core/admin_auth.php';
ob_start();
?>
<h1>Documentation rapide des classes CSS</h1>
<p>Utilise ces classes pour configurer l'affichage des sections sans toucher au CSS.</p>

<h2>Largeur des contenus</h2>
<ul>
  <li><code>.wrap-800</code> : contenu étroit (lectures, textes longs).</li>
  <li><code>.wrap-1200</code> : largeur standard (par défaut).</li>
  <li><code>.wrap-1600</code> : très large (galeries, grilles).</li>
  <li><code>.section--full</code> : section en pleine largeur, sans marges latérales.</li>
  <li><code>.section--boxed-1200</code> : section centrée max 1200px.</li>
  <li><code>.section--boxed-1600</code> : section centrée max 1600px.</li>
</ul>

<h2>Alignement du texte</h2>
<ul>
  <li><code>.text-left</code> : texte aligné à gauche.</li>
  <li><code>.text-center</code> : texte centré.</li>
  <li><code>.text-right</code> : texte aligné à droite.</li>
</ul>

<h2>Thèmes de section</h2>
<ul>
  <li><code>.section--dark</code> : fond foncé, texte clair.</li>
  <li><code>.section--light</code> : fond clair, texte foncé.</li>
  <li><code>.section--bg-overlay</code> + <code>.section--ov-30</code> à <code>.section--ov-90</code> : superposer un voile de couleur.</li>
</ul>

<h2>Images de fond / média</h2>
<ul>
  <li><code>.section-bg</code> avec une image à l'intérieur pour créer un fond d'écran de section.</li>
  <li><code>.section-bg--parallax</code> : effet parallax léger lors du scroll.</li>
  <li><code>.media-top</code>, <code>.media-middle</code>, <code>.media-bottom</code> : aligne l'image dans sa colonne.</li>
  <li><code>.media-offset-up</code>, <code>.media-offset-down</code>, <code>.media-overlap</code> : image qui dépasse légèrement du bloc.</li>
</ul>

<h2>Héros et bannières</h2>
<ul>
  <li><code>.hero</code> + <code>.hero-bg</code> + image : hero plein écran.</li>
  <li><code>.hero-content.text-left</code> / <code>.text-center</code> / <code>.text-right</code> : alignement du texte dans le hero.</li>
  <li><code>.page-banner</code> : en-tête simple pour les pages internes.</li>
</ul>

<p>Tu peux copier ces classes et les appliquer directement sur les sections ou les colonnes dans les modules.</p>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/admin_layout.php';
