<?php

declare(strict_types=1);

/** Společný rámec stránek webu. */

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function site_header(string $active = '', string $lang = 'cs'): string
{
    $docsUrl = $lang === 'cs' ? '/dokumentace/' : '/en/docs/';
    $docsActive = $active === 'docs' ? ' aria-current="page"' : '';

    return <<<HTML
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="/" aria-label="Texyla – domů">
                <img src="/assets/texyla/texyla.png" alt="Texyla" width="90" height="36">
            </a>
            <nav class="site-nav">
                <a href="/#vlastnosti">Vlastnosti</a>
                <a href="/#demo">Demo</a>
                <a href="/#instalace">Instalace</a>
                <a href="{$docsUrl}"{$docsActive}>Dokumentace</a>
                <a class="nav-github" href="https://github.com/krteczek/Texyla">GitHub</a>
            </nav>
        </div>
    </header>
    HTML;
}

function site_footer(): string
{
    $year = date('Y');

    return <<<HTML
    <footer class="site-footer">
        <div class="container footer-inner">
            <p>
                © {$year} Petr Vaněk ·
                <a href="https://github.com/krteczek/Texyla">GitHub</a> ·
                <a href="https://github.com/krteczek/Texyla/blob/main/LICENSE">MIT</a> ·
                <a href="https://www.krteczek.cz">krteczek.cz</a>
            </p>
            <p class="muted">Texy! je projekt <a href="https://texy.deegee.dev/">deegee.dev</a>.</p>
        </div>
    </footer>
    HTML;
}

function site_page(
    string $title,
    string $description,
    string $content,
    string $active = '',
    string $lang = 'cs',
): string {
    $pageTitle = $title === '' ? 'Texyla — pohodlný editor pro Texy!' : e($title) . ' — Texyla';
    $descriptionHtml = e($description);

    $head = <<<HTML
    <!DOCTYPE html>
    <html lang="{$lang}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{$pageTitle}</title>
        <meta name="description" content="{$descriptionHtml}">
        <link rel="icon" type="image/png" href="/assets/favicon.png">
        <link rel="stylesheet" href="/assets/site.css">
    </head>
    <body>
    HTML;

    return $head . $content . "\n" . site_footer() . "\n</body>\n</html>\n";
}
