<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $modele = new Equipement();

        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $etat = trim((string) (Flight::request()->query->etat ?? ''));

        $equipements = $modele->tous($recherche, $etat);

        afficher('equipements/liste', [
            'equipements' => $equipements,
            'q' => $recherche,
            'etat' => $etat
        ], 'Liste des équipements');
    }

    public function detail(int $id): void
    {
        $modele = new Equipement();

        $equipement = $modele->trouver($id);

        if (!$equipement) {
            Flight::halt(404, 'Équipement introuvable');
            return;
        }

        $pretModele = new Pret();

        $prets = $pretModele->tousPourEquipement($id);

        afficher('equipements/detail', [
            'equipement' => $equipement,
            'prets' => $prets
        ], 'Détail de l’équipement');

    }



    public function apiListe(): void
    {
        $modele = new Equipement();

        $equipements = $modele->tous();

        Flight::json($equipements);
    }


    public function apiDetail(string $id): void
    {
        $id = (int) $id;

        $modele = new Equipement();

        $equipement = $modele->trouver($id);

        if (!$equipement) {
            Flight::json([
                'erreur' => 'Équipement introuvable.'
            ], 404);

            return;
        }

        Flight::json($equipement);
    }
}