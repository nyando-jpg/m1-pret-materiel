<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    private const CHAMPS = ['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'];

    // GET /prets/nouveau : le formulaire vide
    public function formulaire(): void
    {
        $valeurs = array_fill_keys(self::CHAMPS, '');
        $valeurs['equipement'] = trim((string) (Flight::request()->query->equipement ?? ''));

        $this->afficherFormulaire($valeurs, []);
    }

    // POST /prets/nouveau : vérifie la saisie et enregistre le prêt
    public function enregistrer(): void
    {
        $valeurs = [];
        foreach (self::CHAMPS as $champ) {
            $valeurs[$champ] = trim((string) (Flight::request()->data->$champ ?? ''));
        }

        $erreurs = Pret::valider($valeurs);
        if (count($erreurs) > 0) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        confirmer('Prêt enregistré');
        Flight::redirect(url('/equipements/' . (int) $valeurs['equipement']));
    }

    // POST /prets/@id/retour : enregistre le retour d'un prêt
    public function retour(string $id): void
    {
        $id = (int) $id;

        $pret = Pret::trouver($id);
        if (!$pret) {
            erreur(404, 'Prêt introuvable.');
        }

        if (Pret::rendre($id)) {
            confirmer('Retour enregistré');
        }
        Flight::redirect(url('/equipements/' . $pret['equipement_id']));
    }

    // GET /prets/retards : les prêts en retard
    public function retards(): void
    {
        afficher('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    // Seuls les équipements disponibles sont proposés
    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        afficher('formulaire', [
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
            'equipements' => Equipement::disponibles(),
        ], 'Nouveau prêt');
    }
}
