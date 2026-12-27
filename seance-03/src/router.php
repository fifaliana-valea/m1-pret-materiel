
<?php

function repartir(string $methode, string $chemin, array $routes): void
{
    $methode = strtoupper($methode);
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {

        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }

        $chemin_connu = true;

        if (strtoupper($methode_route) !== $methode) {
            continue;
        }

        if (!is_callable($action)) {
            erreur(500, 'Action introuvable.');
        }

        array_shift($trouve);
        $arguments = array_map('intval', $trouve);

        $action(...$arguments);

        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }

    erreur(404, 'Page introuvable.');
}
