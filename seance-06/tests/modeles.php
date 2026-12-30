<?php
// Base temporaire : la vraie base n'est jamais touchée
define('DB_FILE', sys_get_temp_dir() . '/pret-test-' . getmypid() . '.sqlite');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$total = 0;
$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $total, $echecs;

    $total++;
    if (!$condition) {
        $echecs++;
    }
    echo ($condition ? 'OK    ' : 'ÉCHEC ') . $message . "\n";
}

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

// ---- Equipement ----
verifier(count(Equipement::tous()) === 4, 'tous() renvoie les 4 équipements');

$trouves = Equipement::tous('portable');
verifier(count($trouves) === 1 && $trouves[0]['reference'] === 'PC-014', 'tous("portable") trouve seulement PC-014');

$equipement = Equipement::trouver(3);
verifier($equipement !== false && $equipement['reference'] === 'RP-003', 'trouver(3) renvoie RP-003');
verifier(Equipement::trouver(999) === false, 'trouver(999) renvoie false');
verifier(count(Equipement::disponibles()) === 2, 'disponibles() renvoie 2 équipements');

// ---- Pret::valider ----
$valide = [
    'emprunteur'  => 'Rakoto',
    'email'       => 'rakoto@example.com',
    'equipement'  => '3',
    'date_sortie' => '2026-12-28',
    'date_retour' => '2026-12-30',
    'remarques'   => '',
];
verifier(Pret::valider($valide) === [], 'valider() accepte un prêt correct');

$erreurs = Pret::valider(array_merge($valide, ['email' => 'abc']));
verifier($erreurs === ["L'e-mail n'est pas valide."], 'valider() refuse un e-mail invalide');

$erreurs = Pret::valider(array_merge($valide, ['equipement' => '2']));
verifier($erreurs === ["L'équipement choisi n'est pas disponible."], 'valider() refuse un équipement déjà prêté');

verifier(Pret::valider(array_merge($valide, ['date_retour' => '2027-01-11'])) === [], 'valider() accepte 14 jours');

$erreurs = Pret::valider(array_merge($valide, ['date_retour' => '2027-01-12']));
verifier($erreurs === ['Un prêt ne peut pas dépasser 14 jours.'], 'valider() refuse 15 jours');

// ---- Pret::enRetard (le prêt n° 3 doit revenir le 2026-12-20) ----
verifier(Pret::enRetard('2026-12-20') === [], 'enRetard() est vide le jour du retour prévu');

$retards = Pret::enRetard('2026-12-21');
verifier(count($retards) === 1 && $retards[0]['reference'] === 'PC-014', 'enRetard() trouve PC-014 le lendemain');

// ---- Pret::enregistrer et Pret::rendre ----
Pret::enregistrer($valide);
$prets = Pret::deEquipement(3);
verifier(count($prets) === 1, 'enregistrer() ajoute le prêt');
verifier(Equipement::trouver(3)['etat'] === 'Prêté', "enregistrer() passe l'équipement à Prêté");

$id = $prets[0]['id'];
verifier(Pret::rendre($id) === true, 'rendre() accepte le retour');
verifier(Equipement::trouver(3)['etat'] === 'Disponible', "rendre() remet l'équipement à Disponible");
verifier(Pret::rendre($id) === false, 'rendre() refuse un prêt déjà rendu');

// ---- Fin : on supprime la base temporaire ----
Database::fermer();
unlink(DB_FILE);

echo "\n" . ($total - $echecs) . " réussies sur $total\n";
exit($echecs > 0 ? 1 : 0);
