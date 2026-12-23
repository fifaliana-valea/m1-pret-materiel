
<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(404);
    exit('Équipement introuvable.');
}

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$stmt->execute([$id]);
$equipement = $stmt->fetch();

if (!$equipement) {
    http_response_code(404);
    exit('Équipement introuvable.');
}

$stmt = $pdo->prepare(
    'SELECT * FROM prets
     WHERE equipement_id = ?
     ORDER BY date_sortie DESC'
);
$stmt->execute([$id]);
$prets = $stmt->fetchAll();

$couleurs = [
    'Disponible' => 'success',
    'Prêté' => 'warning text-dark',
    'En panne' => 'danger'
];

$couleur = $couleurs[$equipement['etat']] ?? 'secondary';

$titrePage = 'Détail de l’équipement';
$pageActive = 'liste';

require __DIR__ . '/inc/header.php';

?>

<a href="liste.php" class="text-decoration-none">
    &larr; Retour à la liste
</a>

<div class="card my-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h1 class="h4 mb-0">
                <?= e($equipement['reference']) ?> ·
                <?= e($equipement['designation']) ?>
            </h1>

            <span class="badge bg-<?= e($couleur) ?>">
                <?= e($equipement['etat']) ?>
            </span>
        </div>

        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>"
                class="btn btn-primary mt-3">
                Emprunter
            </a>
        <?php endif; ?>
    </div>
</div>

<h2 class="h5 mt-4">Historique des prêts</h2>

<?php if (empty($prets)): ?>
    <p class="text-muted">Aucun prêt enregistré pour cet équipement.</p>
<?php else: ?>
    <ul class="list-group">
        <?php foreach ($prets as $pret): ?>
            <li class="list-group-item">
                <strong><?= e($pret['emprunteur']) ?></strong>
                · <?= date('d/m/Y', strtotime($pret['date_sortie'])) ?>
                →
                <?php if (!empty($pret['date_retour_effective'])): ?>
                    Retour effectif :
                    <?= date('d/m/Y', strtotime($pret['date_retour_effective'])) ?>
                <?php else: ?>
                    Retour prévu :
                    <?= date('d/m/Y', strtotime($pret['date_retour_prevue'])) ?>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>