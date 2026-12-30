<?php
namespace App\Controllers;

use App\Models\Equipement;

class AccueilController
{
    // GET / : le tableau de bord
    public function index(): void
    {
        afficher('accueil', ['nombres' => Equipement::decompte()], 'Accueil');
    }
}
