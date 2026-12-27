
<?php


function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);

    return $d !== false && $d->format('Y-m-d') === $date;
}


function equipements_disponibles(): array
{
    $pdo = connecter();

    $stmt = $pdo->query(
        "SELECT id, reference, designation
         FROM equipements
         WHERE etat = 'Disponible'
         ORDER BY reference"
    );

    return $stmt->fetchAll();
}


function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}


function action_liste(): void
{
    $pdo = connecter();

    $q = isset($_GET['q']) && is_string($_GET['q'])
        ? trim($_GET['q']) : '';

    $etat = isset($_GET['etat']) && is_string($_GET['etat'])
        ? $_GET['etat'] : '';

    $sql = 'SELECT * FROM equipements WHERE 1=1';
    $params = [];

    if ($q !== '') {
        $sql .= ' AND designation LIKE ?';
        $params[] = '%' . $q . '%';
    }

    $etatsAutorises = ['Disponible', 'Prêté', 'En panne'];

    if (in_array($etat, $etatsAutorises, true)) {
        $sql .= ' AND etat = ?';
        $params[] = $etat;
    } else {
        $etat = '';
    }

    $sql .= ' ORDER BY reference';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $equipements = $stmt->fetchAll();

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q,
        'etat' => $etat
    ], 'Équipements');
}


function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare(
        'SELECT * FROM equipements WHERE id = ?'
    );

    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = $pdo->prepare(
        'SELECT * FROM prets
         WHERE equipement_id = ?
         ORDER BY date_sortie DESC, id DESC'
    );

    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets
    ], 'Détail de l’équipement');
}


function action_formulaire(): void
{
    $equipement_id = isset($_GET['equipement'])
        && is_scalar($_GET['equipement'])
        ? (string) $_GET['equipement']
        : '';

    $equipements = equipements_disponibles();

    vue('formulaire', [
        'erreurs' => [],
        'emprunteur' => '',
        'email' => '',
        'equipement_id' => $equipement_id,
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => '',
        'equipements' => $equipements
    ], 'Nouveau prêt');
}


function action_enregistrer(): void
{
    $pdo = connecter();

    $erreurs = [];

    $emprunteur = isset($_POST['emprunteur'])
        && is_string($_POST['emprunteur'])
        ? trim($_POST['emprunteur']) : '';

    $email = isset($_POST['email'])
        && is_string($_POST['email'])
        ? trim($_POST['email']) : '';

    $equipement_id = isset($_POST['equipement'])
        && is_scalar($_POST['equipement'])
        ? (string) $_POST['equipement'] : '';

    $date_sortie = isset($_POST['date_sortie'])
        && is_string($_POST['date_sortie'])
        ? $_POST['date_sortie'] : '';

    $date_retour = isset($_POST['date_retour'])
        && is_string($_POST['date_retour'])
        ? $_POST['date_retour'] : '';

    $remarques = isset($_POST['remarques'])
        && is_string($_POST['remarques'])
        ? trim($_POST['remarques']) : '';

    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

    if ($date_sortie === '' || !date_valide($date_sortie)) {
        $erreurs[] = "La date de sortie est obligatoire et doit être valide.";
    }

    if ($date_retour === '' || !date_valide($date_retour)) {
        $erreurs[] = "La date de retour prévue est obligatoire et doit être valide.";
    }

    if (
        date_valide($date_sortie) &&
        date_valide($date_retour) &&
        $date_retour < $date_sortie
    ) {
        $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }

    if (
        filter_var($equipement_id, FILTER_VALIDATE_INT) === false ||
        (int) $equipement_id <= 0
    ) {
        $erreurs[] = "Veuillez choisir un équipement valide.";
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "SELECT id FROM equipements
                 WHERE id = ? AND etat = 'Disponible'"
            );

            $stmt->execute([(int) $equipement_id]);

            if (!$stmt->fetch()) {
                $erreurs[] = "Cet équipement n'est plus disponible.";
                $pdo->rollBack();
            } else {
                $stmt = $pdo->prepare(
                    "UPDATE equipements
                     SET etat = 'Prêté'
                     WHERE id = ? AND etat = 'Disponible'"
                );

                $stmt->execute([(int) $equipement_id]);

                if ($stmt->rowCount() !== 1) {
                    throw new RuntimeException(
                        "L'équipement n'est plus disponible."
                    );
                }

                $stmt = $pdo->prepare(
                    "INSERT INTO prets (
                        equipement_id,
                        emprunteur,
                        email,
                        date_sortie,
                        date_retour_prevue,
                        remarques
                    ) VALUES (?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    (int) $equipement_id,
                    $emprunteur,
                    $email,
                    $date_sortie,
                    $date_retour,
                    $remarques !== '' ? $remarques : null
                ]);

                $pdo->commit();

                definir_message('Prêt enregistré avec succès !');

                rediriger('equipements/' . $equipement_id);
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = "Une erreur est survenue lors de l'enregistrement.";
        }
    }

    $equipements = equipements_disponibles();

    vue('formulaire', [
        'erreurs' => $erreurs,
        'emprunteur' => $emprunteur,
        'email' => $email,
        'equipement_id' => $equipement_id,
        'date_sortie' => $date_sortie,
        'date_retour' => $date_retour,
        'remarques' => $remarques,
        'equipements' => $equipements
    ], 'Nouveau prêt');
}


function action_retour(int $id): void
{
    $pdo = connecter();

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'SELECT equipement_id
             FROM prets
             WHERE id = ? AND date_retour_effective IS NULL'
        );

        $stmt->execute([$id]);
        $pret = $stmt->fetch();

        if (!$pret) {
            $pdo->rollBack();
            erreur(404, 'Prêt introuvable ou déjà retourné.');
        }

        $stmt = $pdo->prepare(
            "UPDATE prets
             SET date_retour_effective = date('now', 'localtime')
             WHERE id = ? AND date_retour_effective IS NULL"
        );

        $stmt->execute([$id]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                "Impossible d'enregistrer le retour."
            );
        }

        $stmt = $pdo->prepare(
            "UPDATE equipements
             SET etat = 'Disponible'
             WHERE id = ? AND etat = 'Prêté'"
        );

        $stmt->execute([(int) $pret['equipement_id']]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                "Impossible de modifier l'état de l'équipement."
            );
        }

        $pdo->commit();

        definir_message('Retour enregistré avec succès !');

        rediriger('equipements/' . (int) $pret['equipement_id']);

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        erreur(500, "Une erreur est survenue lors du retour du prêt.");
    }
}
