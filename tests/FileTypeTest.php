
<?php

use PHPUnit\Framework\TestCase;

class FileTypeTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        $this->root = dirname(__DIR__);
    }

    // TC01: File exist
    public function test_project_files_exist(): void
    {
        $files = [
            'index.php',
            'config.php',
            'phpunit.xml',
        ];

        foreach ($files as $file) {
            $this->assertFileExists(
                $this->root . DIRECTORY_SEPARATOR . $file,
                "File {$file} tidak ditemukan"
            );
        }
    }

    // TC02: Valid PHP syntax
    public function test_php_files_have_valid_syntax(): void
    {
        $files = [
            $this->root . '/index.php',
            $this->root . '/config.php',
        ];

        foreach ($files as $file) {
            $output = [];
            $exitCode = 0;

            exec(
                'php -l ' . escapeshellarg($file),
                $output,
                $exitCode
            );

            $this->assertSame(
                0,
                $exitCode,
                implode("\n", $output)
            );
        }
    }

    // TC03: API Key tidak boleh kosong
    public function test_api_key_is_not_empty(): void
    {
        $apiKey = getenv('API_KEY');

        $this->assertNotEmpty(
            $apiKey,
            'API_KEY belum diatur pada environment'
        );
    }

    // TC04: API response harus valid JSON
    public function test_api_response_is_valid_json(): void
    {
        $response = $this->getApiResponse();

        $json = json_decode($response);

        $this->assertNotNull(
            $json,
            'Response API bukan JSON valid'
        );

        $this->assertSame(
            JSON_ERROR_NONE,
            json_last_error(),
            'Terjadi kesalahan parsing JSON'
        );
    }

    // TC05: HTTP response harus 200
    public function test_api_response_status_is_200(): void
    {
        $this->getApiResponse();

        $this->assertSame(
            200,
            $this->getHttpStatus(),
            'HTTP response bukan 200 OK'
        );
    }

    private int $httpStatus = 0;

    private function getApiResponse(): string
    {
        $url = getenv('TEST_API_URL');

        $this->assertNotEmpty(
            $url,
            'TEST_API_URL belum diatur'
        );

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 10,
                'ignore_errors' => true,
            ],
        ]);

        $response = file_get_contents($url, false, $context);

        $this->httpStatus = 0;

        // Baca header yang dibuat oleh file_get_contents
        $headers = $http_response_header ?? [];

        foreach ($headers as $header) {
            if (preg_match('/^HTTP\/\S+\s+(\d+)/', $header, $matches)) {
                $this->httpStatus = (int) $matches[1];
            }
        }

        $this->assertNotFalse(
            $response,
            'Request API gagal'
        );

        return $response;
    }

    private function getHttpStatus(): int
    {
        return $this->httpStatus;
    }
}
