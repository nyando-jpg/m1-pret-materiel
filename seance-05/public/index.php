<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

// Pour le message de confirmation (défi B de la séance 3)
session_start();

$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new Request());
