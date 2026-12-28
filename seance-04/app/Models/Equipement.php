<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    // Un équipement, ou false s'il n'existe pas
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Tous les équipements, filtrés par désignation si $recherche n'est pas vide
    public static function tous(string $recherche = ''): array
    {
        if ($recherche === '') {
            return Database::connexion()->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
        }

        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference'
        );
        $stmt->execute([':recherche' => "%$recherche%"]);
        return $stmt->fetchAll();
    }

    // Seulement les équipements à l'état « Disponible »
    public static function disponibles(): array
    {
        return Database::connexion()
            ->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
            ->fetchAll();
    }

    // Vrai si l'équipement existe et est disponible
    public static function estDisponible(int $id): bool
    {
        $equipement = self::trouver($id);
        return $equipement !== false && $equipement['etat'] === 'Disponible';
    }

    // Nombre d'équipements par état : ['Disponible' => 2, ...]
    public static function decompte(): array
    {
        // Tous les états commencent à 0, puis on met les vrais nombres
        $nombres = ['Disponible' => 0, 'En panne' => 0, 'Prêté' => 0];

        $lignes = Database::connexion()
            ->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat')
            ->fetchAll();
        foreach ($lignes as $ligne) {
            $nombres[$ligne['etat']] = $ligne['nombre'];
        }

        return $nombres;
    }
}
