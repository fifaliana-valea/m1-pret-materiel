<?php

require __DIR__ . '/config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use App\Models\Equipement;

$equipement = new Equipement();

$resultat = $equipement->tous();

print_r($resultat);