<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/autoload.php';

$db = App\Core\Database::connexion();

$stmt = $db->prepare(
    'SELECT id, emprunteur, date_retour_prevue, date_retour_effective
     FROM prets
     WHERE emprunteur = :nom'
);

$stmt->execute([':nom' => 'Tiana']);

print_r($stmt->fetchAll());