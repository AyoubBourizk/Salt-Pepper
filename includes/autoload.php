<?php

// 1. Load Composer Autoloader if available
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// 2. Load Environment Variables
if (file_exists(__DIR__ . '/../.env')) {
    if (class_exists('Dotenv\Dotenv')) {
        // "Unsafe" = also calls putenv(), because config files read values with getenv()
        $dotenv = Dotenv\Dotenv::createUnsafeImmutable(__DIR__ . '/../');
        $dotenv->safeLoad();
    } else {
        // Fallback: Manual parsing if Composer dependencies aren't installed yet
        $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) { continue; }
            $parts = explode('=', $line, 2);
            if (count($parts) === 2) {
                $key = trim($parts[0]);
                $val = trim($parts[1]);
                // strip optional surrounding quotes
                if (strlen($val) >= 2 && ($val[0] === '"' || $val[0] === "'") && substr($val, -1) === $val[0]) {
                    $val = substr($val, 1, -1);
                }
                if (getenv($key) !== false) {
                    continue; // real environment variables win
                }
                putenv("$key=$val");
                $_ENV[$key] = $val;
                $_SERVER[$key] = $val;
            }
        }
    }
}

require_once __DIR__ . '/../config/database.php';

/**
 * Autoloader for classes (Legacy/Custom)
 * This handles loading classes from 'models/' if they are not caught by Composer
 */
spl_autoload_register(function ($className) {
    // Convert namespace to path if needed, or just handle simple class names
    $className = str_replace('\\', '/', $className);
    
    // Check standard locations
    $paths = [
        __DIR__ . '/../models/' . $className . '.php',
        __DIR__ . '/../controllers/' . $className . '.php',
        __DIR__ . '/../includes/' . $className . '.php'
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
