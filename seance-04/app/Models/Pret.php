<?php

namespace App\Models;

use App\Core\Database;

class Pret
{
    public function deEquipement(int $id): array|false
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    public function tousPourEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT *
            FROM prets
            WHERE equipement_id = :id
            ORDER BY date_sortie DESC'
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetchAll();
    }

    public function valider(array $valeurs): array
    {
        $erreurs = [];

        $emprunteur = trim($valeurs['emprunteur'] ?? '');
        $email = trim($valeurs['email'] ?? '');
        $equipement_id = $valeurs['equipement'] ?? '';
        $date_sortie = $valeurs['date_sortie'] ?? '';
        $date_retour = $valeurs['date_retour'] ?? '';

        if ($emprunteur === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail est invalide.";
        }

        if (
            filter_var($equipement_id, FILTER_VALIDATE_INT) === false ||
            (int) $equipement_id <= 0
        ) {
            $erreurs[] = "Veuillez choisir un équipement valide.";
        }

        if (
            filter_var($equipement_id, FILTER_VALIDATE_INT) !== false &&
            (int) $equipement_id > 0
        ) {
            $equipement = $this->deEquipement((int) $equipement_id);

            if (!$equipement) {
                $erreurs[] = "L'équipement sélectionné n'existe pas.";
            } elseif ($equipement['etat'] !== 'Disponible') {
                $erreurs[] = "Cet équipement n'est pas disponible.";
            }
        }

        if (
            !is_string($date_sortie) ||
            !self::dateValide($date_sortie)
        ) {
            $erreurs[] = "La date de sortie est obligatoire et doit être valide.";
        }

        if (
            !is_string($date_retour) ||
            !self::dateValide($date_retour)
        ) {
            $erreurs[] = "La date de retour prévue est obligatoire et doit être valide.";
        }

        if (
            is_string($date_sortie) &&
            is_string($date_retour) &&
            self::dateValide($date_sortie) &&
            self::dateValide($date_retour) &&
            $date_retour < $date_sortie
        ) {
            $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
        }

        if (
            is_string($date_sortie) &&
            is_string($date_retour) &&
            self::dateValide($date_sortie) &&
            self::dateValide($date_retour) &&
            $date_retour >= $date_sortie
        ) {
            $debut = new \DateTime($date_sortie);
            $fin = new \DateTime($date_retour);

            $duree = $debut->diff($fin)->days;

            if ($duree > 14) {
                $erreurs[] = "La durée du prêt ne peut pas dépasser 14 jours.";
            }
        }

        return $erreurs;
    }


    private static function dateValide(string $date): bool
    {
        $d = \DateTime::createFromFormat('!Y-m-d', $date);

        return $d !== false && $d->format('Y-m-d') === $date;
    }


    public function enregistrer(array $valeurs): bool
    {
        $db = Database::connexion();

        $db->beginTransaction();

        try {
            // 1. Changer l'état de l'équipement
            $stmt = $db->prepare(
                "UPDATE equipements
                SET etat = 'Prêté'
                WHERE id = :id
                AND etat = 'Disponible'"
            );

            $stmt->execute([
                ':id' => (int) $valeurs['equipement']
            ]);

            if ($stmt->rowCount() === 0) {
                throw new \RuntimeException(
                    "Cet équipement n'est plus disponible."
                );
            }

            // 2. Enregistrer le prêt
            $stmt = $db->prepare(
                "INSERT INTO prets (
                    equipement_id,
                    emprunteur,
                    email,
                    date_sortie,
                    date_retour_prevue,
                    remarques
                ) VALUES (
                    :equipement_id,
                    :emprunteur,
                    :email,
                    :date_sortie,
                    :date_retour_prevue,
                    :remarques
                )"
            );

            $stmt->execute([
                ':equipement_id' => (int) $valeurs['equipement'],
                ':emprunteur' => trim($valeurs['emprunteur']),
                ':email' => trim($valeurs['email']),
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour'],
                ':remarques' => $valeurs['remarques'] ?? null
            ]);

            $db->commit();

            return true;

        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }


    public function rendre(int $id): bool
    {
        $db = Database::connexion();

        $db->beginTransaction();

        try {
            // 1. Récupérer le prêt non encore rendu
            $stmt = $db->prepare(
                "SELECT equipement_id
                FROM prets
                WHERE id = :id
                AND date_retour_effective IS NULL"
            );

            $stmt->execute([
                ':id' => $id
            ]);

            $pret = $stmt->fetch();

            if (!$pret) {
                throw new \RuntimeException(
                    "Ce prêt n'existe pas ou a déjà été rendu."
                );
            }

            // 2. Enregistrer la date de retour effective
            $stmt = $db->prepare(
                "UPDATE prets
                SET date_retour_effective = :date_retour_effective
                WHERE id = :id
                AND date_retour_effective IS NULL"
            );

            $stmt->execute([
                ':date_retour_effective' => date('Y-m-d'),
                ':id' => $id
            ]);

            if ($stmt->rowCount() === 0) {
                throw new \RuntimeException(
                    "Ce prêt a déjà été rendu."
                );
            }

            // 3. Rendre l'équipement disponible
            $stmt = $db->prepare(
                "UPDATE equipements
                SET etat = 'Disponible'
                WHERE id = :id
                AND etat = 'Prêté'"
            );

            $stmt->execute([
                ':id' => $pret['equipement_id']
            ]);

            if ($stmt->rowCount() === 0) {
                throw new \RuntimeException(
                    "L'équipement n'est pas dans l'état Prêté."
                );
            }

            $db->commit();

            return true;

        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    public function enRetard(): array
    {
        $stmt = Database::connexion()->prepare(
            "SELECT prets.*, equipements.reference, equipements.designation
            FROM prets
            INNER JOIN equipements
                ON equipements.id = prets.equipement_id
            WHERE prets.date_retour_effective IS NULL
            AND prets.date_retour_prevue < :aujourd_hui
            ORDER BY prets.date_retour_prevue ASC"
        );

        $stmt->execute([
            ':aujourd_hui' => date('Y-m-d')
        ]);

        return $stmt->fetchAll();
    }
}