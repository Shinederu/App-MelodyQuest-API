<?php

require_once __DIR__ . '/../config/database.php';

class DatabaseService
{
    private static ?PDO $pdo = null;

    public static function getInstance(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $base = dirname(__DIR__, 2);
        require_once (is_dir($base . '/core') ? $base . '/core' : $base . '/Module-ShinedeCore-PHP')
            . '/database/ShinedeDatabase.php';
        self::$pdo = \ShinedeDatabase::connect('legacy', [
            'DB_TYPE' => DB_TYPE, 'DB_HOST' => DB_HOST, 'DB_PORT' => DB_PORT, 'DB_NAME' => DB_NAME,
            'DB_USER' => DB_USER, 'DB_PASS' => DB_PASS,
        ] + $_ENV);
        return self::$pdo;
    }
}
