
<?php

require_once __DIR__ . '/config.php';

function connecter(): PDO
{
    static $pdo = null;

    if ($pdo === null) {

        $dossier = dirname(DB_FILE);

        if (!is_dir($dossier)) {
            throw new RuntimeException(
                "Le dossier de la base de données est introuvable."
            );
        }

        $pdo = new PDO('sqlite:' . DB_FILE);

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $pdo->setAttribute(
            PDO::ATTR_DEFAULT_FETCH_MODE,
            PDO::FETCH_ASSOC
        );

        $pdo->exec('PRAGMA foreign_keys = ON');
    }

    return $pdo;
}
