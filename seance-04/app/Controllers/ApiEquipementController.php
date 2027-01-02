<?php

namespace App\Controllers;

use App\Models\Equipement;
use Flight;

class ApiEquipementController
{

    public function liste(): void
    {
        $modele = new Equipement();

        $equipements = $modele->tous();

        Flight::json($equipements);
    }

    /**
     * Retourne un équipement par son identifiant.
     */
    public function detail(string $id): void
    {
        // Convertir le paramètre reçu en entier.
        $id = (int) $id;

        $modele = new Equipement();

        $equipement = $modele->trouver($id);

        // Vérifier si l'équipement existe.
        if (!$equipement) {
            Flight::json([
                'erreur' => 'Équipement introuvable.',
                'code' => 404
            ], 404);

            return;
        }

        // Retourner l'équipement au format JSON.
        Flight::json($equipement);
    }
}
