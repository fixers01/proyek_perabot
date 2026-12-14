<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WasmerStorageRouterTest extends TestCase
{
    public function test_nested_public_storage_path_serves_image_and_confirms_route(): void
    {
        Storage::fake('public');
        $imageContents = file_get_contents(public_path('images/favicon.jpeg'));
        $this->assertIsString($imageContents);
        Storage::disk('public')->put('perabot/fixture.jpg', $imageContents);

        $diagnosticResponse = $this->get(
            '/storage/perabot/fixture.jpg?diagnostic=1'
        );

        $diagnosticResponse->assertOk()
            ->assertHeader('X-Storage-Route', 'storage.public')
            ->assertJson([
                'route' => 'storage.public',
                'disk' => 'public',
                'path' => 'perabot/fixture.jpg',
                'file_exists' => true,
                'content_type' => 'image/jpeg',
            ]);

        $this->get('/storage/perabot/fixture.jpg')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('Content-Length', (string) strlen($imageContents))
            ->assertHeader('X-Storage-Route', 'storage.public')
            ->assertStreamedContent($imageContents);
    }

    public function test_missing_and_traversal_storage_paths_return_404(): void
    {
        Storage::fake('public');
        $storageRoot = dirname(Storage::disk('public')->path('fixture.txt'));
        $outsideFilename = 'secret-'.bin2hex(random_bytes(8)).'.txt';
        $outsideFile = dirname($storageRoot).DIRECTORY_SEPARATOR.$outsideFilename;
        $this->assertSame(6, file_put_contents($outsideFile, 'secret'));

        try {
            $this->get('/storage/perabot/missing.jpg')->assertNotFound();
            $this->get('/storage/%2e%2e/'.$outsideFilename)->assertNotFound();
        } finally {
            unlink($outsideFile);
        }
    }

    public function test_storage_url_serves_image_bytes_with_correct_headers(): void
    {
        $imageContents = file_get_contents(public_path('images/favicon.jpeg'));
        $this->assertIsString($imageContents);

        $this->withWasmerRouterServer(function (
            string $storageRoot,
            string $testDirectory,
            string $host,
            int $port
        ) use ($imageContents): void {
            $imageDirectory = $storageRoot.DIRECTORY_SEPARATOR.'perabot';
            $this->assertTrue(mkdir($imageDirectory, 0777, true));

            $imagePath = $imageDirectory.DIRECTORY_SEPARATOR.'fixture.jpg';
            $this->assertSame(
                strlen($imageContents),
                file_put_contents($imagePath, $imageContents)
            );

            $response = $this->sendGetRequest(
                $host,
                $port,
                '/storage/perabot/fixture.jpg'
            );

            $this->assertSame(200, $response['status']);
            $this->assertSame('image/jpeg', $response['headers']['content-type'] ?? null);
            $this->assertSame(
                (string) strlen($imageContents),
                $response['headers']['content-length'] ?? null
            );
            $this->assertSame($imageContents, $response['body']);

            $this->assertSame(200, $this->sendGetRequest($host, $port, '/login')['status']);
        });
    }

    public function test_packaged_storage_images_are_served_when_volume_has_no_copy(): void
    {
        $relativePath = 'perabot/00l3kePeLk3n0OzpaEYOUOCnYVwjynz2ZUbCSqfY.jpg';
        $imageContents = file_get_contents(
            base_path('storage/app/public/'.$relativePath)
        );
        $this->assertIsString($imageContents);

        $this->withWasmerRouterServer(function (
            string $storageRoot,
            string $testDirectory,
            string $host,
            int $port
        ) use ($relativePath, $imageContents): void {
            $response = $this->sendGetRequest(
                $host,
                $port,
                '/storage/'.$relativePath
            );

            $this->assertSame(200, $response['status']);
            $this->assertSame('image/jpeg', $response['headers']['content-type'] ?? null);
            $this->assertSame($imageContents, $response['body']);
        });
    }

    public function test_volume_images_take_precedence_over_packaged_storage_images(): void
    {
        $relativePath = 'perabot/00l3kePeLk3n0OzpaEYOUOCnYVwjynz2ZUbCSqfY.jpg';
        $uploadedImageContents = 'uploaded image in persistent volume';

        $this->withWasmerRouterServer(function (
            string $storageRoot,
            string $testDirectory,
            string $host,
            int $port
        ) use ($relativePath, $uploadedImageContents): void {
            $imagePath = $storageRoot.DIRECTORY_SEPARATOR.str_replace(
                '/',
                DIRECTORY_SEPARATOR,
                $relativePath
            );
            $imageDirectory = dirname($imagePath);
            $this->assertTrue(mkdir($imageDirectory, 0777, true));
            $this->assertSame(
                strlen($uploadedImageContents),
                file_put_contents($imagePath, $uploadedImageContents)
            );

            $response = $this->sendGetRequest(
                $host,
                $port,
                '/storage/'.$relativePath
            );

            $this->assertSame(200, $response['status']);
            $this->assertSame($uploadedImageContents, $response['body']);
        });
    }

    public function test_missing_and_outside_storage_files_return_404(): void
    {
        $this->withWasmerRouterServer(function (
            string $storageRoot,
            string $testDirectory,
            string $host,
            int $port
        ): void {
            $outsideFile = $testDirectory.DIRECTORY_SEPARATOR.'secret.txt';
            $this->assertSame(6, file_put_contents($outsideFile, 'secret'));

            $missingResponse = $this->sendGetRequest(
                $host,
                $port,
                '/storage/perabot/missing.jpg'
            );
            $traversalResponse = $this->sendGetRequest(
                $host,
                $port,
                '/storage/%2e%2e/secret.txt'
            );

            $this->assertSame(404, $missingResponse['status']);
            $this->assertSame('File not found', $missingResponse['body']);
            $this->assertSame(404, $traversalResponse['status']);
            $this->assertSame('File not found', $traversalResponse['body']);
        });
    }

    private function withWasmerRouterServer(callable $callback): void
    {
        $testDirectory = sys_get_temp_dir()
            .DIRECTORY_SEPARATOR
            .'wasmer-router-'
            .bin2hex(random_bytes(8));
        $storageRoot = $testDirectory.DIRECTORY_SEPARATOR.'public';

        if (! mkdir($storageRoot, 0777, true)) {
            self::fail('Could not create temporary storage directory.');
        }

        $serverSocket = stream_socket_server(
            'tcp://127.0.0.1:0',
            $errorCode,
            $errorMessage
        );

        if ($serverSocket === false) {
            File::deleteDirectory($testDirectory);
            self::fail("Could not reserve a local port: {$errorMessage} ({$errorCode}).");
        }

        $address = stream_socket_get_name($serverSocket, false);
        fclose($serverSocket);

        if ($address === false) {
            File::deleteDirectory($testDirectory);
            self::fail('Could not determine the reserved local port.');
        }

        $port = (int) substr($address, strrpos($address, ':') + 1);
        $environment = getenv();
        $environment = is_array($environment) ? $environment : [];
        $process = proc_open(
            [
                PHP_BINARY,
                ...$this->wasmerPhpServerArguments($port),
            ],
            [
                0 => ['pipe', 'r'],
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $pipes,
            base_path(),
            array_merge($environment, [
                'APP_ENV' => 'testing',
                'APP_DEBUG' => 'true',
                'APP_KEY' => (string) config('app.key'),
                'DB_CONNECTION' => 'sqlite',
                'DB_DATABASE' => ':memory:',
                'SESSION_DRIVER' => 'array',
                'CACHE_STORE' => 'array',
                'PUBLIC_FILESYSTEM_ROOT' => $storageRoot,
            ])
        );

        if (! is_resource($process)) {
            File::deleteDirectory($testDirectory);
            self::fail('Could not start the PHP built-in server.');
        }

        fclose($pipes[0]);
        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        try {
            $this->waitForServer($process, $pipes, $port);

            $callback($storageRoot, $testDirectory, '127.0.0.1', $port);
        } finally {
            proc_terminate($process, 9);

            foreach ([1, 2] as $pipeIndex) {
                if (is_resource($pipes[$pipeIndex])) {
                    fclose($pipes[$pipeIndex]);
                }
            }

            proc_close($process);

            File::deleteDirectory($testDirectory);
        }
    }

    /**
     * @param  resource  $process
     * @param  array<int, resource>  $pipes
     */
    private function waitForServer($process, array $pipes, int $port): void
    {
        for ($attempt = 0; $attempt < 50; $attempt++) {
            $socket = @stream_socket_client(
                "tcp://127.0.0.1:{$port}",
                $errorCode,
                $errorMessage,
                0.1
            );

            if ($socket !== false) {
                fclose($socket);

                return;
            }

            $status = proc_get_status($process);

            if (! $status['running']) {
                $processOutput = stream_get_contents($pipes[1]).stream_get_contents($pipes[2]);
                self::fail('The PHP built-in server exited: '.$processOutput);
            }

            usleep(100000);
        }

        self::fail('The PHP built-in server did not accept connections.');
    }

    /**
     * @return list<string>
     */
    private function wasmerPhpServerArguments(int $port): array
    {
        $manifest = file_get_contents(base_path('wasmer.toml'));
        $this->assertIsString($manifest);
        $this->assertSame(
            1,
            preg_match('/main-args\s*=\s*(\[[^\]]+\])/', $manifest, $matches)
        );

        $arguments = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame(
            ['-t', '/app/public', '-S', 'localhost:8080', '/app/wasmer-router.php'],
            $arguments
        );

        return [
            $arguments[0],
            public_path(),
            $arguments[2],
            '127.0.0.1:'.$port,
            base_path('wasmer-router.php'),
        ];
    }

    /**
     * @return array{status: int, headers: array<string, string>, body: string}
     */
    private function sendGetRequest(string $host, int $port, string $path): array
    {
        $errorCode = 0;
        $errorMessage = '';
        $socket = stream_socket_client(
            "tcp://{$host}:{$port}",
            $errorCode,
            $errorMessage,
            3
        );

        if ($socket === false) {
            self::fail("Could not connect to the local PHP server: {$errorMessage} ({$errorCode}).");
        }

        stream_set_timeout($socket, 3);
        $request = "GET {$path} HTTP/1.1\r\nHost: {$host}\r\nConnection: close\r\n\r\n";
        $this->assertSame(strlen($request), fwrite($socket, $request));
        $rawResponse = stream_get_contents($socket);
        fclose($socket);
        $this->assertIsString($rawResponse);

        $headerEnd = strpos($rawResponse, "\r\n\r\n");
        $this->assertNotFalse($headerEnd);

        $headerLines = explode("\r\n", substr($rawResponse, 0, $headerEnd));
        $this->assertSame(
            1,
            preg_match('/^HTTP\/\S+\s+(\d{3})/', $headerLines[0], $statusMatch)
        );

        $headers = [];

        foreach (array_slice($headerLines, 1) as $headerLine) {
            $separator = strpos($headerLine, ':');

            if ($separator !== false) {
                $headers[strtolower(trim(substr($headerLine, 0, $separator)))] = trim(
                    substr($headerLine, $separator + 1)
                );
            }
        }

        return [
            'status' => (int) $statusMatch[1],
            'headers' => $headers,
            'body' => substr($rawResponse, $headerEnd + 4),
        ];
    }
}
