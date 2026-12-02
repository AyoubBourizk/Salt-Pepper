<?php
/**
 * Front controller: every request that is not an existing file lands here.
 */

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/Router.php';

require_once __DIR__ . '/routes.php';

$router->dispatch();
