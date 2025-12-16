<?php
// TODO: sécuriser avec une authentification (session / htaccess)
$sectionsFile = __DIR__ . '/../sections.json';
$sectionsData = [];
if (is_file($sectionsFile)) {
    $sectionsData = json_decode(file_get_contents($sectionsFile), true) ?: [];
}

$pages = [
  'index'   => 'Accueil (index.php)',
  'custom1' => 'Custom 1 (services)',
  'custom2' => 'Custom 2',
  'galerie' => 'Galerie',
];

// Liste des modules disponibles = fichiers mod_section_*.php
$modulesDir = __DIR__ . '/../../master/modules';
$allModules = [];
if (is_dir($modulesDir)) {
    foreach (scandir($modulesDir) as $file) {
        if (strpos($file, 'mod_section_') === 0 && substr($file, -4) === '.php') {
            $name = substr($file, 0, -4);
            $allModules[$name] = $name;
        }
    }
    ksort($allModules);
}

$pageKey = $_GET['page'] ?? 'index';
if (!isset($pages[$pageKey])) {
    $pageKey = 'index';
}

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pageKey = $_POST['page'] ?? $pageKey;
    if (isset($pages[$pageKey])) {
        $chosen = $_POST['modules'] ?? [];
        $clean  = [];
        foreach ($chosen as $m) {
            $m = preg_replace('/[^a-zA-Z0-9_]/', '', $m);
            if (isset($allModules[$m])) {
                $clean[] = $m;
            }
        }
        $sectionsData[$pageKey] = array_values(array_unique($clean));
        if (file_put_contents($sectionsFile, json_encode($sectionsData, JSON_PRETTY_PRINT))) {
            $message = "Sections mises à jour pour " . $pages[$pageKey];
        } else {
            $message = "Erreur d'écriture du fichier sections.json";
        }
    }
}

$currentModules = $sectionsData[$pageKey] ?? [];
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Sections par page</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:#020617;color:#e5e7eb}
.wrap{max-width:900px;margin:40px auto;padding:0 16px}
.card{background:#020617;border-radius:16px;border:1px solid #1f2937;padding:20px;box-shadow:0 20px 50px rgba(15,23,42,.8)}
h1{margin-top:0;font-size:1.4rem;margin-bottom:10px}
select,button{padding:8px 10px;border-radius:10px;border:1px solid #4b5563;background:#020617;color:#e5e7eb}
button{border-radius:999px;background:#0ea5e9;color:#020617;font-weight:600;cursor:pointer;border:none}
.page-select{margin-bottom:14px}
.modules-list{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:6px;margin-top:12px;max-height:340px;overflow:auto;padding:6px;border-radius:10px;border:1px solid #1f2937;background:#020617}
.modules-list label{font-size:.85rem;display:flex;align-items:center;gap:6px;padding:4px 6px;border-radius:8px;cursor:pointer}
.modules-list input{accent-color:#0ea5e9}
.msg{margin-top:10px;font-size:.85rem;color:#a5b4fc}
small{color:#9ca3af}
</style>
</head>
<body>
<div class="wrap">
  <div class="card">
    <h1>Choix des sections par page</h1>
    <p><small>Ceci alimente <code>app/sections.json</code>. Les pages appellent <code>render_sections('index')</code> etc.</small></p>
    <?php if ($message): ?>
      <p class="msg"><?php echo $message; ?></p>
    <?php endif; ?>
    <form method="post">
      <div class="page-select">
        <label for="page">Page :</label>
        <select name="page" id="page" onchange="this.form.submit()">
          <?php foreach ($pages as $key => $label): ?>
            <option value="<?php echo htmlspecialchars($key); ?>" <?php echo $key === $pageKey ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($label); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="modules-list">
        <?php foreach ($allModules as $name): ?>
          <label>
            <input type="checkbox" name="modules[]" value="<?php echo htmlspecialchars($name); ?>"
              <?php echo in_array($name, $currentModules, true) ? 'checked' : ''; ?>>
            <span><?php echo htmlspecialchars($name); ?></span>
          </label>
        <?php endforeach; ?>
      </div>

      <p style="margin-top:12px;font-size:.8rem;color:#9ca3af;">
        L'ordre affiché sur le site suit l'ordre d'enregistrement des modules (cochés de haut en bas).
      </p>

      <button type="submit">Enregistrer pour cette page</button>
    </form>
  </div>
</div>
</body>
</html>
