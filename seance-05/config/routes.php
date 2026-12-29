<?php
use App\Controllers\AccueilController;
use App\Controllers\ApiController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('GET /prets/retards', [PretController::class, 'retards']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);

// API JSON (défi A)
Flight::route('GET /api/equipements', [ApiController::class, 'liste']);
Flight::route('GET /api/equipements/@id:[0-9]+', [ApiController::class, 'detail']);

// Aucune route ne correspond : notre page d'erreur remplace celle de Flight
Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});

// L'adresse existe, mais pas avec cette méthode : même page qu'à la séance 4
Flight::map('methodNotFound', function (): void {
    erreur(405, 'Méthode non autorisée pour cette adresse.');
});
