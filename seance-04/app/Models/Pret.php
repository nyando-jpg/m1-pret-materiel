<?php
namespace App\Models;

use App\Core\Database;
use DateTime;
use PDOException;

class Pret
{
    private const DUREE_MAX = 14; // en jours

    // Un prêt, ou false s'il n'existe pas
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Les prêts d'un équipement, du plus récent au plus ancien
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    // Les prêts non rendus dont la date de retour prévue est dépassée
    public static function enRetard(?string $jour = null): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT prets.*, equipements.reference, equipements.designation
             FROM prets
             JOIN equipements ON equipements.id = prets.equipement_id
             WHERE prets.date_retour_effective IS NULL
               AND prets.date_retour_prevue < :jour
             ORDER BY prets.date_retour_prevue'
        );
        $stmt->execute([':jour' => $jour ?? date('Y-m-d')]);
        return $stmt->fetchAll();
    }

    // Renvoie la liste des erreurs (vide si tout est bon)
    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'e-mail n'est pas valide.";
        }

        $sortieOk = self::dateValide($valeurs['date_sortie']);
        $retourOk = self::dateValide($valeurs['date_retour']);
        if (!$sortieOk) {
            $erreurs[] = 'La date de sortie est obligatoire.';
        }
        if (!$retourOk) {
            $erreurs[] = 'La date de retour prévue est obligatoire.';
        }
        if ($sortieOk && $retourOk && $valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'Le retour prévu ne peut pas être avant la sortie.';
        }
        if ($sortieOk && $retourOk && self::duree($valeurs['date_sortie'], $valeurs['date_retour']) > self::DUREE_MAX) {
            $erreurs[] = 'Un prêt ne peut pas dépasser ' . self::DUREE_MAX . ' jours.';
        }

        if (!Equipement::estDisponible((int) $valeurs['equipement'])) {
            $erreurs[] = "L'équipement choisi n'est pas disponible.";
        }

        return $erreurs;
    }

    // Ajoute le prêt et passe l'équipement à « Prêté »
    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement, :emprunteur, :email, :date_sortie, :date_retour, :remarques)'
            );
            $stmt->execute([
                ':equipement'  => (int) $valeurs['equipement'],
                ':emprunteur'  => $valeurs['emprunteur'],
                ':email'       => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour' => $valeurs['date_retour'],
                ':remarques'   => $valeurs['remarques'],
            ]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
            $stmt->execute([':id' => (int) $valeurs['equipement']]);

            $pdo->commit();
        } catch (PDOException $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    // Enregistre le retour. Renvoie false si le prêt n'existe pas ou est déjà rendu
    public static function rendre(int $id): bool
    {
        $pret = self::trouver($id);
        if (!$pret || $pret['date_retour_effective'] !== null) {
            return false;
        }

        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = :jour WHERE id = :id');
            $stmt->execute([':jour' => date('Y-m-d'), ':id' => $id]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
            $stmt->execute([':id' => $pret['equipement_id']]);

            $pdo->commit();
        } catch (PDOException $exception) {
            $pdo->rollBack();
            throw $exception;
        }

        return true;
    }

    // Vrai si le texte est une date réelle au format AAAA-MM-JJ
    private static function dateValide(string $texte): bool
    {
        $date = DateTime::createFromFormat('Y-m-d', $texte);
        return $date !== false && $date->format('Y-m-d') === $texte;
    }

    // Nombre de jours entre deux dates (négatif si le retour est avant la sortie)
    private static function duree(string $sortie, string $retour): int
    {
        return (int) (new DateTime($sortie))->diff(new DateTime($retour))->format('%r%a');
    }
}
