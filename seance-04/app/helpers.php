
<?php

/**
 * Retourne le chemin actuel de la requête sans les paramètres GET.
 */
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

    if (!is_string($chemin) || $chemin === '') {
        return '/';
    }

    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

/**
 * Protège une valeur avant son affichage dans le HTML.
 */
function e(?string $texte): string
{
    return htmlspecialchars(
        $texte ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/**
 * Retourne les classes Bootstrap correspondant à l'état.
 */
function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'bg-success',
        'Prêté'      => 'bg-warning text-dark',
        'En panne'   => 'bg-danger',
        default      => 'bg-secondary',
    };
}

/**
 * Construit une URL interne à l'application.
 */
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

/**
 * Affiche un gabarit dans la mise en page commune.
 */
function vue(
    string $gabarit,
    array $donnees = [],
    string $titre = ''
): void {

    $fichier = __DIR__ . '/../templates/' . $gabarit . '.php';

    if (!is_file($fichier)) {
        throw new RuntimeException(
            "Le gabarit demandé est introuvable : " . $gabarit
        );
    }

    extract($donnees, EXTR_SKIP);

    ob_start();

    try {
        require $fichier;
        $contenu = ob_get_clean();
    } catch (Throwable $e) {
        ob_end_clean();
        throw $e;
    }

    require __DIR__ . '/../templates/layout.php';
}

/**
 * Redirige vers une adresse interne.
 */
function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

/**
 * Affiche une page d'erreur avec son code HTTP.
 */
function erreur(int $code, string $message): void
{
    http_response_code($code);

    vue('erreur', [
        'message' => $message,
        'code' => $code
    ], 'Erreur ' . $code);

    exit;
}


function definir_message(string $message): void
{
    $_SESSION['message_flash'] = $message;
}

function recuperer_message(): ?string
{
    $message = $_SESSION['message_flash'] ?? null;

    unset($_SESSION['message_flash']);

    return is_string($message) ? $message : null;
}

