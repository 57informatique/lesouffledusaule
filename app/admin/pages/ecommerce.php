<?php
require __DIR__ . '/../core/admin_auth.php';
ob_start();
?>
<h1>E-commerce</h1>
<p>Zone de gestion des produits, catégories, commandes et clients.</p>
<p>Pour l'instant, cette page est un point d'entrée. Tu pourras ajouter :</p>
<ul>
  <li>Une page <code>produits.php</code> pour gérer le catalogue.</li>
  <li>Une page <code>categories.php</code> pour organiser les produits.</li>
  <li>Une page <code>commandes.php</code> pour suivre les ventes.</li>
  <li>Une page <code>clients.php</code> pour la base clients.</li>
</ul>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/admin_layout.php';
