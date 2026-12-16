<?php
function db(): PDO
{
    static $pdo = null;                              // одне підключення на запит
    if ($pdo === null) {
        $host = getenv('DB_HOST') ?: '127.0.0.1';    // з .env через docker compose
        $name = getenv('DB_NAME') ?: 'university';
        $user = getenv('DB_USER') ?: 'denisAdmin';
        $pass = getenv('DB_PASS') ?: 'userpass';
 
        $pdo = new PDO(
            "mysql:host=$host;dbname=$name;charset=utf8mb4",   // DSN
            $user, $pass,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // помилки -> винятки
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // рядки як масиви
                PDO::ATTR_EMULATE_PREPARES   => false,                  // справжні prepared
            ]
        );
    }
    return $pdo;
}
