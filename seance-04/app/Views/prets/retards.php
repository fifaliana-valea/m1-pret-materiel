<h2 class="mb-4">Prêts en retard</h2>

<?php if (empty($prets)): ?>

    <div class="alert alert-success">
        Aucun prêt en retard.
    </div>

<?php else: ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">

            <thead>
                <tr>
                    <th>Équipement</th>
                    <th>Emprunteur</th>
                    <th>E-mail</th>
                    <th>Retour prévu</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($prets as $pret): ?>
                    <tr>
                        <td>
                            <?= e($pret['reference']) ?>
                            - <?= e($pret['designation']) ?>
                        </td>

                        <td><?= e($pret['emprunteur']) ?></td>

                        <td><?= e($pret['email']) ?></td>

                        <td>
                            <span class="text-danger fw-bold">
                                <?= e($pret['date_retour_prevue']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
    </div>

<?php endif; ?>