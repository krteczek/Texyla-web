<?php

declare(strict_types=1);

/**
 * Jednoduchá kontrola webu bez testovacího frameworku:
 *
 *   composer check
 *
 * Hlídá syntaxi PHP souborů, paritu klíčů textů úvodní stránky cs/en
 * (klíče a počty položek, ne hodnoty) a tvar registru DOCS.
 */

$root = dirname(__DIR__);
$errors = [];

// Syntaxe: src/, bin/ a vstupní stránky v public/.
$phpFiles = array_merge(
    glob($root . '/src/*.php') ?: [],
    glob($root . '/bin/*.php') ?: [],
    [$root . '/public/index.php', $root . '/public/en/index.php'],
);

foreach ($phpFiles as $file) {
    $output = [];
    $exitCode = 0;
    exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($file) . ' 2>&1', $output, $exitCode);

    if ($exitCode !== 0) {
        $errors[] = 'Syntaxe ' . str_replace($root . '/', '', $file) . ': ' . implode(' ', $output);
    }
}

require $root . '/src/layout.php';
require $root . '/src/landing.php';

/**
 * Porovná strukturu dvou polí: klíče a počty položek, rekurzivně.
 *
 * @return list<string> cesty, kde se struktury liší
 */
function structure_diff(array $a, array $b, string $path = ''): array
{
    $diffs = [];

    foreach (array_keys($a + $b) as $key) {
        $here = $path === '' ? (string) $key : $path . '.' . $key;

        if (!array_key_exists($key, $a) || !array_key_exists($key, $b)) {
            $diffs[] = $here;
            continue;
        }

        if (is_array($a[$key]) && is_array($b[$key])) {
            $diffs = array_merge($diffs, structure_diff($a[$key], $b[$key], $here));
        } elseif (is_array($a[$key]) !== is_array($b[$key])) {
            $diffs[] = $here;
        }
    }

    return $diffs;
}

foreach (structure_diff(landing_texts('cs'), landing_texts('en')) as $path) {
    $errors[] = 'Texty úvodní stránky cs/en se liší ve struktuře: ' . $path;
}

// Registr DOCS: každá stránka má titulek a popisek v obou jazycích,
// popisek pro úvodní stránku buď v obou, nebo v žádném.
foreach (DOCS as $slug => $names) {
    foreach (['cs', 'en'] as $lang) {
        if (!isset($names[$lang][0], $names[$lang][1])) {
            $errors[] = 'DOCS ' . $slug . ': chybí titulek nebo popisek pro ' . $lang;
        }
    }

    if (isset($names['landing']) && (!isset($names['landing']['cs']) || !isset($names['landing']['en']))) {
        $errors[] = 'DOCS ' . $slug . ': popisek pro úvodní stránku musí být cs i en';
    }
}

if ($errors !== []) {
    foreach ($errors as $error) {
        fwrite(STDERR, 'Chyba: ' . $error . "\n");
    }

    exit(1);
}

printf(
    "Kontrola OK: %d PHP souborů, parita textů cs/en, registr DOCS (%d stránek).\n",
    count($phpFiles),
    count(DOCS),
);
