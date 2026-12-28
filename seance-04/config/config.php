<?php
const RACINE = __DIR__ . '/..';
const NOM_APPLICATION = 'Prêt de matériel';

// Les tests définissent DB_FILE avant, vers une base temporaire
if (!defined('DB_FILE')) {
    define('DB_FILE', RACINE . '/data/pret.sqlite');
}
