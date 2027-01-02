<?php

namespace App\Controllers;

use App\Models\Pret;
use App\Models\Equipement;
use Flight;

class PretController
{

    public function formulaire(): void
    {
        $modele = new Equipement();

        $equipements = $modele->disponibles();

        $equipementId = Flight::request()->query->equipement ?? '';

        afficher('prets/formulaire', [
            'erreurs' => [],
            'emprunteur' => '',
            'email' => '',
            'equipement_id' => $equipementId,
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
            'equipements' => $equipements
        ], 'Nouveau prêt');
    }


    public function enregistrer(): void
    {
        $request = Flight::request();

        $valeurs = [
            'emprunteur' => trim((string) ($request->data->emprunteur ?? '')),
            'email' => trim((string) ($request->data->email ?? '')),
            'equipement' => $request->data->equipement ?? '',
            'date_sortie' => $request->data->date_sortie ?? '',
            'date_retour' => $request->data->date_retour ?? '',
            'remarques' => trim((string) ($request->data->remarques ?? ''))
        ];

        $modele = new Pret();

        $erreurs = $modele->valider($valeurs);

        if (!empty($erreurs)) {
            $equipementModele = new Equipement();

            afficher('prets/formulaire', [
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

        Flight::redirect('/equipements');
    }


    public function retour(string $id): void
    {
        $id = (int) $id;

        $modele = new Pret();

        $modele->rendre($id);

        definir_message('Le retour de l’équipement a été enregistré avec succès.');

        Flight::redirect('/equipements');
    }


    public function retards(): void
    {
        $modele = new Pret();

        $prets = $modele->enRetard();

        afficher('prets/retards', [
            'prets' => $prets
        ], 'Prêts en retard');
    }
}
