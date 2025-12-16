<?php
require __DIR__ . '/../core/admin_auth.php';
require __DIR__ . '/../core/admin_db.php';

$type   = isset($_GET['type']) && $_GET['type'] !== '' ? $_GET['type'] : null;
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "SELECT * FROM base_modules WHERE 1";
$params = [];

if ($type) {
  $sql .= " AND type = :type";
  $params[':type'] = $type;
}
if ($search !== '') {
  $sql .= " AND (label LIKE :q OR technical_name LIKE :q OR description LIKE :q)";
  $params[':q'] = '%' . $search . '%';
}

$sql .= " ORDER BY type, label";

$stmt    = $pdo->prepare($sql);
$stmt->execute($params);
$modules = $stmt->fetchAll();

$typeLabels = [
  'header'    => 'Headers',
  'hero'      => 'Hero / Accueil',
  'section'   => 'Sections de contenu',
  'block'     => 'Blocs / Widgets',
  'ecommerce' => 'E-commerce',
];

ob_start();
?>
<h1>Bibliothèque des modules</h1>

<form method="get" class="admin-filters">
  <select name="type">
    <option value="">Tous les types</option>
    <?php foreach ($typeLabels as $key => $label): ?>
      <option value="<?php echo htmlspecialchars($key); ?>" <?php echo $type === $key ? 'selected' : ''; ?>>
        <?php echo htmlspecialchars($label); ?>
      </option>
    <?php endforeach; ?>
  </select>
  <input type="text" name="q" placeholder="Rechercher un module…" value="<?php echo htmlspecialchars($search); ?>">
  <button type="submit">Filtrer</button>
</form>

<div class="modules-grid">
  <?php if (!$modules): ?>
    <p>Aucun module trouvé avec ces critères.</p>
  <?php else: ?>
    <?php foreach ($modules as $m): ?>
      <article class="module-card">
        <header class="module-card-head">
          <span class="module-type">
            <?php echo htmlspecialchars($typeLabels[$m['type']] ?? $m['type']); ?>
          </span>
          <?php if ($m['is_default']): ?>
            <span class="module-badge">Par défaut</span>
          <?php endif; ?>
        </header>

        <h2><?php echo htmlspecialchars($m['label']); ?></h2>
        <p class="module-tech-name"><?php echo htmlspecialchars($m['technical_name']); ?></p>

        <p class="module-desc">
          <?php echo $m['description'] ? nl2br(htmlspecialchars($m['description'])) : 'Pas encore de description.'; ?>
        </p>

        <dl class="module-meta">
          <dt>Fichier</dt>
          <dd><code><?php echo htmlspecialchars($m['file_path']); ?></code></dd>
          <?php if (!empty($m['edit_file_path'])): ?>
            <dt>Fichier admin</dt>
            <dd><code><?php echo htmlspecialchars($m['edit_file_path']); ?></code></dd>
          <?php endif; ?>
        </dl>

        <footer class="module-card-footer">
          <a class="btn-small" href="module_edit.php?id=<?php echo (int)$m['id']; ?>">Modifier</a>
          <a class="btn-small" href="module_export.php?id=<?php echo (int)$m['id']; ?>">Exporter</a>
          <label class="flag-default">
            <input type="checkbox" data-module="<?php echo (int)$m['id']; ?>" <?php echo $m['is_default'] ? 'checked' : ''; ?>>
            Utiliser par défaut
          </label>
        </footer>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.flag-default input[type="checkbox"]').forEach(cb=>{
  cb.addEventListener('change',()=>{
    fetch('module_toggle_default.php',{
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:'id='+encodeURIComponent(cb.dataset.module)+'&value='+(cb.checked?1:0)
    });
  });
});
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/admin_layout.php';
