<?php

declare(strict_types=1);

/** Společný rámec stránek webu. */

const SITE_URL = 'https://texyla.krteczek.cz';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/** Adresa úvodní stránky pro daný jazyk. */
function site_home(string $lang): string
{
    return $lang === 'en' ? '/en/' : '/';
}

/**
 * URL veřejného souboru s verzí podle obsahu, proti staré cache prohlížeče.
 *
 * Verze je otisk obsahu, ne čas změny: generovaná dokumentace je v gitu
 * a přegenerování na serveru musí dát stejný výstup jako lokálně, jinak
 * by checkout zůstal špinavý.
 */
function asset_url(string $urlPath): string
{
    $file = dirname(__DIR__) . '/public' . $urlPath;

    return is_file($file) ? $urlPath . '?v=' . substr((string) md5_file($file), 0, 8) : $urlPath;
}

/**
 * Hlavička webu.
 *
 * @param string      $active        Aktivní sekce: 'home', 'docs' nebo prázdné.
 * @param string      $lang          Jazyk stránky ('cs', 'en').
 * @param string|null $langSwitchUrl Cíl přepínače jazyka; výchozí je úvodní stránka druhého jazyka.
 */
function site_header(string $active = '', string $lang = 'cs', ?string $langSwitchUrl = null): string
{
    $isEnglish = $lang === 'en';
    $home = site_home($lang);
    $docsUrl = $isEnglish ? '/en/docs/' : '/dokumentace/';
    $docsActive = $active === 'docs' ? ' aria-current="page"' : '';
    $brandLabel = $isEnglish ? 'Texyla – home' : 'Texyla – domů';
    $labels = $isEnglish
        ? ['features' => 'Features', 'demo' => 'Demo', 'install' => 'Install', 'docs' => 'Documentation']
        : ['features' => 'Vlastnosti', 'demo' => 'Demo', 'install' => 'Instalace', 'docs' => 'Dokumentace'];
    $anchors = $isEnglish
        ? ['features' => 'features', 'demo' => 'demo', 'install' => 'install']
        : ['features' => 'vlastnosti', 'demo' => 'demo', 'install' => 'instalace'];

    // Na úvodní stránce stačí kotva, z podsah jinde musí odkaz vést na úvodní stránku jazyka.
    $prefix = $active === 'home' ? '' : $home;

    $langSwitchUrl ??= $isEnglish ? '/' : '/en/';
    $switchLang = $isEnglish ? 'cs' : 'en';
    $switchLabel = $isEnglish ? 'Česky' : 'English';

    return <<<HTML
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{$home}" aria-label="{$brandLabel}">
                <img src="/texyla/texyla.png" alt="Texyla" width="90" height="36">
            </a>
            <nav class="site-nav">
                <a href="{$prefix}#{$anchors['features']}">{$labels['features']}</a>
                <a href="{$prefix}#{$anchors['demo']}">{$labels['demo']}</a>
                <a href="{$prefix}#{$anchors['install']}">{$labels['install']}</a>
                <a href="{$docsUrl}"{$docsActive}>{$labels['docs']}</a>
                <a class="nav-lang" href="{$langSwitchUrl}" hreflang="{$switchLang}" lang="{$switchLang}">{$switchLabel}</a>
                <a class="nav-github" href="https://github.com/krteczek/Texyla">GitHub</a>
            </nav>
        </div>
    </header>
    HTML;
}

function site_footer(string $lang = 'cs'): string
{
    $year = date('Y');
    $note = $lang === 'en'
        ? 'Texy! is a project by <a href="https://texy.deegee.dev/">deegee.dev</a>.'
        : 'Texy! je projekt <a href="https://texy.deegee.dev/">deegee.dev</a>.';

    return <<<HTML
    <footer class="site-footer">
        <div class="container footer-inner">
            <p>
                © {$year} Petr Vaněk ·
                <a href="https://github.com/krteczek/Texyla">GitHub</a> ·
                <a href="https://github.com/krteczek/Texyla/blob/main/LICENSE">MIT</a> ·
                <a href="https://www.krteczek.cz">krteczek.cz</a>
            </p>
            <p class="muted">{$note}</p>
        </div>
    </footer>
    HTML;
}

/**
 * Celá stránka webu: hlavička dokumentu, záhlaví, obsah a patička.
 *
 * Titulek se skládá jako „<title> — Texyla“; s $fullTitle se bere tak,
 * jak je (úvodní stránka má celý titulek v textech). $og jsou volitelné
 * Open Graph údaje s klíči title, description, url a locale. $bodyEnd
 * se vloží těsně před </body> (úvodní stránka tam dává script editoru).
 *
 * @param array{title: string, description: string, url: string, locale: string}|null $og
 */
function site_page(
    string $title,
    string $description,
    string $content,
    string $active = '',
    string $lang = 'cs',
    ?string $langSwitchUrl = null,
    string $headExtra = '',
    ?array $og = null,
    string $bodyEnd = '',
    bool $fullTitle = false,
): string {
    $fallbackTitle = $lang === 'en'
        ? 'Texyla — a comfortable editor for Texy!'
        : 'Texyla — pohodlný editor pro Texy!';
    $pageTitle = $title === '' ? $fallbackTitle : e($title) . ($fullTitle ? '' : ' — Texyla');
    $descriptionHtml = e($description);
    $faviconUrl = asset_url('/assets/favicon.png');
    $cssUrl = asset_url('/assets/site.css');

    $ogHtml = '';

    if ($og !== null) {
        $ogHtml = "\n"
            . '    <meta property="og:title" content="' . e($og['title']) . '">' . "\n"
            . '    <meta property="og:description" content="' . e($og['description']) . '">' . "\n"
            . '    <meta property="og:type" content="website">' . "\n"
            . '    <meta property="og:url" content="' . e($og['url']) . '">' . "\n"
            . '    <meta property="og:locale" content="' . e($og['locale']) . '">';
    }

    $headExtraHtml = $headExtra === '' ? '' : "\n    " . $headExtra;

    $head = <<<HTML
    <!DOCTYPE html>
    <html lang="{$lang}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{$pageTitle}</title>
        <meta name="description" content="{$descriptionHtml}">{$ogHtml}{$headExtraHtml}
        <link rel="icon" type="image/png" href="{$faviconUrl}">
        <link rel="stylesheet" href="{$cssUrl}">
    </head>
    <body>
    HTML;

    return $head
        . "\n" . site_header($active, $lang, $langSwitchUrl) . "\n"
        . $content . "\n"
        . site_footer($lang) . "\n"
        . ($bodyEnd === '' ? '' : $bodyEnd . "\n")
        . "</body>\n</html>\n";
}
