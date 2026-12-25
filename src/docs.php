<?php

declare(strict_types=1);

/** Generování dokumentace z Markdownu v nainstalovaném balíčku. */

/**
 * Jediný registr stránek dokumentace: slug => titulky a popisky cs/en.
 *
 * Volitelný klíč 'landing' s krátkým popiskem (smí obsahovat HTML) znamená,
 * že stránka je i v seznamu dokumentace na úvodní stránce. Pořadí v registru
 * je pořadí v navigaci, přehledu i na úvodní stránce. Nová stránka v balíčku,
 * která tu chybí, shodí build_docs() – viz pojistka tamtéž.
 */
const DOCS = [
    'api' => [
        'cs' => ['Veřejné API', 'Editor, Config a Endpoint – veřejné PHP API knihovny.'],
        'en' => ['Public API', 'Editor, Config and Endpoint – the public PHP API.'],
        'landing' => ['cs' => '<code>Editor</code>, <code>Config</code>, <code>Endpoint</code>', 'en' => '<code>Editor</code>, <code>Config</code>, <code>Endpoint</code>'],
    ],
    'configuration' => [
        'cs' => ['Konfigurace', 'Jak nastavit Texy přes JSON a co server dovolí.'],
        'en' => ['Configuration', 'How to configure Texy through JSON and what the server allows.'],
        'landing' => ['cs' => 'jak nastavit Texy přes JSON', 'en' => 'how to configure Texy through JSON'],
    ],
    'editor' => [
        'cs' => ['Editor a toolbar', 'JavaScript, tlačítka, dialogy, témata a náhled.'],
        'en' => ['Editor and toolbar', 'JavaScript, buttons, dialogs, themes and preview.'],
        'landing' => ['cs' => 'tlačítka, dialogy, témata', 'en' => 'buttons, dialogs, themes'],
    ],
    'endpoint' => [
        'cs' => ['Endpoint', 'HTTP endpoint pro náhled a jeho limity.'],
        'en' => ['Endpoint', 'The HTTP preview endpoint and its limits.'],
    ],
    'publish' => [
        'cs' => ['Publikace', 'vendor/bin/texyla publish: JS, CSS, ikony a endpoint do public/texyla/.'],
        'en' => ['Publishing', 'vendor/bin/texyla publish: JS, CSS, icons and the endpoint into public/texyla/.'],
        'landing' => ['cs' => '<code>vendor/bin/texyla publish</code>', 'en' => '<code>vendor/bin/texyla publish</code>'],
    ],
    'json-contract' => [
        'cs' => ['JSON kontrakt', 'Komunikace mezi JavaScriptovou a PHP částí.'],
        'en' => ['JSON contract', 'Communication between the JavaScript and PHP parts.'],
        'landing' => ['cs' => 'komunikace JS ↔ PHP', 'en' => 'JavaScript ↔ PHP communication'],
    ],
    'lifecycle' => [
        'cs' => ['Životní cyklus', 'Inicializace, ukončení a izolace instancí.'],
        'en' => ['Lifecycle', 'Initialization, termination and instance isolation.'],
    ],
    'security' => [
        'cs' => ['Bezpečnost', 'Limity, serverový strop a bezpečný režim.'],
        'en' => ['Security', 'Limits, the server ceiling and safe mode.'],
        'landing' => ['cs' => 'limity a serverový strop', 'en' => 'limits and the server ceiling'],
    ],
    'migration-2.0' => [
        'cs' => ['Migrace z 1.x na 2.0', 'Co se rozbije, jak upgradovat a co je nového ve verzi 2.0.'],
        'en' => ['Migrating from 1.x to 2.0', 'What breaks, how to upgrade, and what is new in 2.0.'],
        'landing' => ['cs' => 'co se rozbije a jak upgradovat', 'en' => 'what breaks and how to upgrade'],
    ],
    'php-compatibility' => [
        'cs' => ['Kompatibilita PHP', 'Podporované a ověřené verze PHP (8.4, 8.5 a 8.6).'],
        'en' => ['PHP compatibility', 'Supported and verified PHP versions (8.4, 8.5 and 8.6).'],
    ],
];

/** Adresář s Markdown dokumentací uvnitř nainstalovaného balíčku. */
function docs_dir(string $root): string
{
    return $root . '/vendor/texyla/texyla/Texyla/doc';
}

/** URL adresář dokumentace pro daný jazyk. */
function docs_base(string $lang): string
{
    return $lang === 'cs' ? '/dokumentace/' : '/en/docs/';
}

/** Postranní navigace dokumentace. */
function docs_nav(string $lang, string $current): string
{
    $base = docs_base($lang);
    $homeLabel = $lang === 'cs' ? 'Přehled' : 'Overview';
    $items = '';

    foreach (DOCS as $slug => $names) {
        $active = $slug === $current ? ' class="is-active"' : '';
        $items .= '<li><a href="' . $base . $slug . '.html"' . $active . '>'
            . e($names[$lang][0]) . '</a></li>';
    }

    $homeActive = $current === '' ? ' class="is-active"' : '';
    $navLabel = $lang === 'cs' ? 'Dokumentace' : 'Documentation';

    return '<nav class="doc-nav" aria-label="' . $navLabel . '">'
        . '<a' . $homeActive . ' href="' . $base . '">' . e($homeLabel) . '</a>'
        . '<ul>' . $items . '</ul>'
        . '</nav>';
}

/**
 * Položky seznamu dokumentace na úvodní stránce, z registru DOCS.
 *
 * Jen stránky s klíčem 'landing', v pořadí registru, a nakonec odkaz
 * na dokumentaci druhého jazyka.
 */
function docs_landing_items(string $lang): string
{
    $base = docs_base($lang);
    $items = '';

    foreach (DOCS as $slug => $names) {
        if (!isset($names['landing'])) {
            continue;
        }

        $items .= '<li><a href="' . $base . $slug . '.html">' . e($names[$lang][0]) . '</a>'
            . ' — ' . $names['landing'][$lang] . '</li>';
    }

    $otherBase = docs_base($lang === 'cs' ? 'en' : 'cs');
    $otherLabel = $lang === 'cs' ? 'English documentation' : 'Česká dokumentace';

    return $items . '<li><a href="' . $otherBase . '">' . e($otherLabel) . '</a></li>';
}

/** Vykreslí Markdown přes Texy s rozšířením texy/markdown. */
function docs_render(string $markdown, string $lang): string
{
    $parser = Texy\Markdown\Markdown::gfm();
    $parser->config->locale = $lang;

    return $parser->toHtml(str_replace("\r\n", "\n", $markdown));
}

/** Titulek z prvního nadpisu Markdownu. */
function docs_title(string $markdown): ?string
{
    if (preg_match('/^#\s+(.+?)\s*$/m', $markdown, $matches) === 1) {
        return $matches[1];
    }

    return null;
}

/** Odkazy mezi dokumenty míří na vygenerované .html. */
function docs_links(string $html): string
{
    $rewritten = preg_replace_callback(
        '~href="(?!https?:|/|#)([^"]*?)\.md(#[^"]*)?"~',
        static fn (array $matches): string => 'href="' . $matches[1] . '.html' . ($matches[2] ?? '') . '"',
        $html,
    );

    return $rewritten ?? $html;
}

function docs_page(string $root, string $lang, string $slug): string
{
    $file = docs_dir($root) . '/' . $lang . '/' . $slug . '.md';

    if (!is_file($file)) {
        throw new RuntimeException('Chybí dokumentace: ' . $file);
    }

    $markdown = (string) file_get_contents($file);
    $title = docs_title($markdown) ?? DOCS[$slug][$lang][0];
    $html = docs_links(docs_render($markdown, $lang));

    $otherUrl = $lang === 'cs'
        ? '/en/docs/' . $slug . '.html'
        : '/dokumentace/' . $slug . '.html';
    $otherLabel = $lang === 'cs' ? 'English' : 'Česky';
    $otherLang = $lang === 'cs' ? 'en' : 'cs';
    $selfUrl = $lang === 'cs' ? '/dokumentace/' : '/en/docs/';
    $headExtra = '<link rel="canonical" href="' . SITE_URL . $selfUrl . $slug . '.html">' . "\n    "
        . '<link rel="alternate" hreflang="' . $otherLang . '" href="' . SITE_URL . $otherUrl . '">' . "\n    "
        . '<link rel="alternate" hreflang="x-default" href="' . SITE_URL . '/dokumentace/' . $slug . '.html">';

    $content = '<main class="doc-page"><div class="container doc-layout">'
        . docs_nav($lang, $slug)
        . '<article class="doc"><p class="doc-lang"><a href="' . $otherUrl . '">' . $otherLabel . '</a></p>'
        . $html
        . '</article></div></main>';

    return site_page($title, DOCS[$slug][$lang][1], $content, 'docs', $lang, $otherUrl, $headExtra);
}

function docs_index(string $lang): string
{
    $base = docs_base($lang);
    $heading = $lang === 'cs' ? 'Dokumentace' : 'Documentation';
    $intro = $lang === 'cs'
        ? 'Kompletní dokumentace knihovny. Stejný text najdete i v repozitáři.'
        : 'Complete library documentation. The same text is also in the repository.';
    $otherUrl = $lang === 'cs' ? '/en/docs/' : '/dokumentace/';
    $otherLabel = $lang === 'cs' ? 'English' : 'Česky';
    $otherLang = $lang === 'cs' ? 'en' : 'cs';
    $headExtra = '<link rel="canonical" href="' . SITE_URL . $base . '">' . "\n    "
        . '<link rel="alternate" hreflang="' . $otherLang . '" href="' . SITE_URL . $otherUrl . '">' . "\n    "
        . '<link rel="alternate" hreflang="x-default" href="' . SITE_URL . '/dokumentace/">';
    $items = '';

    foreach (DOCS as $slug => $names) {
        $items .= '<li><a href="' . $base . $slug . '.html">' . e($names[$lang][0]) . '</a>'
            . '<span>' . e($names[$lang][1]) . '</span></li>';
    }

    $content = '<main class="doc-page"><div class="container doc-layout">'
        . docs_nav($lang, '')
        . '<article class="doc"><p class="doc-lang"><a href="' . $otherUrl . '">' . $otherLabel . '</a></p>'
        . '<h1>' . e($heading) . '</h1><p>' . e($intro) . '</p>'
        . '<ul class="doc-index-list">' . $items . '</ul></article></div></main>';

    return site_page($heading, $intro, $content, 'docs', $lang, $otherUrl, $headExtra);
}

/**
 * Pojistka registru DOCS proti dokumentaci v nainstalovaném balíčku.
 *
 * Stránka, kterou balíček má a registr nezná, by se tiše negenerovala
 * a odkazy na ni by mířily na 404; stránka v registru bez Markdownu
 * by generování shodila až uprostřed. Obojí proto hlásíme předem a najednou.
 * README.md stránka není, nepočítá se.
 */
function docs_check_registry(string $root): void
{
    $unknown = [];
    $missing = [];

    foreach (['cs', 'en'] as $lang) {
        $dir = docs_dir($root) . '/' . $lang;
        $files = glob($dir . '/*.md') ?: [];

        foreach ($files as $file) {
            $slug = basename($file, '.md');

            if ($slug !== 'README' && !isset(DOCS[$slug])) {
                $unknown[] = $lang . '/' . $slug . '.md';
            }
        }

        foreach (array_keys(DOCS) as $slug) {
            if (!is_file($dir . '/' . $slug . '.md')) {
                $missing[] = $lang . '/' . $slug . '.md';
            }
        }
    }

    if ($unknown !== []) {
        throw new RuntimeException(
            'Dokumentace balíčku má stránky, které registr DOCS v src/docs.php nezná: '
            . implode(', ', $unknown) . '. Přidejte je do registru, jinak by se negenerovaly.'
        );
    }

    if ($missing !== []) {
        throw new RuntimeException(
            'Registr DOCS v src/docs.php má stránky, které v dokumentaci balíčku chybí: '
            . implode(', ', $missing) . '.'
        );
    }
}

/**
 * Sitemap z registru DOCS a úvodních stránek, s hreflang alternativami.
 *
 * Generuje se spolu s dokumentací, takže nová stránka v registru se
 * v sitemap objeví sama. Bez lastmod: datum buildu není datum změny obsahu.
 */
function build_sitemap(string $root): void
{
    $pairs = [['/', '/en/'], ['/dokumentace/', '/en/docs/']];

    foreach (array_keys(DOCS) as $slug) {
        $pairs[] = ['/dokumentace/' . $slug . '.html', '/en/docs/' . $slug . '.html'];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"'
        . ' xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

    foreach ($pairs as [$cs, $en]) {
        foreach ([$cs, $en] as $url) {
            $xml .= '  <url>' . "\n"
                . '    <loc>' . SITE_URL . $url . '</loc>' . "\n"
                . '    <xhtml:link rel="alternate" hreflang="cs" href="' . SITE_URL . $cs . '"/>' . "\n"
                . '    <xhtml:link rel="alternate" hreflang="en" href="' . SITE_URL . $en . '"/>' . "\n"
                . '    <xhtml:link rel="alternate" hreflang="x-default" href="' . SITE_URL . $cs . '"/>' . "\n"
                . '  </url>' . "\n";
        }
    }

    $xml .= '</urlset>' . "\n";

    file_put_contents($root . '/public/sitemap.xml', $xml);
}

/** Vygeneruje dokumentaci pro oba jazyky a sitemap. */
function build_docs(string $root): int
{
    docs_check_registry($root);

    $count = 0;

    foreach (['cs' => 'public/dokumentace', 'en' => 'public/en/docs'] as $lang => $directory) {
        $target = $root . '/' . $directory;

        if (!is_dir($target) && !mkdir($target, 0755, true) && !is_dir($target)) {
            throw new RuntimeException('Nejde vytvořit adresář: ' . $target);
        }

        file_put_contents($target . '/index.html', docs_index($lang));
        $count++;

        foreach (array_keys(DOCS) as $slug) {
            file_put_contents($target . '/' . $slug . '.html', docs_page($root, $lang, $slug));
            $count++;
        }
    }

    build_sitemap($root);

    return $count;
}
