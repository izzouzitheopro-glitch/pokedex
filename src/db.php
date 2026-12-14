<?php
// Step 5: the connection to the database, shared by every PHP file.
// Levels: ★ easy, ★★ medium, ★★★ hard.

/**
 * ★ Returns the PDO connection, created once and then reused.
 * The settings (host, port, dbname, user, password) are in config.php.
 */
function getDb(): PDO
{
    // TODO ★ Instructions: step 5 page, section « La connexion ».
    throw new RuntimeException('Étape 5 : la connexion PDO est à écrire dans src/db.php (fonction getDb).');
}
