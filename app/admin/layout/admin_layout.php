<?php
$mode = $_COOKIE['admin_theme'] ?? 'light';
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Admin – Master Framework</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:#0f172a;color:#e5e7eb}
body.light{background:#f3f4f6;color:#0f172a}
.admin-shell{display:flex;min-height:100vh}
.admin-sidebar{width:220px;padding:16px;border-right:1px solid #1f2937;background:#020617}
body.light .admin-sidebar{background:#fff;border-right:1px solid #e5e7eb}
.admin-main{flex:1;padding:16px 24px}
.admin-logo{font-weight:700;margin-bottom:16px;font-size:1.1rem}
.admin-nav{list-style:none;margin:0;padding:0}
.admin-nav li{margin-bottom:8px}
.admin-nav a{text-decoration:none;color:#9ca3af;font-size:.9rem}
body.light .admin-nav a{color:#4b5563}
.admin-nav a.active{color:#3b82f6;font-weight:600}
.admin-topbar{display:flex;justify-content:flex-end;align-items:center;margin-bottom:16px}
.theme-toggle{border:1px solid #4b5563;border-radius:999px;padding:4px 10px;font-size:.8rem;background:transparent;color:inherit;cursor:pointer}
body.light .theme-toggle{border-color:#9ca3af}
.admin-filters{display:flex;gap:8px;align-items:center;margin-bottom:12px}
.admin-filters select,.admin-filters input{padding:6px 8px;border-radius:8px;border:1px solid #4b5563;background:transparent;color:inherit;font-size:.9rem}
body.light .admin-filters select,body.light .admin-filters input{border-color:#d1d5db}
.admin-filters button{padding:6px 12px;border-radius:8px;border:1px solid #3b82f6;background:#3b82f6;color:#fff;font-size:.85rem;cursor:pointer}
.modules-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px}
.module-card{border:1px solid #1f2937;border-radius:12px;padding:12px;background:#020617}
body.light .module-card{background:#fff;border-color:#e5e7eb}
.module-card-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:4px}
.module-type{font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:#9ca3af}
body.light .module-type{color:#64748b}
.module-badge{font-size:.75rem;background:#0f766e;color:#a7f3d0;border-radius:999px;padding:2px 8px}
body.light .module-badge{background:#e0f2fe;color:#0369a1}
.module-tech-name{font-family:monospace;font-size:.75rem;color:#6b7280;margin:0 0 4px}
body.light .module-tech-name{color:#94a3b8}
.module-desc{font-size:.875rem;margin:0 0 8px;color:#d1d5db}
body.light .module-desc{color:#4b5563}
.module-meta{font-size:.75rem;color:#6b7280;margin:0 0 8px}
.module-meta dt{font-weight:600;display:inline}
.module-meta dd{display:inline;margin:0 0 0 4px}
.module-card-footer{display:flex;gap:8px;align-items:center;justify-content:space-between;margin-top:8px}
.btn-small{font-size:.8rem;padding:4px 8px;border-radius:8px;border:1px solid #3b82f6;background:transparent;color:#3b82f6;text-decoration:none;cursor:pointer}
.flag-default{font-size:.75rem;color:#9ca3af;display:flex;align-items:center;gap:4px}
body.light .flag-default{color:#6b7280}
.flag-default input{accent-color:#3b82f6}
h1{margin:0 0 8px;font-size:1.4rem}
</style>
</head>
<body class="<?php echo $mode === 'dark' ? 'dark' : 'light'; ?>">
<div class="admin-shell">
  <aside class="admin-sidebar">
    <div class="admin-logo">MASTER Web Framework</div>
    <ul class="admin-nav">
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="modules_library.php">Bibliothèque de modules</a></li>
      <li><a href="ecommerce.php">E-commerce</a></li>
      <li><a href="doc.php">Documentation</a></li>
    </ul>
  </aside>
  <main class="admin-main">
    <div class="admin-topbar">
      <button class="theme-toggle" id="themeToggle">Mode clair / sombre</button>
    </div>
    <?php echo $content ?? ''; ?>
  </main>
</div>
<script>
document.getElementById('themeToggle').addEventListener('click',()=>{
  const b=document.body;
  const isLight=b.classList.contains('light');
  b.classList.toggle('light',!isLight);
  b.classList.toggle('dark',isLight);
  document.cookie='admin_theme='+(isLight?'light':'dark')+';path=/;max-age='+(60*60*24*365);
});
</script>
</body>
</html>
