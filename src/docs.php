<?php

declare(strict_types=1);

/** Generování dokumentace a changelogu z Markdownu v nainstalovaném balíčku. */

/** Adresář s Markdown dokumentací uvnitř nainstalovaného balíčku. */
function docs_dir(string $root): string
{
    return $root . '/vendor/texyla/texyla/Texyla/doc';
}

/** Postranní navigace dokumentace. */
function docs_nav(string $lang, string $current): string
{
    $base = docs_base_url($lang);
    $homeLabel = $lang === 'cs' ? 'Přehled' : 'Overview';
    $items = '';

    foreach (content_doc_slugs() as $slug) {
        [$title] = content_meta($slug, $lang);
        $active = $slug === $current ? ' class="is-active"' : '';
        $items .= '<li><a href="' . $base . $slug . '.html"' . $active . '>'
            . e($title) . '</a></li>';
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

    [$title, $description] = content_meta($slug, $lang);
    $markdown = (string) file_get_contents($file);
    $title = docs_title($markdown) ?? $title;
    $html = docs_links(docs_render($markdown, $lang));

    $otherLang = $lang === 'cs' ? 'en' : 'cs';
    $selfUrl = docs_base_url($lang) . $slug . '.html';
    $otherUrl = docs_base_url($otherLang) . $slug . '.html';
    $otherLabel = $lang === 'cs' ? 'English' : 'Česky';

    $headExtra = '<link rel="canonical" href="' . SITE_URL . $selfUrl . '">' . "\n    "
        . '<link rel="alternate" hreflang="' . $otherLang . '" href="' . SITE_URL . $otherUrl . '">' . "\n    "
        . '<link rel="alternate" hreflang="x-default" href="' . SITE_URL . docs_base_url('cs') . $slug . '.html">';

    $content = '<main class="doc-page"><div class="container doc-layout">'
        . docs_nav($lang, $slug)
        . '<article class="doc"><p class="doc-lang"><a href="' . $otherUrl . '">' . $otherLabel . '</a></p>'
        . $html
        . '</article></div></main>';

    return site_page($title, $description, $content, 'docs', $lang, $otherUrl, $headExtra);
}

function docs_index(string $lang): string
{
    $base = docs_base_url($lang);
    $heading = $lang === 'cs' ? 'Dokumentace' : 'Documentation';
    $intro = $lang === 'cs'
        ? 'Kompletní dokumentace knihovny. Stejný text najdete i v repozitáři.'
        : 'Complete library documentation. The same text is also in the repository.';
    $otherUrl = docs_base_url($lang === 'cs' ? 'en' : 'cs');
    $otherLabel = $lang === 'cs' ? 'English' : 'Česky';
    $otherLang = $lang === 'cs' ? 'en' : 'cs';

    $headExtra = '<link rel="canonical" href="' . SITE_URL . $base . '">' . "\n    "
        . '<link rel="alternate" hreflang="' . $otherLang . '" href="' . SITE_URL . $otherUrl . '">' . "\n    "
        . '<link rel="alternate" hreflang="x-default" href="' . SITE_URL . docs_base_url('cs') . '">';

    $items = '';

    foreach (content_doc_slugs() as $slug) {
        [$title, $description] = content_meta($slug, $lang);
        $items .= '<li><a href="' . $base . $slug . '.html">' . e($title) . '</a>'
            . '<span>' . e($description) . '</span></li>';
    }

    $content = '<main class="doc-page"><div class="container doc-layout">'
        . docs_nav($lang, '')
        . '<article class="doc"><p class="doc-lang"><a href="' . $otherUrl . '">' . $otherLabel . '</a></p>'
        . '<h1>' . e($heading) . '</h1><p>' . e($intro) . '</p>'
        . '<ul class="doc-index-list">' . $items . '</ul></article></div></main>';

    return site_page($heading, $intro, $content, 'docs', $lang, $otherUrl, $headExtra);
}

/** Vygeneruje dokumentaci pro jazyky a stránky, které ContentDiscovery našel. */
function build_docs(string $root, array $discovered): int
{
    $count = 0;

    foreach ($discovered as $lang => $info) {
        if ($info['documentation'] === []) {
            continue;
        }

        $target = $root . '/public/docs/' . $lang;

        if (!is_dir($target) && !mkdir($target, 0777, true) && !is_dir($target)) {
            throw new RuntimeException('Nejde vytvořit adresář: ' . $target);
        }

        file_put_contents($target . '/index.html', docs_index($lang));
        $count++;

        foreach ($info['documentation'] as $slug) {
            file_put_contents($target . '/' . $slug . '.html', docs_page($root, $lang, $slug));
            $count++;
        }
    }

    return $count;
}

/** Vygeneruje changelog pro jazyky, kde ContentDiscovery našel CHANGELOG.<lang>.md. */
function build_changelog(string $root, array $discovered): int
{
    $count = 0;

    foreach ($discovered as $lang => $info) {
        if (!$info['changelog']) {
            continue;
        }

        $target = $root . '/public/changelog/' . $lang;

        if (!is_dir($target) && !mkdir($target, 0777, true) && !is_dir($target)) {
            throw new RuntimeException('Nejde vytvořit adresář: ' . $target);
        }

        file_put_contents($target . '/index.html', changelog_page($root, $lang));
        $count++;
    }

    return $count;
}

function changelog_page(string $root, string $lang): string
{
    $file = $root . '/vendor/texyla/texyla/CHANGELOG.' . $lang . '.md';

    if (!is_file($file)) {
        throw new RuntimeException('Chybí changelog: ' . $file);
    }

    [$title, $description] = content_meta('changelog', $lang);
    $markdown = (string) file_get_contents($file);
    $title = docs_title($markdown) ?? $title;
    $html = docs_links(docs_render($markdown, $lang));

    $otherLang = $lang === 'cs' ? 'en' : 'cs';
    $selfUrl = changelog_base_url($lang);
    $otherUrl = changelog_base_url($otherLang);
    $otherLabel = $lang === 'cs' ? 'English' : 'Česky';

    $headExtra = '<link rel="canonical" href="' . SITE_URL . $selfUrl . '">' . "\n    "
        . '<link rel="alternate" hreflang="' . $otherLang . '" href="' . SITE_URL . $otherUrl . '">' . "\n    "
        . '<link rel="alternate" hreflang="x-default" href="' . SITE_URL . changelog_base_url('cs') . '">';

    $content = '<main class="doc-page"><div class="container">'
        . '<article class="doc"><p class="doc-lang"><a href="' . $otherUrl . '">' . $otherLabel . '</a></p>'
        . $html
        . '</article></div></main>';

    return site_page($title, $description, $content, 'changelog', $lang, $otherUrl, $headExtra);
}