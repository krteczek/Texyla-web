<?php

declare(strict_types=1);

/**
 * Zkopíruje veřejné assety knihovny z vendor/ do public/assets/texyla.
 *
 * vendor/ není veřejně dostupný, takže se texyla.js, témata a logo musí
 * do docrootu publikovat. Skript je idempotentní a pouští se po
 * composer install/update.
 */

$root = dirname(__DIR__);
$source = $root . '/vendor/texyla/texyla/Texyla';
$target = $root . '/public/assets/texyla';

if (!is_dir($source)) {
    fwrite(STDERR, "Chybí knihovna: {$source}. Spusť composer install.\n");
    exit(1);
}

/** Rekurzivně zkopíruje adresář. */
function copyTree(string $from, string $to): void
{
    if (!is_dir($to) && !mkdir($to, 0777, true) && !is_dir($to)) {
        throw new RuntimeException("Nejde vytvořit adresář: {$to}");
    }

    foreach (scandir($from) ?: [] as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }

        $sourcePath = $from . '/' . $item;
        $targetPath = $to . '/' . $item;

        if (is_dir($sourcePath)) {
            copyTree($sourcePath, $targetPath);
        } elseif (!copy($sourcePath, $targetPath)) {
            throw new RuntimeException("Nejde zkopírovat: {$sourcePath}");
        }
    }
}

if (is_dir($target)) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($target, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST,
    );

    foreach ($iterator as $entry) {
        if ($entry->isDir()) {
            rmdir($entry->getPathname());
        } else {
            unlink($entry->getPathname());
        }
    }
}

copy($source . '/Js/texyla.js', $target . '/texyla.js');
copyTree($source . '/themes', $target . '/themes');
copy($source . '/texyla.png', $target . '/texyla.png');

printf("Assety publikovány do %s\n", $target);
