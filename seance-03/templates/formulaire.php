
<h2 class="mb-4">Nouveau prêt</h2>

<?php if (!empty($erreurs)): ?>
    <div class="alert alert-danger">
        <strong>Veuillez corriger les erreurs suivantes :</strong>

        <ul class="mb-0 mt-2">
            <?php foreach ($erreurs as $message): ?>
                <li><?= e($message) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= e(url('prets/nouveau')) ?>" method="POST">

    <div class="mb-3">
        <label for="emprunteur" class="form-label">
            Nom de l'emprunteur
        </label>

        <input type="text" id="emprunteur"
               name="emprunteur" class="form-control"
               value="<?= e($emprunteur) ?>" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>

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

    <a href="<?= e(url('equipements')) ?>"
       class="btn btn-secondary">
        Annuler
    </a>
</form>
