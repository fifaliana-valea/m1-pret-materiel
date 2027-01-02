
<a href="<?= e(url('equipements')) ?>" class="text-decoration-none">
    &larr; Retour à la liste
</a>

<div class="card my-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h1 class="h4 mb-0">
                <?= e($equipement['reference']) ?> ·
                <?= e($equipement['designation']) ?>
            </h1>

            <span class="badge <?= e(classe_etat($equipement['etat'])) ?>">
                <?= e($equipement['etat']) ?>
            </span>
        </div>

        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="<?= e(url('prets/nouveau', [
                'equipement' => $equipement['id']
            ])) ?>" class="btn btn-primary mt-3">
                Emprunter
            </a>
        <?php endif; ?>
    </div>
</div>

<h2 class="h5 mt-4">Historique des prêts</h2>

<?php if (empty($prets)): ?>
    <p class="text-muted">
        Aucun prêt enregistré pour cet équipement.
    </p>
<?php else: ?>
    <ul class="list-group">
        <?php foreach ($prets as $pret): ?>
            <li class="list-group-item">
                <strong><?= e($pret['emprunteur']) ?></strong>
                · <?= e(date('d/m/Y', strtotime($pret['date_sortie']))) ?>

                <?php if (!empty($pret['date_retour_effective'])): ?>
                    <p class="mb-0">
                        Retour effectif :
                        <?= e(date('d/m/Y', strtotime($pret['date_retour_effective']))) ?>
                    </p>
                <?php else: ?>
                    <p class="mb-2">
                        Retour prévu :
                        <?= e(date('d/m/Y', strtotime($pret['date_retour_prevue']))) ?>
                    </p>

                    <form method="POST"
                          action="<?= e(url('prets/' . (int) $pret['id'] . '/retour')) ?>">
                        <button type="submit" class="btn btn-sm btn-success">
                            Confirmer le retour
                        </button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
