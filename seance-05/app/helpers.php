<?php


function afficher(
    string $gabarit,
    array $donnees = [],
    string $titre = ''
): void {

    $fichier = Flight::get('flight.views.path') . '/' . $gabarit . '.php';

    if (!is_file($fichier)) {
        erreur(500, "Le gabarit demandé est introuvable : " . $gabarit);
        return;
    }

    Flight::render($gabarit, $donnees, 'contenu');

    Flight::render('layout', [
        'titre' => $titre
    ]);
}


function erreur(int $code, string $message): void
{
    Flight::response()->status($code);

    afficher('erreur', [
        'message' => $message,
        'code' => $code
    ], 'Erreur ' . $code);

    Flight::stop();
}


function chemin_courant(): string
{
    $chemin = parse_url(
        Flight::request()->url,
        PHP_URL_PATH
    );

    if (!is_string($chemin) || $chemin === '') {
        return '/';
    }

    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars(
        $texte ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'bg-success',
        'Prêté'      => 'bg-warning text-dark',
        'En panne'   => 'bg-danger',
        default      => 'bg-secondary',
    };
}


function url(string $chemin = '/', array $parametres = []): string
{
    $adresse = '/' . ltrim($chemin, '/');

    if ($chemin === '' || $chemin === '/') {
        $adresse = '/';
    }

    if (!empty($parametres)) {
        $adresse .= '?' . http_build_query($parametres);
    }

    return $adresse;
}


function definir_message(string $message): void
{
    Flight::set('message_flash', $message);
}


function recuperer_message(): ?string
{
    $message = Flight::get('message_flash');

    Flight::clear('message_flash');

    return is_string($message) ? $message : null;
}


Flight::map('notFound', function () {
    erreur(404, 'La page demandée est introuvable.');
});
