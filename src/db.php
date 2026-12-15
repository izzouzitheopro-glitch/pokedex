<?php
// Étape 5 : la connexion à la base de données, partagée par tous les fichiers PHP.

/**
 * ★ getDb : la connexion PDO à la base, ouverte une seule fois puis réutilisée.
 *
 * Reçoit : rien. Les réglages sont dans config.php.
 * Renvoie : un objet PDO, connecté à la base pokedex.
 * Règles :
 *   - DSN avec host, port, dbname et charset=utf8mb4 ;
 *   - ERRMODE_EXCEPTION et FETCH_ASSOC ;
 *   - la connexion s'ouvre une seule fois (variable static).
 */
function getDb(): PDO
{
    // static : la variable survit entre deux appels, donc la connexion ne s'ouvre qu'une fois.
    static $pdo = null;

    if ($pdo === null) {
        $config = require __DIR__ . '/../config.php';

        // TODO 1 ★ : complète l'adresse de connexion (le DSN).
        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset=utf8mb4";

        $pdo = new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    return $pdo;
}