
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($titre !== '' ? $titre : NOM_APPLICATION) ?> - <?= e(NOM_APPLICATION) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

    <header class="bg-primary text-white py-3">
        <div class="container">
            <h1 class="h3 mb-0">
                <?= e(NOM_APPLICATION) ?>
            </h1>
            <p class="mb-0">Gestion des équipements et des prêts</p>
        </div>
    </header>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="<?= e(url('/')) ?>">
                Accueil
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navigation"
                    aria-controls="navigation"
                    aria-expanded="false"
                    aria-label="Afficher la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <?php $chemin = chemin_courant(); ?>


            <div class="collapse navbar-collapse" id="navigation">
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link <?= $chemin === '/equipements' || preg_match('#^/equipements/[0-9]+$#', $chemin) ? 'active' : '' ?>"
                        href="<?= e(url('equipements')) ?>">
                            Équipements
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>"
                        href="<?= e(url('prets/nouveau')) ?>">
                            Nouveau prêt
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $chemin === '/prets/retards' ? 'active' : '' ?>"
                        href="<?= e(url('prets/retards')) ?>">
                            Prêts en retard
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>


    <main class="container py-4">

        <?php $message = recuperer_message(); ?>

        <?php if ($message !== null): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= e($message) ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"
                        aria-label="Fermer"></button>
            </div>
        <?php endif; ?>

        <?= $contenu ?>

    </main>


    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">
                &copy; <?= date('Y') ?> - <?= e(NOM_APPLICATION) ?>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
