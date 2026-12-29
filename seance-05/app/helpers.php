<?php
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
