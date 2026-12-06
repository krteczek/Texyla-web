<?php

declare(strict_types=1);

/** Generování dokumentace z Markdownu v nainstalovaném balíčku. */

const DOCS = [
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
];

/** Adresář s Markdown dokumentací uvnitř nainstalovaného balíčku. */
function docs_dir(string $root): string
{
    return $root . '/vendor/texyla/texyla/Texyla/doc';
}

/** Postranní navigace dokumentace. */
function docs_nav(string $lang, string $current): string
{
    $base = $lang === 'cs' ? '/dokumentace/' : '/en/docs/';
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
    $base = $lang === 'cs' ? '/dokumentace/' : '/en/docs/';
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

/** Vygeneruje dokumentaci pro oba jazyky. */
function build_docs(string $root): int
{
    $count = 0;

    foreach (['cs' => 'public/dokumentace', 'en' => 'public/en/docs'] as $lang => $directory) {
        $target = $root . '/' . $directory;

        if (!is_dir($target) && !mkdir($target, 0777, true) && !is_dir($target)) {
            throw new RuntimeException('Nejde vytvořit adresář: ' . $target);
        }

        file_put_contents($target . '/index.html', docs_index($lang));
        $count++;

        foreach (array_keys(DOCS) as $slug) {
            file_put_contents($target . '/' . $slug . '.html', docs_page($root, $lang, $slug));
            $count++;
        }
    }

    return $count;
}
