<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    // GET /equipements : la liste, avec la recherche
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));

        afficher('liste', [
            'q'           => $recherche,
            'equipements' => Equipement::tous($recherche),
        ], 'Équipements');
    }

    // GET /equipements/@id : la fiche et l'historique des prêts
    public function detail(string $id): void
    {
        // Flight donne une chaîne : on la convertit nous-mêmes
        $id = (int) $id;

        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
        }

        afficher('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
        ], $equipement['reference']);
    }
}
