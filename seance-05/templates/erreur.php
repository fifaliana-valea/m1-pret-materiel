
<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-body text-center p-5">

        <h1 class="display-3 text-danger">
            <?= (int) $code ?>
        </h1>

        <h2 class="h4 mb-3">
            Une erreur est survenue
        </h2>

        <p class="text-muted">
            <?= e($message) ?>
        </p>

        <a href="<?= e(url('/')) ?>"
           class="btn btn-primary mt-3">
            Retour à l'accueil
        </a>

    </div>
</div>
