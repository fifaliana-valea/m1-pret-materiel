<?php

namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $request): void
    {
        $chemin = $request->chemin();
        $methode = $request->methode();

        $routeTrouvee = false;

        foreach ($this->routes as [$methodeRoute, $motif, $action]) {

            if (preg_match($motif, $chemin, $parametres)) {

                $routeTrouvee = true;

                if ($methode !== $methodeRoute) {
                    continue;
                }

                [$classe, $methodeAction] = $action;

                $controleur = new $classe($request);

                array_shift($parametres);

                call_user_func_array(
                    [$controleur, $methodeAction],
                    $parametres
                );

                return;
            }
        }

        if ($routeTrouvee) {
            http_response_code(405);
            echo 'Méthode non autorisée';
            return;
        }

        http_response_code(404);
        echo 'Page introuvable';
    }
}
