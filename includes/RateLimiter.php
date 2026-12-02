<?php

/**
 * Simple fixed-window rate limiter stored on disk (storage/ratelimit), so it
 * cannot be bypassed by dropping the session cookie.
 */
class RateLimiter {
    private static function file(string $key): string {
        $dir = __DIR__ . '/../storage/ratelimit';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir . '/' . hash('sha256', $key) . '.json';
    }

    /**
     * Count one attempt for $key.
     * @return bool true if allowed, false if the limit is reached
     */
    public static function attempt(string $key, int $maxAttempts = 5, int $decaySeconds = 60): bool {
        $file = self::file($key);
        $now = time();

        $fp = fopen($file, 'c+');
        if ($fp === false) {
            return true; // fail open rather than locking everybody out
        }
        flock($fp, LOCK_EX);

        $data = json_decode(stream_get_contents($fp) ?: '', true);
        if (!is_array($data) || ($data['reset_at'] ?? 0) < $now) {
            $data = ['attempts' => 0, 'reset_at' => $now + $decaySeconds];
        }

        $allowed = $data['attempts'] < $maxAttempts;
        if ($allowed) {
            $data['attempts']++;
        }

        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode($data));
        flock($fp, LOCK_UN);
        fclose($fp);

        return $allowed;
    }

    public static function clear(string $key): void {
        $file = self::file($key);
        if (is_file($file)) {
            unlink($file);
        }
    }

    public static function clientIp(): string {
        return $_SERVER['REMOTE_ADDR'] ?? 'cli';
    }
}
