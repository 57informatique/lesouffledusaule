<?php
// page admin : optimisation des images

$site  = require __DIR__ . '/../../config_site.php';
require __DIR__ . '/../../core/image_optimizer.php';

$report = null;
$hasRun = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run_optimize'])) {
  $hasRun = true;
  $report = io_run_image_optimization_with_report();
  $stats  = $report['stats'] ?? [];
  $errors = $report['errors'] ?? [];
}
?>
<div class="admin-page">
  <h1>Optimisation des images</h1>
  <p>
    Cette page permet de :
  </p>
  <ul>
    <li>générer / mettre à jour <strong>favicon.png</strong> à partir de <strong>logo.png / logo.jpg</strong></li>
    <li>créer des versions <strong>mobile</strong> redimensionnées des images (max <?php echo MOBILE_MAX_WIDTH; ?> px de large)</li>
    <li>créer des versions <strong>WebP</strong> pour alléger le site et améliorer les performances</li>
  </ul>

  <form method="post" onsubmit="return confirm('Lancer l’optimisation des images maintenant ?');">
    <button type="submit" name="run_optimize" value="1" class="btn-primary">
      Lancer l’optimisation des images
    </button>
  </form>

  <?php if ($hasRun && $report): ?>
    <?php
      $stats  = $report['stats'] ?? [];
      $errors = $report['errors'] ?? [];
    ?>
    <hr>
    <h2>Résultat de la dernière optimisation</h2>

    <table class="admin-table">
      <tbody>
        <tr>
          <th>Images parcourues</th>
          <td><?php echo (int)($stats['images_scanned'] ?? 0); ?></td>
        </tr>
        <tr>
          <th>Versions mobile créées / mises à jour</th>
          <td><?php echo (int)($stats['mobile_created'] ?? 0); ?></td>
        </tr>
        <tr>
          <th>Versions WebP créées / mises à jour</th>
          <td><?php echo (int)($stats['webp_created'] ?? 0); ?></td>
        </tr>
        <tr>
          <th>Favicon mis à jour</th>
          <td><?php echo !empty($stats['favicon_updated']) ? 'Oui' : 'Non'; ?></td>
        </tr>
      </tbody>
    </table>

    <?php if (!empty($errors)): ?>
      <h3>Messages / erreurs</h3>
      <ul class="admin-errors">
        <?php foreach ($errors as $msg): ?>
          <li><?php echo htmlspecialchars($msg); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p>Aucune erreur signalée 🎉</p>
    <?php endif; ?>
  <?php endif; ?>
</div>
