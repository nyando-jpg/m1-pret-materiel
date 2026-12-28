<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    // GET / : le tableau de bord
    public function index(): void
    {
        $this->vue('accueil', ['nombres' => Equipement::decompte()], 'Accueil');
    }
}
