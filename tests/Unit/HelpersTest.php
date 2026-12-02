<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class HelpersTest extends TestCase
{
    public function testIsValidDate(): void
    {
        $this->assertTrue(isValidDate('2023-01-01'));
        $this->assertFalse(isValidDate('2023-02-30'));
        $this->assertFalse(isValidDate('not-a-date'));
    }

    public function testIsValidTime(): void
    {
        $this->assertTrue(isValidTime('12:00'));
        $this->assertTrue(isValidTime('00:00'));
        $this->assertTrue(isValidTime('23:59'));
        $this->assertFalse(isValidTime('24:00'));
        $this->assertFalse(isValidTime('12:60'));
        $this->assertFalse(isValidTime('abc'));
    }

    public function testEscapeNeutralisesHtml(): void
    {
        $this->assertSame('&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', e('<script>alert("x")</script>'));
        $this->assertSame('l&#039;avis', e("l'avis"));
        $this->assertSame('', e(null));
        $this->assertSame('42', e(42));
    }

    public function testUrlUsesBasePathFromAppUrl(): void
    {
        // APP_URL=http://localhost/php is set in phpunit.xml
        $this->assertSame('/php', basePath());
        $this->assertSame('/php/dashboard/patient', url('/dashboard/patient'));
        $this->assertSame('/php/login', url('login'));
    }

    public function testAssetHandlesLegacyAndRelativePaths(): void
    {
        $this->assertSame('/php/uploads/avatars/a.png', asset('uploads/avatars/a.png'));
        $this->assertSame('/php/uploads/avatars/a.png', asset('/php/uploads/avatars/a.png'));
        $this->assertSame('https://cdn.example.com/a.png', asset('https://cdn.example.com/a.png'));
        $this->assertSame('', asset(null));
    }

    /**
     * @dataProvider redirectTargets
     */
    public function testRedirectOnlyAcceptsInternalPaths(string $target, bool $expected): void
    {
        $this->assertSame($expected, isSafeRedirectPath($target));
    }

    public static function redirectTargets(): array
    {
        return [
            'relative path'        => ['/dashboard/patient', true],
            'path with query'      => ['/rendezvous/new?specialite=Cardiologie', true],
            'legacy file'          => ['index.php', true],
            'absolute http'        => ['http://evil.example', false],
            'absolute https'       => ['https://evil.example/login', false],
            'protocol relative'    => ['//evil.example', false],
            'javascript scheme'    => ['javascript:alert(1)', false],
            'backslash trick'      => ['/\\evil.example', false],
            'header injection'     => ["/ok\r\nSet-Cookie: x=1", false],
            'empty'                => ['', false],
        ];
    }

    public function testCsrfTokenIsStableAndVerified(): void
    {
        $_SESSION = [];
        $token = csrfToken();

        $this->assertSame(64, strlen($token));
        $this->assertSame($token, csrfToken(), 'token must stay the same within a session');
        $this->assertTrue(verifyCSRFToken($token));
        $this->assertTrue(verifyCSRFToken($token), 'token must remain valid for other tabs');
        $this->assertFalse(verifyCSRFToken('wrong'));
        $this->assertFalse(verifyCSRFToken(null));
        $this->assertStringContainsString($token, csrfField());
    }

    public function testPasswordPolicy(): void
    {
        $this->assertTrue(isValidPassword('Secret123'));
        $this->assertFalse(isValidPassword('short1A'));
        $this->assertFalse(isValidPassword('alllowercase1'));
        $this->assertFalse(isValidPassword('ALLUPPERCASE1'));
        $this->assertFalse(isValidPassword('NoDigitsHere'));
    }
}
