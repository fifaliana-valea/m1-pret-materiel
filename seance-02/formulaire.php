
<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$erreurs = [];
$succes = false;

$emprunteur = '';
$email = '';
$equipement_id = $_GET['equipement'] ?? '';
$date_sortie = '';
$date_retour = '';
$remarques = '';

function dateValide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);

    return $d !== false && $d->format('Y-m-d') === $date;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement_id = $_POST['equipement'] ?? '';
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');

    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

    if ($date_sortie === '' || !dateValide($date_sortie)) {
        $erreurs[] = "La date de sortie est obligatoire et doit être valide.";
    }

    if ($date_retour === '' || !dateValide($date_retour)) {
        $erreurs[] = "La date de retour prévue est obligatoire et doit être valide.";
    }

    if (
        dateValide($date_sortie) &&
        dateValide($date_retour) &&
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
                 WHERE id = :id AND etat = 'Disponible'"
            );

            $stmt->execute([
                ':id' => (int) $equipement_id
            ]);

            if (!$stmt->fetch()) {
                $erreurs[] = "Cet équipement n'est plus disponible.";
                $pdo->rollBack();

            } else {

                $stmt = $pdo->prepare(
                    "UPDATE equipements
                     SET etat = 'Prêté'
                     WHERE id = :id AND etat = 'Disponible'"
                );

                $stmt->execute([
                    ':id' => (int) $equipement_id
                ]);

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
                    ':equipement_id' => (int) $equipement_id,
                    ':emprunteur' => $emprunteur,
                    ':email' => $email,
                    ':date_sortie' => $date_sortie,
                    ':date_retour_prevue' => $date_retour,
                    ':remarques' => $remarques !== '' ? $remarques : null
                ]);

                $pdo->commit();

                header('Location: liste.php');
                exit;
            }

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = "Une erreur est survenue lors de l'enregistrement.";
        }
    }
}

$stmt = $pdo->query(
    "SELECT id, reference, designation
     FROM equipements
     WHERE etat = 'Disponible'
     ORDER BY reference"
);

$equipements = $stmt->fetchAll();

$titrePage = 'Nouveau prêt';
$pageActive = 'formulaire';

require __DIR__ . '/inc/header.php';

?>

<h2 class="mb-4">Nouveau prêt</h2>

<?php if (!empty($erreurs)): ?>

    <div class="alert alert-danger">
        <strong>Veuillez corriger les erreurs suivantes :</strong>

        <ul class="mb-0 mt-2">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

<?php endif; ?>

<form action="formulaire.php" method="post">

    <div class="mb-3">
        <label for="emprunteur" class="form-label">
            Nom de l'emprunteur
        </label>

        <input type="text" id="emprunteur"
            name="emprunteur" class="form-control"
            value="<?= e($emprunteur) ?>" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">
            E-mail
        </label>

        <input type="email" id="email"
            name="email" class="form-control"
            value="<?= e($email) ?>" required>
    </div>

    <div class="mb-3">
        <label for="equipement" class="form-label">
            Équipement
        </label>

        <select id="equipement" name="equipement"
            class="form-select" required>

            <option value="">Choisir un équipement</option>

            <?php foreach ($equipements as $eq): ?>

                <option value="<?= (int) $eq['id'] ?>"
                    <?= (string) $equipement_id === (string) $eq['id'] ? 'selected' : '' ?>>

                    <?= e($eq['reference']) ?> -
                    <?= e($eq['designation']) ?>

                </option>

            <?php endforeach; ?>

        </select>
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label for="date_sortie" class="form-label">
                Date de sortie
            </label>

            <input type="date" id="date_sortie"
                name="date_sortie" class="form-control"
                value="<?= e($date_sortie) ?>" required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="date_retour" class="form-label">
                Retour prévu
            </label>

            <input type="date" id="date_retour"
                name="date_retour" class="form-control"
                value="<?= e($date_retour) ?>" required>
        </div>

    </div>

    <div class="mb-3">
        <label for="remarques" class="form-label">
            Remarques
        </label>

        <textarea id="remarques" name="remarques"
            class="form-control" rows="3"><?= e($remarques) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">
        Enregistrer le prêt
    </button>

</form>

<?php require __DIR__ . '/inc/footer.php'; ?>
