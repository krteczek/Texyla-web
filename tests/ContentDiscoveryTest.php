<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ContentDiscoveryTest extends TestCase
{
    private string $packageRoot;

    protected function setUp(): void
    {
        $this->packageRoot = sys_get_temp_dir()
            . '/texyla-content-discovery-'
            . bin2hex(random_bytes(8));

        mkdir($this->packageRoot, 0777, true);
    }

    protected function tearDown(): void
    {
        if (!is_dir($this->packageRoot)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(
                $this->packageRoot,
                FilesystemIterator::SKIP_DOTS,
            ),
            RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($iterator as $item) {
            if ($item->isDir()) {
                rmdir($item->getPathname());
            } else {
                unlink($item->getPathname());
            }
        }

        rmdir($this->packageRoot);
    }

    public function testDiscoversDocumentationPages(): void
    {
        $this->createFile('Texyla/doc/cs/security.md');
        $this->createFile('Texyla/doc/cs/api.md');
        $this->createFile('Texyla/doc/cs/configuration.md');
        $this->createFile('Texyla/doc/cs/README.md');

        $discovery = new ContentDiscovery($this->packageRoot);

        self::assertSame(
            [
                'cs' => [
                    'documentation' => [
                        'api',
                        'configuration',
                        'security',
                    ],
                    'changelog' => false,
                ],
            ],
            $discovery->discover(),
        );
    }

    public function testIgnoresInvalidDocumentationSlugs(): void
    {
        $this->createFile('Texyla/doc/cs/valid-page.md');
        $this->createFile('Texyla/doc/cs/Invalid.md');
        $this->createFile('Texyla/doc/cs/invalid_page.md');
        $this->createFile('Texyla/doc/cs/-invalid.md');
        $this->createFile('Texyla/doc/cs/README.md');

        $discovery = new ContentDiscovery($this->packageRoot);

        self::assertSame(
            [
                'cs' => [
                    'documentation' => ['valid-page'],
                    'changelog' => false,
                ],
            ],
            $discovery->discover(),
        );
    }

    public function testDiscoversChangelogs(): void
    {
        $this->createFile('CHANGELOG.en.md');
        $this->createFile('CHANGELOG.cs.md');
        $this->createFile('CHANGELOG.de-at.md');
        $this->createFile('CHANGELOG.invalid_code.md');

        $discovery = new ContentDiscovery($this->packageRoot);

        self::assertSame(
            [
                'cs' => [
                    'documentation' => [],
                    'changelog' => true,
                ],
                'de-at' => [
                    'documentation' => [],
                    'changelog' => true,
                ],
                'en' => [
                    'documentation' => [],
                    'changelog' => true,
                ],
            ],
            $discovery->discover(),
        );
    }

    public function testCombinesDocumentationAndChangelogs(): void
    {
        $this->createFile('Texyla/doc/cs/api.md');
        $this->createFile('Texyla/doc/cs/security.md');

        $this->createFile('Texyla/doc/en/editor.md');

        $this->createFile('CHANGELOG.cs.md');
        $this->createFile('CHANGELOG.de.md');

        $discovery = new ContentDiscovery($this->packageRoot);

        self::assertSame(
            [
                'cs' => [
                    'documentation' => [
                        'api',
                        'security',
                    ],
                    'changelog' => true,
                ],
                'de' => [
                    'documentation' => [],
                    'changelog' => true,
                ],
                'en' => [
                    'documentation' => ['editor'],
                    'changelog' => false,
                ],
            ],
            $discovery->discover(),
        );
    }

    public function testIgnoresInvalidLanguageDirectories(): void
    {
        $this->createFile('Texyla/doc/cs/api.md');
        $this->createFile('Texyla/doc/EN/api.md');
        $this->createFile('Texyla/doc/en_US/api.md');
        $this->createFile('Texyla/doc/c/api.md');
        $this->createFile('Texyla/doc/123/api.md');

        $discovery = new ContentDiscovery($this->packageRoot);

        self::assertSame(
            [
                'cs' => [
                    'documentation' => ['api'],
                    'changelog' => false,
                ],
            ],
            $discovery->discover(),
        );
    }

    public function testReturnsEmptyResultWhenContentIsMissing(): void
    {
        $discovery = new ContentDiscovery($this->packageRoot);

        self::assertSame([], $discovery->discover());
    }

    private function createFile(string $relativePath): void
    {
        $path = $this->packageRoot . '/' . $relativePath;
        $directory = dirname($path);

        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        file_put_contents($path, '');
    }
}
