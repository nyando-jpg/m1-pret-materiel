<?php
// Chemin demandé, sans paramètres ni barre finale
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Couleur de la pastille selon l'état
function classe_etat(string $etat): string
{
    $couleurs = [
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        'En panne'   => 'text-bg-danger',
    ];
    return $couleurs[$etat] ?? 'text-bg-secondary';
}

// Construit une adresse de l'application : url('/equipements/3')
function url(string $chemin): string
{
    return '/' . ltrim($chemin, '/');
}

// Exécute un gabarit, capture son HTML, puis l'insère dans la mise en page
function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();
    require RACINE . "/templates/$gabarit.php";
    $contenu = ob_get_clean();

    $confirmation = lire_confirmation();

    require RACINE . '/templates/layout.php';
}

// Garde un message dans la session pour la prochaine page
function confirmer(string $texte): void
{
    $_SESSION['confirmation'] = $texte;
}

// Lit le message puis l'efface : il s'affiche donc une seule fois
function lire_confirmation(): ?string
{
    $texte = $_SESSION['confirmation'] ?? null;
    unset($_SESSION['confirmation']);
    return $texte;
}

// Envoie le navigateur vers une autre adresse et arrête tout
function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

// Envoie le code HTTP, affiche la page d'erreur et arrête tout
function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    exit;
}
