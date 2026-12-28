<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pret;
use App\Models\Equipement;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $modele = new Equipement();

        $equipements = $modele->disponibles();

        $this->vue('prets/formulaire', [
            'erreurs' => [],
            'emprunteur' => '',
            'email' => '',
            'equipement_id' => $this->request->get('equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
            'equipements' => $equipements
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->request->post('emprunteur'),
            'email' => $this->request->post('email'),
            'equipement' => $this->request->post('equipement'),
            'date_sortie' => $this->request->post('date_sortie'),
            'date_retour' => $this->request->post('date_retour'),
            'remarques' => $this->request->post('remarques')
        ];

        $modele = new Pret();

        $erreurs = $modele->valider($valeurs);

        if (!empty($erreurs)) {
            $equipementModele = new Equipement();

            $this->vue('prets/formulaire', [
                'erreurs' => $erreurs,
                'emprunteur' => $valeurs['emprunteur'],
                'email' => $valeurs['email'],
                'equipement_id' => $valeurs['equipement'],
                'date_sortie' => $valeurs['date_sortie'],
                'date_retour' => $valeurs['date_retour'],
                'remarques' => $valeurs['remarques'],
                'equipements' => $equipementModele->disponibles()
            ], 'Nouveau prêt');

            return;
        }

        $modele->enregistrer($valeurs);

        definir_message('Le prêt a été enregistré avec succès.');

        $this->rediriger('equipements');

    }

    public function retour($id): void
    {
        $modele = new Pret();

        $modele->rendre((int) $id);

        definir_message('Le retour de l’équipement a été enregistré avec succès.');


        $this->rediriger('equipements');
    }

    public function retards(): void
    {
        $modele = new Pret();

        $prets = $modele->enRetard();

        $this->vue('prets/retards', [
            'prets' => $prets
        ], 'Prêts en retard');
    }
}