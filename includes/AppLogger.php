<?php

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Formatter\JsonFormatter;

class AppLogger {
    private static $logger;

    /**
     * @return Logger|null null when Monolog is not installed (composer install not run)
     */
    public static function get() {
        if (!class_exists(Logger::class)) {
            return null;
        }
        if (!self::$logger) {
            self::$logger = new Logger('app');
            
            $logPath = __DIR__ . '/../logs/app.json';
            
            // Check if directory exists
            if (!is_dir(dirname($logPath))) {
                mkdir(dirname($logPath), 0755, true);
            }

            try {
                $handler = new StreamHandler($logPath, Logger::DEBUG);
                $handler->setFormatter(new JsonFormatter());
                self::$logger->pushHandler($handler);
            } catch (Exception $e) {
                // Fallback if Monolog fails (e.g. not installed)
                // Just do nothing or use error_log
            }
        }
        return self::$logger;
    }
}
