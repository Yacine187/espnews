<?php

namespace Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $connection = null;

    // Paramètres de connexion
    private const DB_HOST = 'localhost';
    private const DB_USER = 'mglsi_user';
    private const DB_PASS = 'passer';
    private const DB_NAME = 'mglsi_news';
    private const DB_CHARSET = 'utf8mb4';

    /**
     * Obtient la connexion PDO (singleton)
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            try {
                $dsn = sprintf(
                    'mysql:host=%s;dbname=%s;charset=%s',
                    self::DB_HOST,
                    self::DB_NAME,
                    self::DB_CHARSET
                );

                self::$connection = new PDO(
                    $dsn,
                    self::DB_USER,
                    self::DB_PASS,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $e) {
                die('Erreur de connexion à la base de données: ' . $e->getMessage());
            }
        }

        return self::$connection;
    }

    /**
     * Ferme la connexion
     */
    public static function closeConnection(): void
    {
        self::$connection = null;
    }
}