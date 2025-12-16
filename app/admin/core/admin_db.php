<?php
$config = require __DIR__ . '/../../config.php';
$dbHost = $config['db']['host'] ?? 'localhost';
$dbName = $config['db']['name'] ?? 'master_framework';
$dbUser = $config['db']['user'] ?? 'root';
$dbPass = $config['db']['pass'] ?? '';
$dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Erreur connexion DB admin: ' . htmlspecialchars($e->getMessage()));
}
