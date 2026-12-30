<?php
const RACINE = __DIR__ . '/..';
const NOM_APPLICATION = 'Prêt de matériel';

// Les tests définissent DB_FILE avant, vers une base temporaire
if (!defined('DB_FILE')) {
    // Docker donne DB_FILE dans l'environnement, sinon on garde le chemin de la séance 5
    define('DB_FILE', getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite');
}