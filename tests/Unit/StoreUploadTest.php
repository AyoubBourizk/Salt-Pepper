<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * storeUpload() must judge files by their real content, never by the
 * client-supplied name or MIME type.
 */
class StoreUploadTest extends TestCase
{
    private string $dir;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/spc_upload_' . bin2hex(random_bytes(4));
    }

    protected function tearDown(): void
    {
        foreach (glob($this->dir . '/*') ?: [] as $f) {
            unlink($f);
        }
        if (is_dir($this->dir)) {
            rmdir($this->dir);
        }
    }

    private function fakeUpload(string $content, string $clientName, string $clientType): array
    {
        $tmp = tempnam(sys_get_temp_dir(), 'up');
        file_put_contents($tmp, $content);
        return [
            'name' => $clientName,
            'type' => $clientType,
            'tmp_name' => $tmp,
            'error' => UPLOAD_ERR_OK,
            'size' => strlen($content),
        ];
    }

    private function png(): string
    {
        // 1x1 transparent PNG
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
    }

    public function testValidImageIsStoredUnderRandomName(): void
    {
        $file = $this->fakeUpload($this->png(), 'photo.png', 'image/png');

        $name = storeUpload($file, IMAGE_MIME_TYPES, $this->dir);

        $this->assertMatchesRegularExpression('/^[a-f0-9]{32}\.png$/', $name);
        $this->assertFileExists($this->dir . '/' . $name);
    }

    public function testPhpDisguisedAsImageIsRejected(): void
    {
        $file = $this->fakeUpload("<?php echo 'not an image'; ?>", 'shell.php', 'image/png');

        $this->expectException(RuntimeException::class);
        storeUpload($file, IMAGE_MIME_TYPES, $this->dir);
    }

    public function testExtensionComesFromContentNotFromClientName(): void
    {
        $file = $this->fakeUpload($this->png(), 'avatar.php', 'application/x-php');

        $name = storeUpload($file, IMAGE_MIME_TYPES, $this->dir);

        $this->assertStringEndsWith('.png', $name);
    }

    public function testTooLargeFileIsRejected(): void
    {
        $file = $this->fakeUpload($this->png(), 'a.png', 'image/png');

        $this->expectException(RuntimeException::class);
        storeUpload($file, IMAGE_MIME_TYPES, $this->dir, 10);
    }

    public function testUploadErrorIsRejected(): void
    {
        $this->expectException(RuntimeException::class);
        storeUpload(['error' => UPLOAD_ERR_NO_FILE, 'size' => 0, 'tmp_name' => ''], IMAGE_MIME_TYPES, $this->dir);
    }
}
