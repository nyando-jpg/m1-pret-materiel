<?php
namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    // Exécute une vue, capture son HTML, puis l'insère dans la mise en page
    protected function vue(string $gabarit, array $donnees, string $titre): void
    {
        extract($donnees, EXTR_SKIP);

        ob_start();
        require RACINE . "/app/Views/$gabarit.php";
        $contenu = ob_get_clean();

        $chemin = $this->requete->chemin();
        $confirmation = lire_confirmation();

        require RACINE . '/app/Views/layout.php';
    }

    // Envoie le navigateur vers une autre adresse et arrête tout
    protected function rediriger(string $chemin): never
    {
        header('Location: ' . url($chemin));
        exit;
    }

    // Publique, car le routeur l'appelle aussi pour les erreurs 404 et 405
    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
        exit;
    }
}
