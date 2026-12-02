<?php
/**
 * PHPUnit bootstrap: Composer autoloader + the pure helper functions.
 * Unit tests never open a database connection.
 */

require_once __DIR__ . '/../vendor/autoload.php';

$_SESSION = [];

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';        // validators (no DB access at load time)
require_once __DIR__ . '/../includes/RateLimiter.php';
