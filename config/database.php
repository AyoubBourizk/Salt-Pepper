<?php
/**
 * Configuration de la base de données
 * Portail Médical - Gestion des Rendez-vous
 */

if (!defined('DB_HOST')) {
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
}

if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('DB_NAME') ?: 'portail_medical');
}

if (!defined('DB_USER')) {
    define('DB_USER', getenv('DB_USER') ?: 'root');
}

if (!defined('DB_PASS')) {
    define('DB_PASS', getenv('DB_PASS') ?: '');
}

if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');
}

if (!class_exists('Database')) {
    class Database {
        private static ?Database $instance = null;
        private PDO $connection;

        private function __construct() {
            try {
                $this->connection = new PDO(
                    sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET),
                    DB_USER,
                    DB_PASS,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $e) {
                error_log('Database connection failed: ' . $e->getMessage());
                http_response_code(503);
                exit(PHP_SAPI === 'cli'
                    ? 'Database connection failed: ' . $e->getMessage() . PHP_EOL
                    : 'Service temporairement indisponible. Veuillez réessayer plus tard.');
            }
        }

        public static function getInstance(): Database {
            if (self::$instance === null) {
                self::$instance = new self();
            }

            return self::$instance;
        }

        public function getConnection(): PDO {
            return $this->connection;
        }
    }
}

function getDBConnection(): PDO {
    return Database::getInstance()->getConnection();
}
