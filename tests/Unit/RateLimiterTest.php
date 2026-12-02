<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RateLimiter;

class RateLimiterTest extends TestCase
{
    public function testBlocksAfterMaxAttemptsAndClears(): void
    {
        $key = 'test_' . bin2hex(random_bytes(6));

        for ($i = 0; $i < 3; $i++) {
            $this->assertTrue(RateLimiter::attempt($key, 3, 60), "attempt $i should pass");
        }
        $this->assertFalse(RateLimiter::attempt($key, 3, 60), '4th attempt must be blocked');

        RateLimiter::clear($key);
        $this->assertTrue(RateLimiter::attempt($key, 3, 60), 'cleared key starts over');
        RateLimiter::clear($key);
    }

    public function testKeysAreIndependent(): void
    {
        $a = 'test_a_' . bin2hex(random_bytes(6));
        $b = 'test_b_' . bin2hex(random_bytes(6));

        $this->assertTrue(RateLimiter::attempt($a, 1, 60));
        $this->assertFalse(RateLimiter::attempt($a, 1, 60));
        $this->assertTrue(RateLimiter::attempt($b, 1, 60));

        RateLimiter::clear($a);
        RateLimiter::clear($b);
    }
}
