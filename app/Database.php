<?php
declare(strict_types=1);

/**
 * Shared PDO MySQL connection singleton (UTF8MB4, prepared statements enforced).
 */
final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $host = Env::get('DB_HOST', '127.0.0.1');
        $port = Env::get('DB_PORT', '3306');
        $name = Env::get('DB_NAME', 'chachatheambassadorsafaris_db');
        $user = Env::get('DB_USER', 'root');
        $pass = Env::get('DB_PASS', '');

        $hosts = array_unique([$host, $host === '127.0.0.1' ? 'localhost' : '127.0.0.1']);
        $opts = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 2,
        ];

        $lastEx = null;
        foreach ($hosts as $tryHost) {
            try {
                $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $tryHost, $port, $name);
                self::$pdo = new PDO($dsn, $user, $pass, $opts);
                return self::$pdo;
            } catch (PDOException $ex) {
                $lastEx = $ex;
            }
        }

        throw $lastEx;
    }
}
