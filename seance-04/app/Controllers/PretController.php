<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    private const CHAMPS = ['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'];

    // GET /prets/nouveau : le formulaire vide
    public function formulaire(): void
    {
        $valeurs = array_fill_keys(self::CHAMPS, '');
        $valeurs['equipement'] = $this->requete->get('equipement');

        $this->afficher($valeurs, []);
    }

    // POST /prets/nouveau : vérifie la saisie et enregistre le prêt
    public function enregistrer(): void
    {
        $valeurs = [];
        foreach (self::CHAMPS as $champ) {
            $valeurs[$champ] = $this->requete->post($champ);
        }

        $erreurs = Pret::valider($valeurs);
        if (count($erreurs) > 0) {
            $this->afficher($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        confirmer('Prêt enregistré');
        $this->rediriger('/equipements/' . (int) $valeurs['equipement']);
    }

    // POST /prets/{id}/retour : enregistre le retour d'un prêt
    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if (!$pret) {
            $this->erreur(404, 'Prêt introuvable.');
        }

        if (Pret::rendre($id)) {
            confirmer('Retour enregistré');
        }
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    // GET /prets/retards : les prêts en retard
    public function retards(): void
    {
        $this->vue('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    // Seuls les équipements disponibles sont proposés
    private function afficher(array $valeurs, array $erreurs): void
    {
        $this->vue('formulaire', [
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
            'equipements' => Equipement::disponibles(),
        ], 'Nouveau prêt');
    }
}
