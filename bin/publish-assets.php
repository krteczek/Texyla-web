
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

$requiredFiles = [
    $source . '/Js/texyla.js',
    $source . '/texyla.png',
];

foreach ($requiredFiles as $file) {
    if (!is_file($file)) {
        throw new RuntimeException("Chybí zdrojový soubor: {$file}");
    }
}

if (!is_dir($source . '/themes')) {
    throw new RuntimeException("Chybí adresář témat: {$source}/themes");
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

/** Zkopíruje soubor a při chybě vyhodí výjimku. */
function copyFile(string $from, string $to): void
{
    if (!copy($from, $to)) {
        throw new RuntimeException("Nejde zkopírovat: {$from}");
    }
}

// Cílový adresář musí existovat ještě před kopírováním jednotlivých souborů.
if (!is_dir($target) && !mkdir($target, 0777, true) && !is_dir($target)) {
    throw new RuntimeException("Nejde vytvořit adresář: {$target}");
}

// Odstranění předchozí publikované verze.
if (is_dir($target)) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($target, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST,
    );

    foreach ($iterator as $entry) {
        if ($entry->isDir()) {
            if (!rmdir($entry->getPathname())) {
                throw new RuntimeException("Nejde odstranit adresář: {$entry->getPathname()}");
            }
        } elseif (!unlink($entry->getPathname())) {
            throw new RuntimeException("Nejde odstranit soubor: {$entry->getPathname()}");
        }
    }
}

copyFile($source . '/Js/texyla.js', $target . '/texyla.js');
copyTree($source . '/themes', $target . '/themes');
copyFile($source . '/texyla.png', $target . '/texyla.png');

printf("Assety úspěšně publikovány do %s\n", $target);
