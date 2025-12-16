<?php
// TODO: sécuriser avec une authentification (session / htaccess)
$themeFile = __DIR__ . '/../config_theme.php';
$theme     = require $themeFile;

$currentPreset = $theme['font_preset'] ?? 'preset1';
$presets       = $theme['font_presets'] ?? [];

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPreset = $_POST['font_preset'] ?? '';
    if (isset($presets[$newPreset])) {
        $overrideFile = __DIR__ . '/../theme_fonts.json';
        $data = ['font_preset' => $newPreset];
        if (file_put_contents($overrideFile, json_encode($data, JSON_PRETTY_PRINT))) {
            $currentPreset = $newPreset;
            $message = "Police mise à jour : " . htmlspecialchars($presets[$newPreset]['label']);
        } else {
            $message = "Erreur lors de l'écriture du fichier de configuration.";
        }
    } else {
        $message = "Preset invalide.";
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Choix des polices</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:#020617;color:#e5e7eb}
.wrap{max-width:600px;margin:40px auto;padding:0 16px}
.card{background:#020617;border-radius:16px;border:1px solid #1f2937;padding:20px;box-shadow:0 20px 50px rgba(15,23,42,.8)}
h1{margin-top:0;font-size:1.4rem;margin-bottom:10px}
label{display:block;margin-bottom:6px;font-size:.9rem}
select{width:100%;padding:8px 10px;border-radius:10px;border:1px solid #4b5563;background:#020617;color:#e5e7eb}
button{margin-top:14px;padding:10px 18px;border-radius:999px;border:none;background:#0ea5e9;color:#020617;font-weight:600;cursor:pointer}
.msg{margin-top:10px;font-size:.85rem;color:#a5b4fc}
small{color:#9ca3af}
</style>
</head>
<body>
<div class="wrap">
  <div class="card">
    <h1>Choix des polices Google Fonts</h1>
    <p><small>Cette page écrit dans <code>app/theme_fonts.json</code>. Les presets sont déclarés dans <code>app/config_theme.php</code>.</small></p>
    <?php if ($message): ?>
      <p class="msg"><?php echo $message; ?></p>
    <?php endif; ?>
    <form method="post">
      <label for="font_preset">Police utilisée sur le site</label>
      <select name="font_preset" id="font_preset">
        <?php foreach ($presets as $key => $conf): ?>
          <option value="<?php echo htmlspecialchars($key); ?>" <?php echo $key === $currentPreset ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($key . ' – ' . $conf['label']); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Enregistrer</button>
    </form>
  </div>
</div>
</body>
</html>
