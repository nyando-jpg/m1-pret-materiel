<?php
namespace App\Core;

use PDO;

class Database
{
    private static ?PDO $pdo = null;

    // La connexion est ouverte au premier appel, puis réutilisée
    public static function connexion(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO('sqlite:' . DB_FILE);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
        }

        return self::$pdo;
    }

    // Ferme la connexion (Windows refuse de supprimer une base encore ouverte)
    public static function fermer(): void
    {
        self::$pdo = null;
    }
}
