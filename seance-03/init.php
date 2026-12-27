
<?php

require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/db.php';

$dossier = dirname(DB_FILE);

if (!is_dir($dossier)) {
    mkdir($dossier, 0777, true);
}

if (!is_writable($dossier)) {
    exit("Erreur : le dossier de la base de données n'est pas accessible en écriture.\n");
}

$pdo = connecter();

$schema = file_get_contents(__DIR__ . '/schema.sql');

if ($schema === false) {
    exit("Erreur : impossible de lire schema.sql.\n");
}

$pdo->exec($schema);

$nb = $pdo->query(
    'SELECT COUNT(*) FROM equipements'
)->fetchColumn();

echo "Base créée : $nb équipements\n";
