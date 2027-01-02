<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }


    public function tous(string $q = '', string $etat = ''): array
    {
        $sql = 'SELECT * FROM equipements WHERE 1=1';
        $params = [];

        if ($q !== '') {
            $sql .= ' AND designation LIKE :q';
            $params[':q'] = '%' . $q . '%';
        }

        if ($etat !== '') {
            $sql .= ' AND etat = :etat';
            $params[':etat'] = $etat;
        }

        $sql .= ' ORDER BY reference';

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }


    public function disponibles(): array
    {
        $stmt = Database::connexion()->prepare(
            "SELECT * FROM equipements WHERE etat = 'Disponible'
             ORDER BY reference"
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare(
            "SELECT COUNT(*) FROM equipements
             WHERE id = :id AND etat = 'Disponible'"
        );

        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function decompte(): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT etat, COUNT(*) AS nombre
             FROM equipements
             GROUP BY etat'
        );

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_KEY_PAIR);
    }
}
