
<?php
require __DIR__ . '/inc/db.php';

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
}

$sql .= ' ORDER BY reference';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$equipements = $stmt->fetchAll();

$titrePage = 'Équipements';
$pageActive = 'liste';

require __DIR__ . '/inc/header.php';
?>


<h2 class="mb-4">Équipements</h2>


<form method="GET" action="liste.php" class="row g-2 mb-4">

    <div class="col-md-5">
        <input type="text" name="q" class="form-control"
               placeholder="Rechercher une désignation..."
               value="<?= e($q) ?>">
    </div>

    <div class="col-md-4">
        <select name="etat" class="form-select">
            <option value="">Tous les états</option>
            <option value="Disponible" <?= $etat === 'Disponible' ? 'selected' : '' ?>>
                Disponible
            </option>
            <option value="Prêté" <?= $etat === 'Prêté' ? 'selected' : '' ?>>
                Prêté
            </option>
            <option value="En panne" <?= $etat === 'En panne' ? 'selected' : '' ?>>
                En panne
            </option>
        </select>
    </div>

    <div class="col-md-3">
        <button type="submit" class="btn btn-primary">
            Rechercher
        </button>
        <a href="liste.php" class="btn btn-secondary">
            Réinitialiser
        </a>
    </div>

</form>


<div class="table-responsive">
    <table class="table table-striped table-hover">

        <thead>
            <tr>
                <th scope="col">Référence</th>
                <th scope="col">Désignation</th>
                <th scope="col">État</th>
                <th scope="col">Action</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($equipements)): ?>

                <tr>
                    <td colspan="4" class="text-center">
                        Aucun équipement
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($equipements as $eq): ?>

                    <tr>
                        <td><?= e($eq['reference']) ?></td>

                        <td><?= e($eq['designation']) ?></td>

                        <td>
                            <?php
                            $couleurs = [
                                'Disponible' => 'success',
                                'Prêté' => 'warning text-dark',
                                'En panne' => 'danger'
                            ];

                            $couleur = $couleurs[$eq['etat']] ?? 'secondary';
                            ?>

                            <span class="badge bg-<?= e($couleur) ?>">
                                <?= e($eq['etat']) ?>
                            </span>
                        </td>

                        <td>
                            <a class="btn btn-sm btn-outline-primary"
                                href="detail.php?id=<?= (int) $eq['id'] ?>">
                                Voir
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>

    </table>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
