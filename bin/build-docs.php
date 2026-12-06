<?php

declare(strict_types=1);

/**
 * Vygeneruje statickou dokumentaci z Markdownu v nainstalovaném balíčku.
 *
 * Vyžaduje PHP 8.4+ (stejně jako texy/markdown). Pouští se po
 * `composer update texyla/texyla`:
 *
 *   php8.4 bin/build-docs.php
 */

if (PHP_VERSION_ID < 80400) {
    fwrite(STDERR, "Generování dokumentace vyžaduje PHP 8.4+ (texy/markdown).\n");
    exit(1);
}

$root = dirname(__DIR__);

require $root . '/vendor/autoload.php';
require $root . '/src/layout.php';
require $root . '/src/docs.php';

try {
    $count = build_docs($root);
} catch (Throwable $error) {
    fwrite(STDERR, 'Chyba: ' . $error->getMessage() . "\n");
    exit(1);
}

printf("Dokumentace vygenerována: %d stránek.\n", $count);
