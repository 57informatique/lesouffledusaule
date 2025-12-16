<?php
require __DIR__ . '/../core/admin_auth.php';
require __DIR__ . '/../core/admin_db.php';
ob_start();
?>
<h1>Dashboard Master</h1>
<p>Ici tu pourras afficher les projets, statistiques, etc.</p>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/admin_layout.php';
