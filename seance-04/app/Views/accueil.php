
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
    <div class="container-fluid py-3">

        <h2 class="display-6 fw-bold">
            Bienvenue dans <?= e(NOM_APPLICATION) ?>
        </h2>

        <p class="col-md-8 fs-5 text-muted">
            Gérez facilement vos équipements, consultez leur disponibilité
            et suivez les emprunts ainsi que les retours de matériel.
        </p>

        <div class="d-flex flex-wrap gap-2 mt-4">

            <a href="<?= e(url('equipements')) ?>"
               class="btn btn-primary btn-lg">
                Consulter les équipements
            </a>

            <a href="<?= e(url('prets/nouveau')) ?>"
               class="btn btn-outline-primary btn-lg">
                Enregistrer un prêt
            </a>

        </div>
    </div>
</div>

<div class="row g-3">

    <div class="col-md-6">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h3 class="h5">Gestion des équipements</h3>

                <p class="text-muted">
                    Consultez les références, les désignations et les états
                    de vos équipements.
                </p>

                <a href="<?= e(url('equipements')) ?>"
                   class="btn btn-outline-primary">
                    Voir les équipements
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h3 class="h5">Gestion des prêts</h3>

                <p class="text-muted">
                    Enregistrez un nouvel emprunt et suivez les retours
                    de matériel.
                </p>

                <a href="<?= e(url('prets/nouveau')) ?>"
                   class="btn btn-outline-primary">
                    Nouveau prêt
                </a>
            </div>
        </div>
    </div>

</div>
