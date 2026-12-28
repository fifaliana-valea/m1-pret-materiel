<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{


    public function liste(): void
    {
        $modele = new Equipement();

        $q = $this->request->get('q');
        $etat = $this->request->get('etat');

        $equipements = $modele->tous($q, $etat);

        $this->vue('equipements/liste', [
            'equipements' => $equipements,
            'q' => $q,
            'etat' => $etat
        ], 'Liste des équipements');
    }


    public function detail(int $id): void
    {
        $modele = new Equipement();

        $equipement = $modele->trouver($id);

        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable');
        }

        $pretModele = new Pret();

        $prets = $pretModele->tousPourEquipement($id);

        $this->vue('equipements/detail', [
            'equipement' => $equipement,
            'prets' => $prets
        ], 'Détail de l’équipement');
    }
}
