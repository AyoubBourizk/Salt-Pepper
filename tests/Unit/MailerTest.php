<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class MailerTest extends TestCase
{
    private string $errorLog;
    private string|false $previousLog;

    protected function setUp(): void
    {
        // Keep the mailer's error_log() lines out of the test output
        $this->errorLog = tempnam(sys_get_temp_dir(), 'mail');
        $this->previousLog = ini_set('error_log', $this->errorLog);
    }

    protected function tearDown(): void
    {
        foreach (['SMTP_HOST', 'SMTP_PORT', 'SMTP_ENCRYPTION'] as $key) {
            putenv($key);
            unset($_ENV[$key]);
        }
        ini_set('error_log', (string) $this->previousLog);
        @unlink($this->errorLog);
    }

    public function testInvalidRecipientIsRejected(): void
    {
        $this->assertFalse(sendMail('not-an-address', 'Sujet', 'Corps'));
        $this->assertFalse(sendMail("victim@example.com\r\nBcc: x@example.com", 'Sujet', 'Corps'));
    }

    public function testUnreachableSmtpServerReturnsFalseWithoutLeakingTheBody(): void
    {
        putenv('SMTP_HOST=127.0.0.1');
        putenv('SMTP_PORT=1');
        putenv('SMTP_ENCRYPTION=none');

        $this->assertFalse(sendMail('patient@example.com', 'Code', 'Code de vérification : 123456'));

        $log = (string) file_get_contents($this->errorLog);
        $this->assertStringContainsString('SMTP error', $log);
        $this->assertStringNotContainsString('123456', $log);
    }

    public function testSettingFallsBackToDefault(): void
    {
        putenv('SMTP_PORT');
        unset($_ENV['SMTP_PORT']);
        $this->assertSame('587', mailSetting('SMTP_PORT', '587'));
    }
}
