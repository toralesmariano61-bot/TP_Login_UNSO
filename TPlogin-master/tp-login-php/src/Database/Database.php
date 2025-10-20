<?php
namespace App\Database;
use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $cfg = self::getConfig();
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $cfg['host'], $cfg['port'], $cfg['dbname']);
            try {
                $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
                self::$instance = $pdo;
            } catch (PDOException $e) {
                // For a TP, mostrar mensaje simple. En producción, no mostrar errores detallados.
                throw new \RuntimeException('DB connection failed: ' . $e->getMessage());
            }
        }
        return self::$instance;
    }

    private static function getConfig(): array
    {
        $envPath = __DIR__ . '/../../.env';
        $defaults = [
            'host' => getenv('DB_HOST') ?: '127.0.0.1',
            'port' => getenv('DB_PORT') ?: '3306',
            'dbname' => getenv('DB_NAME') ?: 'tp_login',
            'user' => getenv('DB_USER') ?: 'root',
            'pass' => getenv('DB_PASS') ?: '',
        ];
        // If .env file present, parse simple KEY=VALUE lines
        if (file_exists($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) continue;
                if (!str_contains($line, '=')) continue;
                [$k, $v] = explode('=', $line, 2);
                $k = trim($k); $v = trim($v);
                switch ($k) {
                    case 'DB_HOST': $defaults['host'] = $v; break;
                    case 'DB_PORT': $defaults['port'] = $v; break;
                    case 'DB_NAME': $defaults['dbname'] = $v; break;
                    case 'DB_USER': $defaults['user'] = $v; break;
                    case 'DB_PASS': $defaults['pass'] = $v; break;
                }
            }
        }
        return $defaults;
    }
}
