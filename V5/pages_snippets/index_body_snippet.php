<?php
// Dans index.php, à la place des includes de sections :

// Ancien :
// include __DIR__ . '/master/modules/mod_section_3_col_services.php';
// include __DIR__ . '/master/modules/mod_section_chiffres_cles.php';
// ...

// Nouveau (si tu utilises app/sections.json + admin/sections.php) :
render_sections('index');
?>
