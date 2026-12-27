
<?php

session_start();

require_once __DIR__ . '/../src/config.php';

require_once __DIR__ . '/../src/helpers.php';

require_once __DIR__ . '/../src/db.php';

require_once __DIR__ . '/../src/router.php';

require_once __DIR__ . '/../src/actions.php';

$fichierRoutes = __DIR__ . '/../src/routes.php';

if (!is_file($fichierRoutes)) {
    http_response_code(500);
    exit('Le fichier des routes est introuvable.');
}

$routes = require $fichierRoutes;

$methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$chemin = chemin_courant();

repartir($methode, $chemin, $routes);
