
<h2 class="mb-4">Équipements</h2>

<form method="GET" action="<?= e(url('equipements')) ?>"
      class="row g-2 mb-4">

    <div class="col-md-5">
        <input type="text" name="q" class="form-control"
               placeholder="Rechercher une désignation..."
               value="<?= e($q) ?>">
    </div>

    <div class="col-md-4">
        <select name="etat" class="form-select">
            <option value="">Tous les états</option>

            <?php foreach (['Disponible', 'Prêté', 'En panne'] as $option): ?>
                <option value="<?= e($option) ?>"
                    <?= $etat === $option ? 'selected' : '' ?>>
                    <?= e($option) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3">
        <button type="submit" class="btn btn-primary">
            Rechercher
        </button>

        <a href="<?= e(url('equipements')) ?>"
           class="btn btn-secondary">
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
                        Aucun équipement trouvé.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($equipements as $eq): ?>
                    <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <td>
                            <span class="badge <?= e(classe_etat($eq['etat'])) ?>">
                                <?= e($eq['etat']) ?>
                            </span>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary"
                               href="<?= e(url('equipements/' . (int) $eq['id'])) ?>">
                                Voir
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
