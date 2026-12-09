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
    $docsUrl = docs_base_url($lang);
    $changelogUrl = changelog_base_url($lang);
    $docsActive = $active === 'docs' ? ' aria-current="page"' : '';
    $changelogActive = $active === 'changelog' ? ' aria-current="page"' : '';
    $brandLabel = $isEnglish ? 'Texyla – home' : 'Texyla – domů';
    $labels = $isEnglish
        ? ['features' => 'Features', 'demo' => 'Demo', 'install' => 'Install',
           'changelog' => 'Changelog', 'docs' => 'Documentation']
        : ['features' => 'Vlastnosti', 'demo' => 'Demo', 'install' => 'Instalace',
           'changelog' => 'Changelog', 'docs' => 'Dokumentace'];
    $anchors = $isEnglish
        ? ['features' => 'features', 'demo' => 'demo', 'install' => 'install']
        : ['features' => 'vlastnosti', 'demo' => 'demo', 'install' => 'instalace'];

    $prefix = $active === 'home' ? '' : $home;

    $langSwitchUrl ??= $isEnglish ? '/en/' : '/';
    $switchLang = $isEnglish ? 'cs' : 'en';
    $switchLabel = $isEnglish ? 'Česky' : 'English';

    return <<<HTML
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{$home}" aria-label="{$brandLabel}">
                <img src="/assets/texyla/texyla.png" alt="Texyla" width="90" height="36">
            </a>
            <nav class="site-nav">
                <a href="{$prefix}#{$anchors['features']}">{$labels['features']}</a>
                <a href="{$prefix}#{$anchors['demo']}">{$labels['demo']}</a>
                <a href="{$prefix}#{$anchors['install']}">{$labels['install']}</a>
                <a href="{$changelogUrl}"{$changelogActive}>{$labels['changelog']}</a>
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

function site_page(
    string $title,
    string $description,
    string $content,
    string $active = '',
    string $lang = 'cs',
    ?string $langSwitchUrl = null,
    string $headExtra = '',
): string {
    $fallbackTitle = $lang === 'en'
        ? 'Texyla — a comfortable editor for Texy!'
        : 'Texyla — pohodlný editor pro Texy!';
    $pageTitle = $title === '' ? $fallbackTitle : e($title) . ' — Texyla';
    $descriptionHtml = e($description);

    $head = <<<HTML
    <!DOCTYPE html>
    <html lang="{$lang}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{$pageTitle}</title>
        <meta name="description" content="{$descriptionHtml}">
        {$headExtra}
        <link rel="icon" type="image/png" href="/assets/favicon.png">
        <link rel="stylesheet" href="/assets/site.css">
    </head>
    <body>
    HTML;

    return $head
        . "\n" . site_header($active, $lang, $langSwitchUrl) . "\n"
        . $content . "\n"
        . site_footer($lang) . "\n</body>\n</html>\n";
}
