<?php

namespace App\Core;

class Controller
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        extract($donnees);

        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $url): void
    {
        header('Location: ' . url($url));
        exit;
    }

    protected function erreur(int $code, string $message): void
    {
        http_response_code($code);
        echo $message;
        exit;
    }
}
