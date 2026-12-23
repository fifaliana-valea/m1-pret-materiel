
<?php
$titrePage = $titrePage ?? 'Gestion de matériel';
$pageActive = $pageActive ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titrePage) ?> - Gestion de matériel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="liste.php">Gestion de matériel</a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu"
            aria-controls="navbarMenu" aria-expanded="false"
            aria-label="Afficher la navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $pageActive === 'liste' ? 'active' : '' ?>"
                       href="liste.php">Équipements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $pageActive === 'formulaire' ? 'active' : '' ?>"
                       href="formulaire.php">Nouveau prêt</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-4">
