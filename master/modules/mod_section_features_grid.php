<?php
/**
 * SECTION FEATURES GRID
 *
 * Variables optionnelles à définir AVANT l'include :
 *
 *  - $features_columns : 2, 3 ou 4 (par défaut 3)
 *  - $features_items   : tableau d'items
 *      [
 *        [
 *          'title'     => 'Titre bloc',
 *          'text'      => 'Texte descriptif',
 *          'type'      => 'none' | 'icon' | 'image',
 *          'icon'      => '🌿',
 *          'image_src' => 'assets/images/hero/hero.jpg',
 *          'image_alt' => 'Texte alt image'
 *        ],
 *        ...
 *      ]
 *
 *  - $features_section_classes : classes de la section
 *      ex : 'section section-features-grid section--dark section--boxed-1200'
 */
//$features_columns = 2;
// Colonnes par défaut
if (!isset($features_columns) || !in_array((int)$features_columns, [2,3,4], true)) {
  $features_columns = 3;
}

// Items par défaut si non fournis
if (empty($features_items) || !is_array($features_items)) {
  $features_items = [
    [
      'title' => 'Terrasses & jardins',
      'text'  => 'Création de terrasses bois, dallages, plantations et ambiances végétales pour profiter de l\'extérieur toute l\'année.',
      'type'  => 'icon',
      'icon'  => '🌿',
    ],
    [
      'title' => 'Spas & bien-être',
      'text'  => 'Installation de spas, saunas et espaces détente pour créer votre refuge de calme à domicile.',
      'type'  => 'icon',
      'icon'  => '💧',
    ],
    [
      'title' => 'Éclairage & ambiance',
      'text'  => 'Mise en lumière des allées, terrasses et zones de vie pour prolonger les soirées en toute sécurité.',
      'type'  => 'icon',
      'icon'  => '💡',
    ],
    [
      'title' => 'Suivi de projet',
      'text'  => 'Accompagnement de l\'étude à la réalisation avec un interlocuteur unique pour simplifier vos démarches.',
      'type'  => 'icon',
      'icon'  => '🤝',
    ],
  ];
}

// Classes de section
if (empty($features_section_classes)) {
  $features_section_classes = 'section section-features-grid section--dark section--boxed-1200';
}

// Classe de grille selon le nombre de colonnes
$grid_class = 'features-grid--cols-' . (int)$features_columns;
?>
<section class="<?php echo htmlspecialchars($features_section_classes); ?>" data-anim="fade-up">
  <div class="section-inner">
    <div class="section-header">
      <p class="section-kicker">Nos atouts</p>
      <h2>Une équipe pour structurer votre projet extérieur</h2>
      <hr>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed posuere lacus eget porta ultricies.</p>
    </div>

    <div class="features-grid <?php echo htmlspecialchars($grid_class); ?>">
      <?php foreach ($features_items as $item): ?>
        <?php
          $title     = $item['title']     ?? '';
          $text      = $item['text']      ?? '';
          $type      = $item['type']      ?? 'none';
          $icon      = $item['icon']      ?? '';
          $image_src = $item['image_src'] ?? '';
          $image_alt = $item['image_alt'] ?? $title;
        ?>
        <article class="feature-item">
          <?php if ($type === 'icon' && $icon): ?>
            <div class="feature-item-visual feature-item-icon">
              <span><?php echo htmlspecialchars($icon); ?></span>
            </div>
          <?php elseif ($type === 'image' && $image_src): ?>
            <div class="feature-item-visual feature-item-image">
              <img src="<?php echo htmlspecialchars($image_src); ?>"
                   alt="<?php echo htmlspecialchars($image_alt ?: $title); ?>"
                   loading="lazy">
            </div>
          <?php endif; ?>

          <h3><?php echo htmlspecialchars($title); ?></h3>
          <?php if ($text): ?>
            <p><?php echo htmlspecialchars($text); ?></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
