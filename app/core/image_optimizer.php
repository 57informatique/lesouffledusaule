<?php
/**
 * Optimisation auto des images :
 *  - Favicon à partir de logo.(png|jpg|jpeg)
 *  - Version mobile (répertoire /mobile) redimensionnée
 *  - Version WebP (.webp) pour chaque image
 *
 * Fournit un rapport détaillé pour affichage en admin.
 */

define('IMG_BASE_DIR', __DIR__ . '/../../assets/images');
define('MOBILE_SUBDIR', 'mobile');
define('MOBILE_MAX_WIDTH', 800); // largeur max pour les versions mobile
define('WEBP_QUALITY', 80);
define('FAVICON_SIZE', 256);

// stats globales
$io_stats = [
  'images_scanned'   => 0,
  'mobile_created'   => 0,
  'webp_created'     => 0,
  'favicon_updated'  => false,
];

$io_errors = [];

/**
 * Génère favicon.png à partir de logo.(png|jpg|jpeg) si présent.
 */
function io_generate_favicon_from_logo() {
  global $io_stats, $io_errors;

  $logoPaths = [
    IMG_BASE_DIR . '/logo.png',
    IMG_BASE_DIR . '/logo.jpg',
    IMG_BASE_DIR . '/logo.jpeg',
  ];
  $faviconPath = IMG_BASE_DIR . '/favicon.png';

  $logoSrc = null;
  foreach ($logoPaths as $path) {
    if (file_exists($path)) {
      $logoSrc = $path;
      break;
    }
  }
  if (!$logoSrc) {
    // pas de logo, on ne fait rien mais ce n'est pas une erreur bloquante
    return;
  }

  // si favicon existe et plus récent que le logo, on ne régénère pas
  if (file_exists($faviconPath) && filemtime($faviconPath) >= filemtime($logoSrc)) {
    return;
  }

  $ext = strtolower(pathinfo($logoSrc, PATHINFO_EXTENSION));
  if ($ext === 'png') {
    $img = @imagecreatefrompng($logoSrc);
  } elseif ($ext === 'jpg' || $ext === 'jpeg') {
    $img = @imagecreatefromjpeg($logoSrc);
  } else {
    $io_errors[] = 'Format de logo non supporté pour le favicon : ' . basename($logoSrc);
    return;
  }
  if (!$img) {
    $io_errors[] = 'Impossible de lire le logo pour générer le favicon : ' . basename($logoSrc);
    return;
  }

  $w = imagesx($img);
  $h = imagesy($img);
  $size = min($w, $h);
  $srcX = (int)(($w - $size) / 2);
  $srcY = (int)(($h - $size) / 2);

  $dst = imagecreatetruecolor(FAVICON_SIZE, FAVICON_SIZE);
  imagealphablending($dst, false);
  imagesavealpha($dst, true);
  $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
  imagefill($dst, 0, 0, $transparent);

  imagecopyresampled($dst, $img, 0, 0, $srcX, $srcY, FAVICON_SIZE, FAVICON_SIZE, $size, $size);

  if (!imagepng($dst, $faviconPath, 8)) {
    $io_errors[] = 'Erreur lors de l’écriture du favicon.png';
  } else {
    $io_stats['favicon_updated'] = true;
  }

  imagedestroy($img);
  imagedestroy($dst);
}

/**
 * Parcourt toutes les images et applique optimisations.
 */
function io_process_all_images() {
  global $io_stats, $io_errors;

  if (!is_dir(IMG_BASE_DIR)) {
    $io_errors[] = 'Le dossier images n’existe pas : ' . IMG_BASE_DIR;
    return;
  }

  io_generate_favicon_from_logo();

  $iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(IMG_BASE_DIR, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
  );

  foreach ($iterator as $file) {
    if (!$file->isFile()) { continue; }

    $path = $file->getPathname();
    $relPath = substr($path, strlen(IMG_BASE_DIR) + 1); // ex: hero/hero.jpg

    // on ignore le dossier mobile et les WebP
    if (strpos($relPath, MOBILE_SUBDIR . '/') === 0) { continue; }

    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png'], true)) { continue; }

    $io_stats['images_scanned']++;

    // 1) Version mobile
    if (io_generate_mobile_version($relPath)) {
      $io_stats['mobile_created']++;
    }

    // 2) WebP version pour l’original
    if (io_generate_webp_for($relPath)) {
      $io_stats['webp_created']++;
    }

    // 3) WebP pour la version mobile si elle existe
    $mobileRel  = MOBILE_SUBDIR . '/' . $relPath;
    $mobileFull = IMG_BASE_DIR . '/' . $mobileRel;
    if (file_exists($mobileFull)) {
      if (io_generate_webp_for($mobileRel)) {
        $io_stats['webp_created']++;
      }
    }
  }
}

/**
 * Crée / met à jour la version mobile d’une image.
 * Retourne true si une version mobile a été créée ou mise à jour.
 */
function io_generate_mobile_version($relPath) {
  global $io_errors;

  $sourcePath = IMG_BASE_DIR . '/' . $relPath;
  $ext = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));

  $destPath = IMG_BASE_DIR . '/' . MOBILE_SUBDIR . '/' . $relPath;
  $destDir = dirname($destPath);
  if (!is_dir($destDir)) {
    if (!mkdir($destDir, 0775, true) && !is_dir($destDir)) {
      $io_errors[] = 'Impossible de créer le répertoire mobile : ' . $destDir;
      return false;
    }
  }

  // Si déjà générée et plus récente, on ne refait pas
  if (file_exists($destPath) && filemtime($destPath) >= filemtime($sourcePath)) {
    return false;
  }

  if ($ext === 'png') {
    $src = @imagecreatefrompng($sourcePath);
  } else {
    $src = @imagecreatefromjpeg($sourcePath);
  }
  if (!$src) {
    $io_errors[] = 'Impossible de lire l’image source pour mobile : ' . $relPath;
    return false;
  }

  $w = imagesx($src);
  $h = imagesy($src);

  // Si déjà plus petit que MOBILE_MAX_WIDTH, on copie simplement
  if ($w <= MOBILE_MAX_WIDTH) {
    if (!@copy($sourcePath, $destPath)) {
      $io_errors[] = 'Erreur lors de la copie vers mobile : ' . $relPath;
    }
    imagedestroy($src);
    return true;
  }

  $newW = MOBILE_MAX_WIDTH;
  $newH = (int)round($h * ($newW / $w));

  $dst = imagecreatetruecolor($newW, $newH);
  imagealphablending($dst, false);
  imagesavealpha($dst, true);
  $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
  imagefill($dst, 0, 0, $transparent);

  imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);

  $ok = false;
  if ($ext === 'png') {
    $ok = imagepng($dst, $destPath, 8);
  } else {
    $ok = imagejpeg($dst, $destPath, 85);
  }

  if (!$ok) {
    $io_errors[] = 'Erreur lors de l’écriture de la version mobile : ' . $relPath;
  }

  imagedestroy($src);
  imagedestroy($dst);

  return $ok;
}

/**
 * Génère / met à jour une version WebP.
 * Retourne true si un WebP a été créé ou mis à jour.
 */
function io_generate_webp_for($relPath) {
  global $io_errors;

  if (!function_exists('imagewebp')) {
    $io_errors[] = 'GD / WebP non disponible sur le serveur.';
    return false;
  }

  $sourcePath = IMG_BASE_DIR . '/' . $relPath;
  $ext = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));
  $webpPath = $sourcePath . '.webp';

  if (file_exists($webpPath) && filemtime($webpPath) >= filemtime($sourcePath)) {
    return false;
  }

  if ($ext === 'png') {
    $src = @imagecreatefrompng($sourcePath);
  } else {
    $src = @imagecreatefromjpeg($sourcePath);
  }
  if (!$src) {
    $io_errors[] = 'Impossible de lire l’image source pour WebP : ' . $relPath;
    return false;
  }

  imagepalettetotruecolor($src);
  imagealphablending($src, true);
  imagesavealpha($src, true);

  $ok = imagewebp($src, $webpPath, WEBP_QUALITY);
  if (!$ok) {
    $io_errors[] = 'Erreur lors de l’écriture du WebP : ' . $relPath;
  }

  imagedestroy($src);
  return $ok;
}

/**
 * Lance l’optimisation et retourne un rapport pour l’admin.
 */
function io_run_image_optimization_with_report() {
  global $io_stats, $io_errors;

  $io_stats = [
    'images_scanned'   => 0,
    'mobile_created'   => 0,
    'webp_created'     => 0,
    'favicon_updated'  => false,
  ];
  $io_errors = [];

  io_process_all_images();

  return [
    'stats'  => $io_stats,
    'errors' => $io_errors,
  ];
}
