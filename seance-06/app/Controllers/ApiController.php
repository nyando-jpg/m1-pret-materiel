<?php
namespace App\Controllers;

use App\Models\Equipement;
use Flight;

class ApiController
{
    // GET /api/equipements : tous les équipements en JSON
    public function liste(): void
    {
        Flight::json(Equipement::tous());
    }

    // GET /api/equipements/@id : un seul équipement en JSON
    public function detail(string $id): void
    {
        $equipement = Equipement::trouver((int) $id);

        if (!$equipement) {
            Flight::json(['erreur' => 'Équipement introuvable.'], 404);
            return;
        }

        Flight::json($equipement);
    }
}
