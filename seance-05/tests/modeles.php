<?php

declare(strict_types=1);

$baseTemporaire = tempnam(sys_get_temp_dir(), 'test_prets_');

define('RACINE', dirname(__DIR__));
define('DB_FILE', $baseTemporaire);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

// Compteurs des tests
$total = 0;
$echecs = 0;

// 2. Fonction de vérification
function verifier(bool $condition, string $message): void
{
    global $total, $echecs;

    $total++;

    if ($condition) {
        echo "[OK] " . $message . PHP_EOL;
    } else {
        echo "[ÉCHEC] " . $message . PHP_EOL;
        $echecs++;
    }
}

try {
    // 3. Initialisation de la base temporaire
    $db = Database::connexion();

    $sql = file_get_contents(RACINE . '/schema.sql');

    $db->exec($sql);

    $equipement = new Equipement();
    $pret = new Pret();

    echo PHP_EOL;
    echo "=== TESTS DU MODÈLE EQUIPEMENT ===" . PHP_EOL;

    // Test 1 : tous les équipements sans recherche
    $resultats = $equipement->tous();

    verifier(
        count($resultats) === 4,
        "tous() retourne les 4 équipements"
    );

    // Test 2 : recherche d'un équipement
    $resultats = $equipement->tous('Raspberry');

    verifier(
        count($resultats) === 1 &&
        $resultats[0]['reference'] === 'RP-003',
        "tous() avec recherche retourne le Raspberry Pi"
    );

    // Test 3 : équipement existant
    $resultat = $equipement->trouver(1);

    verifier(
        $resultat !== false &&
        $resultat['reference'] === 'VP-001',
        "trouver() retourne un équipement existant"
    );

    // Test 4 : équipement inexistant
    $resultat = $equipement->trouver(999);

    verifier(
        $resultat === false,
        "trouver() retourne false pour un identifiant inexistant"
    );

    // Test 5 : équipements disponibles
    $resultats = $equipement->disponibles();

    verifier(
        count($resultats) === 2,
        "disponibles() retourne les 2 équipements disponibles"
    );

    echo PHP_EOL;
    echo "=== TESTS DE VALIDATION DES PRÊTS ===" . PHP_EOL;

    // Données valides de référence
    $valeurs = [
        'emprunteur' => 'Rakoto',
        'email' => 'rakoto@example.com',
        'equipement' => '3',
        'date_sortie' => '2026-12-28',
        'date_retour' => '2026-12-30',
        'remarques' => 'Test de prêt'
    ];

    // Test 6 : validation correcte
    $erreurs = $pret->valider($valeurs);

    verifier(
        empty($erreurs),
        "valider() accepte des données valides"
    );

    // Test 7 : e-mail invalide
    $valeursInvalides = $valeurs;
    $valeursInvalides['email'] = 'email-invalide';

    $erreurs = $pret->valider($valeursInvalides);

    verifier(
        in_array("L'adresse e-mail est invalide.", $erreurs, true),
        "valider() refuse un e-mail invalide"
    );

    // Test 8 : équipement déjà prêté
    $valeursInvalides = $valeurs;
    $valeursInvalides['equipement'] = '2';

    $erreurs = $pret->valider($valeursInvalides);

    verifier(
        in_array("Cet équipement n'est pas disponible.", $erreurs, true),
        "valider() refuse un équipement déjà prêté"
    );

    echo PHP_EOL;
    echo "=== TESTS D'ENREGISTREMENT ET DE RETOUR ===" . PHP_EOL;

    // Test 9 : enregistrer un prêt
    $resultat = $pret->enregistrer($valeurs);

    verifier(
        $resultat === true,
        "enregistrer() enregistre correctement le prêt"
    );

    // Test 10 : changement d'état
    $resultat = $equipement->trouver(3);

    verifier(
        $resultat['etat'] === 'Prêté',
        "enregistrer() change l'état de l'équipement en Prêté"
    );

    // Récupérer l'identifiant du nouveau prêt
    $stmt = $db->prepare(
        "SELECT id
         FROM prets
         WHERE equipement_id = :id
         AND date_retour_effective IS NULL"
    );

    $stmt->execute([':id' => 3]);

    $idPret = (int) $stmt->fetchColumn();

    // Test 11 : rendre le matériel
    $resultat = $pret->rendre($idPret);

    verifier(
        $resultat === true,
        "rendre() effectue correctement le retour"
    );

    // Test 12 : retour à l'état Disponible
    $resultat = $equipement->trouver(3);

    verifier(
        $resultat['etat'] === 'Disponible',
        "rendre() remet l'équipement à Disponible"
    );

    // Test 13 : date de retour effective
    $stmt = $db->prepare(
        "SELECT date_retour_effective
         FROM prets
         WHERE id = :id"
    );

    $stmt->execute([':id' => $idPret]);

    verifier(
        $stmt->fetchColumn() === date('Y-m-d'),
        "rendre() enregistre la date de retour effective"
    );

        echo PHP_EOL . "=== TESTS DES PRÊTS EN RETARD ===" . PHP_EOL;

    $pretsEnRetard = $pret->enRetard();
        $stmt = $db->prepare(
        "INSERT INTO prets (
            equipement_id,
            emprunteur,
            email,
            date_sortie,
            date_retour_prevue,
            date_retour_effective,
            remarques
        ) VALUES (
            1,
            :emprunteur,
            :email,
            :date_sortie,
            :date_retour_prevue,
            NULL,
            :remarques
        )"
    );

    $stmt->execute([
        ':emprunteur' => 'Tiana',
        ':email' => 'tiana@example.com',
        ':date_sortie' => '2026-12-22',
        ':date_retour_prevue' => '2026-12-25',
        ':remarques' => 'Test de retard'
    ]);

    $pretsEnRetard = $pret->enRetard();

    verifier(
        count(array_filter(
            $pretsEnRetard,
            fn($p) => $p['emprunteur'] === 'Tiana'
        )) === 1,
        "enRetard() détecte le prêt de Tiana"
    );

} catch (\Throwable $e) {
    $echecs++;

    echo PHP_EOL;
    echo "[ÉCHEC] Exception : " . $e->getMessage() . PHP_EOL;

}finally {
    // Libération des ressources
    $stmt = null;

    Database::fermer();

    $db = null;

    // Suppression de la base temporaire
    if (file_exists(DB_FILE)) {
        if (!unlink(DB_FILE)) {
            $echecs++;

            echo "[ÉCHEC] Impossible de supprimer la base temporaire"
                . PHP_EOL;
        }
    }
}




echo PHP_EOL;
echo "==============================" . PHP_EOL;
echo "Total des tests : " . $total . PHP_EOL;
echo "Réussis : " . ($total - $echecs) . PHP_EOL;
echo "Échecs : " . $echecs . PHP_EOL;
echo "==============================" . PHP_EOL;


exit($echecs > 0 ? 1 : 0);