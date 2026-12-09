<?php

declare(strict_types=1);

/**
 * Metadata obsahu – lidské názvy a popisy pro dokumentaci i changelog.
 *
 * Klíč = slug (název .md bez přípony), hodnota = [cs => [titulek, popis], en => [...]].
 * ContentDiscovery říká, CO existuje; CONTENT říká, JAK se to jmenuje.
 */
const CONTENT = [
    // --- Dokumentace ---
    'api' => [
        'cs' => ['Veřejné API', 'Editor, Config a Endpoint – veřejné PHP API knihovny.'],
        'en' => ['Public API', 'Editor, Config and Endpoint – the public PHP API.'],
    ],
    'configuration' => [
        'cs' => ['Konfigurace', 'Jak nastavit Texy přes JSON a co server dovolí.'],
        'en' => ['Configuration', 'How to configure Texy through JSON and what the server allows.'],
    ],
    'editor' => [
        'cs' => ['Editor a toolbar', 'JavaScript, tlačítka, dialogy, témata a náhled.'],
        'en' => ['Editor and toolbar', 'JavaScript, buttons, dialogs, themes and preview.'],
    ],
    'endpoint' => [
        'cs' => ['Endpoint', 'HTTP endpoint pro náhled a bezpečnostní konstanta TEXYLA_ENTRY.'],
        'en' => ['Endpoint', 'The HTTP preview endpoint and the TEXYLA_ENTRY constant.'],
    ],
    'json-contract' => [
        'cs' => ['JSON kontrakt', 'Komunikace mezi JavaScriptovou a PHP částí.'],
        'en' => ['JSON contract', 'Communication between the JavaScript and PHP parts.'],
    ],
    'lifecycle' => [
        'cs' => ['Životní cyklus', 'Inicializace, ukončení a izolace instancí.'],
        'en' => ['Lifecycle', 'Initialization, termination and instance isolation.'],
    ],
    'security' => [
        'cs' => ['Bezpečnost', 'Limity, serverový strop a bezpečný režim.'],
        'en' => ['Security', 'Limits, the server ceiling and safe mode.'],
    ],

    // --- Changelog ---
    'changelog' => [
        'cs' => ['Changelog', 'Přehled změn v knihovně Texyla.'],
        'en' => ['Changelog', 'Overview of changes in the Texyla library.'],
    ],
];

/** Metadata pro slug + jazyk, fallback na slug. */
function content_meta(string $slug, string $lang): array
{
    $entry = CONTENT[$slug] ?? null;

    if ($entry === null) {
        return [$slug, ''];
    }

    return $entry[$lang] ?? $entry['cs'] ?? [$slug, ''];
}

/** Slugy dokumentace (vše kromě changelogu) v pořadí jako v CONTENT. */
function content_doc_slugs(): array
{
    return array_keys(array_diff_key(CONTENT, ['changelog' => true]));
}

/** Základní URL dokumentace pro jazyk. */
function docs_base_url(string $lang): string
{
    return '/docs/' . $lang . '/';
}

/** Základní URL changelogu pro jazyk. */
function changelog_base_url(string $lang): string
{
    return '/changelog/' . $lang . '/';
}