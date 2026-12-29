<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

// Pour le message de confirmation (défi B de la séance 3)
session_start();

Flight::set('flight.views.path', RACINE . '/app/Views');

require RACINE . '/config/routes.php';

Flight::set('flight.debug', true);
Flight::start();
