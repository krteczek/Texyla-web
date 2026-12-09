<?php

declare(strict_types=1);

/**
 * Objevuje dostupné jazykové verze dokumentace a changelogu.
 */
final class ContentDiscovery
{
    private const LANGUAGE_PATTERN = '/^[a-z]{2,3}(?:-[a-z0-9]{2,8})*$/';

    public function __construct(
        private readonly string $packageRoot,
    ) {
    }

    /**
     * Vrátí dostupný obsah rozdělený podle jazyků.
     *
     * @return array<string, array{
     *     documentation: list<string>,
     *     changelog: bool
     * }>
     */
    public function discover(): array
    {
        $languages = [];

        foreach ($this->discoverDocumentation() as $language => $pages) {
            $languages[$language] = [
                'documentation' => $pages,
                'changelog' => false,
            ];
        }

        foreach ($this->discoverChangelogs() as $language) {
            $languages[$language] ??= [
                'documentation' => [],
                'changelog' => false,
            ];

            $languages[$language]['changelog'] = true;
        }

        ksort($languages);

        return $languages;
    }

    /**
     * @return array<string, list<string>>
     */
    private function discoverDocumentation(): array
    {
        $directory = $this->packageRoot . '/Texyla/doc';

        if (!is_dir($directory)) {
            return [];
        }

        $languages = [];

        foreach (new DirectoryIterator($directory) as $entry) {
            if (!$entry->isDir() || $entry->isDot()) {
                continue;
            }

            $language = $entry->getFilename();

            if (!$this->isValidLanguage($language)) {
                continue;
            }

            $pages = [];

            foreach (new DirectoryIterator($entry->getPathname()) as $file) {
                if (!$file->isFile() || $file->getExtension() !== 'md') {
                    continue;
                }

                $slug = $file->getBasename('.md');

                // README.md je rozcestník, nikoli stránka dokumentace.
                if ($slug === 'README') {
                    continue;
                }

                if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
                    continue;
                }

                $pages[] = $slug;
            }

            sort($pages);

            if ($pages !== []) {
                $languages[$language] = $pages;
            }
        }

        return $languages;
    }

    /**
     * @return list<string>
     */
    private function discoverChangelogs(): array
    {
        $files = glob($this->packageRoot . '/CHANGELOG.*.md');

        if ($files === false) {
            return [];
        }

        $languages = [];

        foreach ($files as $file) {
            $filename = basename($file);

            if (preg_match('/^CHANGELOG\.([a-z]{2,3}(?:-[a-z0-9]{2,8})*)\.md$/', $filename, $matches) !== 1) {
                continue;
            }

            $language = $matches[1];

            if ($this->isValidLanguage($language)) {
                $languages[] = $language;
            }
        }

        $languages = array_values(array_unique($languages));
        sort($languages);

        return $languages;
    }

    private function isValidLanguage(string $language): bool
    {
        return preg_match(self::LANGUAGE_PATTERN, $language) === 1;
    }
}
