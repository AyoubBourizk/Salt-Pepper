<?php

require_once __DIR__ . '/AppLogger.php';

set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(function ($e) {
    try {
        $logger = AppLogger::get();
        if ($logger) {
            $logger->error($e->getMessage(), [
                'type' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
        } else {
            error_log(get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        }
    } catch (Throwable $t) {
        // Fallback logging
        error_log("Logging failed: " . $t->getMessage());
        error_log("Original error: " . $e->getMessage());
    }

    http_response_code(500);

    $debug = filter_var($_ENV['APP_DEBUG'] ?? getenv('APP_DEBUG') ?: false, FILTER_VALIDATE_BOOLEAN);

    if ($debug) {
        echo "<div style='background: #fee; color: #900; padding: 20px; font-family: sans-serif; border: 1px solid #f99;'>";
        echo "<h1>Error: " . htmlspecialchars($e->getMessage()) . "</h1>";
        echo "<p><strong>File:</strong> " . htmlspecialchars($e->getFile()) . ":" . (int) $e->getLine() . "</p>";
        echo "<h3>Stack Trace:</h3><pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
        echo "</div>";
    } else {
        // Try to render a user-friendly error page
        if (function_exists('view')) {
            try {
                view('errors/500'); 
            } catch (Throwable $t) {
                echo "<h1>Internal Server Error</h1><p>Something went wrong.</p>";
            }
        } else {
            echo "<h1>Internal Server Error</h1><p>Something went wrong.</p>";
        }
    }
    exit();
});
