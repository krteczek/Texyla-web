<?php

declare(strict_types=1);

/**
 * Vygeneruje statickou dokumentaci a changelog z Markdownu v nainstalovaném balíčku.
 *
 * Vyžaduje PHP 8.4+. Pouští se po `composer update texyla/texyla`:
 *
 *   php8.4 bin/build-docs.php
 */

if (PHP_VERSION_ID < 80400) {
    fwrite(STDERR, "Generování dokumentace vyžaduje PHP 8.4+ (texy/markdown).\n");
    exit(1);
}

$root = dirname(__DIR__);

require $root . '/vendor/autoload.php';
require $root . '/src/ContentDiscovery.php';
require $root . '/src/content.php';
require $root . '/src/layout.php';
require $root . '/src/docs.php';

try {
    $discovered = (new ContentDiscovery($root . '/vendor/texyla/texyla'))->discover();
    $docs = build_docs($root, $discovered);
    $changelog = build_changelog($root, $discovered);
} catch (Throwable $error) {
    fwrite(STDERR, 'Chyba: ' . $error->getMessage() . "\n");
    exit(1);
}

printf("Dokumentace: %d stránek, changelog: %d stránek.\n", $docs, $changelog);