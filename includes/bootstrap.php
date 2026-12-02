<?php
/**
 * Common bootstrap for every web entry point (index.php and the forum pages):
 * environment, database, session, helpers and error handling.
 */

require_once __DIR__ . '/autoload.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/error_handler.php';
