<?php

declare(strict_types=1);

/** Úvodní (prezentační) stránka webu – společná pro češtinu i angličtinu. */

use Texyla\Config;
use Texy\Texy;

/** Texty úvodní stránky. Hodnoty smí obsahovat HTML. */
function landing_texts(string $lang): array
{
    switch ($lang) {
        case 'en':
            return [
                'title' => 'Texyla — a comfortable editor for Texy!',
                'description' => 'Texyla is a universal editor for Texy! 4 with an HTML preview. A PHP library and vanilla JavaScript, with no framework dependency.',
                'ogTitle' => 'Texyla — a comfortable editor for Texy!',
                'ogDescription' => 'A universal editor for Texy! 4 with an HTML preview. A PHP library and vanilla JavaScript.',
                'ogLocale' => 'en_US',
                'eyebrow' => 'Texy! 4 · PHP 8.4+ · vanilla JavaScript',
                'h1' => 'A comfortable editor for Texy!',
                'lead' => 'Texyla wraps a plain <code>&lt;textarea&gt;</code> with a toolbar, dialogs and a live '
                    . 'preview. You never have to memorise the syntax — just click.',
                'ctaTry' => 'Try it',
                'ctaInstall' => 'Install',
                'mockLine1' => '<strong>Texyla</strong> is an editor for <em>Texy!</em> 4.',
                'mockLine2' => 'Toolbar on top, preview below.',
                'mockQuotes' => '“ ”',
                'featuresHeading' => 'What Texyla can do',
                'features' => [
                    [
                        'Toolbar and dialogs',
                        'Buttons for formatting, links, tables, images and code blocks. Everything goes through dialogs with validation.',
                    ],
                    [
                        'Live preview',
                        'The preview is rendered on the server by Texy, so it matches the real output — including the source HTML.',
                    ],
                    [
                        'No dependencies',
                        'Vanilla JavaScript, no jQuery and no framework. A single <code>texyla.js</code> file.',
                    ],
                    [
                        'Configuration from PHP',
                        'Whatever Texy allows, the editor offers. The configuration travels as JSON and the server can only narrow it down.',
                    ],
                    [
                        'Multiple instances',
                        'A page can hold any number of editors, each with its own settings and isolated errors.',
                    ],
                    [
                        'Themes',
                        'Default, Classic with the original icons, and Modern. A theme changes the looks only, never the behaviour.',
                    ],
                ],
                'demoHeading' => 'Try Texyla',
                'demoNote' => 'Write some Texy! and click <strong>Preview</strong>. Switching the theme reloads the page.',
                'demoLabel' => 'Theme:',
                'demoAria' => 'Theme selection',
                'installHeading' => 'Installation',
                'installIntro' => 'Install the library with Composer. Into the public docroot you then publish only the '
                    . 'static assets and your own HTTP endpoint — the library itself stays in <code>vendor/</code>.',
                'step1' => '1. Prepare the textarea',
                'step2' => '2. Create the endpoint',
                'step3' => '3. Publish the assets',
                'step3Text' => 'Copy <code>Texyla/Js/texyla.js</code>, <code>Texyla/themes/</code> and '
                    . '<code>Texyla/texyla.png</code> from the package into the public path you pass as '
                    . '<code>$assetsBaseUrl</code>.',
                'hint' => 'The detailed guide, including configuration and the security ceiling, is in the '
                    . '<a href="/docs/en/">documentation</a>.',
                'docsHeading' => 'Documentation',
                'docs' => [
                    ['label' => 'Changelog', 'href' => '/changelog/en/', 'desc' => 'what is new'],
                    ['label' => 'Public API', 'href' => '/docs/en/api.html', 'desc' => '<code>Editor</code>, <code>Config</code>, <code>Endpoint</code>'],
                    ['label' => 'Configuration', 'href' => '/docs/en/configuration.html', 'desc' => 'how to configure Texy through JSON'],
                    ['label' => 'Editor and toolbar', 'href' => '/docs/en/editor.html', 'desc' => 'buttons, dialogs, themes'],
                    ['label' => 'JSON contract', 'href' => '/docs/en/json-contract.html', 'desc' => 'JavaScript ↔ PHP communication'],
                    ['label' => 'Security', 'href' => '/docs/en/security.html', 'desc' => 'limits and the server ceiling'],
                    ['label' => 'Česká dokumentace', 'href' => '/docs/cs/', 'desc' => ''],
                ],
            ];
        default:
            return [
                'title' => 'Texyla — pohodlný editor pro Texy!',
                'description' => 'Texyla je univerzální editor pro Texy! 4 s náhledem HTML. PHP knihovna a vanilla JavaScript, bez závislosti na frameworku.',
                'ogTitle' => 'Texyla — pohodlný editor pro Texy!',
                'ogDescription' => 'Univerzální editor pro Texy! 4 s náhledem HTML. PHP knihovna a vanilla JavaScript.',
                'ogLocale' => 'cs_CZ',
                'eyebrow' => 'Texy! 4 · PHP 8.4+ · vanilla JavaScript',
                'h1' => 'Pohodlný editor pro Texy!',
                'lead' => 'Texyla obalí obyčejnou <code>&lt;textarea&gt;</code> nástrojovou lištou, dialogy a živým '
                    . 'náhledem. Nemusíte si pamatovat syntaxi — stačí klikat.',
                'ctaTry' => 'Vyzkoušet',
                'ctaInstall' => 'Nainstalovat',
                'mockLine1' => '<strong>Texyla</strong> je editor pro <em>Texy!</em> 4.',
                'mockLine2' => 'Nahoře je lišta, dole náhled.',
                'mockQuotes' => '„ “',
                'featuresHeading' => 'Co Texyla umí',
                'features' => [
                    [
                        'Lišta a dialogy',
                        'Tlačítka pro formátování, odkazy, tabulky, obrázky i bloky kódu. Všechno přes dialogy s validací.',
                    ],
                    [
                        'Živý náhled',
                        'Náhled se počítá na serveru přes Texy, takže odpovídá skutečnému výstupu — včetně zdrojového HTML.',
                    ],
                    [
                        'Bez závislostí',
                        'Vanilla JavaScript, žádné jQuery ani framework. Jediný soubor <code>texyla.js</code>.',
                    ],
                    [
                        'Konfigurace z PHP',
                        'Co povolí Texy, to nabídne i editor. Konfigurace se přenáší jako JSON a server ji může jen zúžit.',
                    ],
                    [
                        'Více instancí',
                        'Na stránce může být libovolný počet editorů, každý s vlastním nastavením a izolovanými chybami.',
                    ],
                    [
                        'Témata',
                        'Default, Classic s původními ikonami a Modern. Téma mění jen vzhled, nikdy chování.',
                    ],
                ],
                'demoHeading' => 'Vyzkoušejte Texylu',
                'demoNote' => 'Napište Texy! a klikněte na <strong>Náhled</strong>. Téma se přepne přenačtením stránky.',
                'demoLabel' => 'Téma:',
                'demoAria' => 'Volba tématu',
                'installHeading' => 'Instalace',
                'installIntro' => 'Knihovnu nainstalujete přes Composer. Do veřejného docrootu pak publikujete jen statické '
                    . 'assety a vlastní HTTP endpoint — samotná knihovna zůstává ve <code>vendor/</code>.',
                'step1' => '1. Připravte textarea',
                'step2' => '2. Vytvořte endpoint',
                'step3' => '3. Publikujte assety',
                'step3Text' => 'Zkopírujte z balíčku <code>Texyla/Js/texyla.js</code>, <code>Texyla/themes/</code> '
                    . 'a <code>Texyla/texyla.png</code> do veřejné cesty, kterou předáte jako <code>$assetsBaseUrl</code>.',
                'hint' => 'Podrobný návod včetně konfigurace a bezpečnostního stropu najdete '
                    . 'v <a href="/docs/cs/">dokumentaci</a>.',
                'docsHeading' => 'Dokumentace',
                'docs' => [
                    ['label' => 'Changelog', 'href' => '/changelog/cs/', 'desc' => 'co je nového'],
                    ['label' => 'Veřejné API', 'href' => '/docs/cs/api.html', 'desc' => '<code>Editor</code>, <code>Config</code>, <code>Endpoint</code>'],
                    ['label' => 'Konfigurace', 'href' => '/docs/cs/configuration.html', 'desc' => 'jak nastavit Texy přes JSON'],
                    ['label' => 'Editor a toolbar', 'href' => '/docs/cs/editor.html', 'desc' => 'tlačítka, dialogy, témata'],
                    ['label' => 'JSON kontrakt', 'href' => '/docs/cs/json-contract.html', 'desc' => 'komunikace JS ↔ PHP'],
                    ['label' => 'Bezpečnost', 'href' => '/docs/cs/security.html', 'desc' => 'limity a serverový strop'],
                    ['label' => 'English documentation', 'href' => '/docs/en/', 'desc' => ''],
                ],
            ];
    }
}

/** Téma zvolené v query stringu. */
function landing_theme(): string
{
    $themes = ['default', 'classic', 'modern'];
    $requested = $_GET['theme'] ?? null;

    return is_string($requested) && in_array($requested, $themes, true) ? $requested : 'default';
}

/** Atributy pro textarea a konfigurace editoru. */
function landing_editor_attributes(string $lang, string $theme): string
{
    $texy = new Texy();

    Config::apply($texy, [
        'allowedSyntax' => [
            'phrase/strong',
            'phrase/em',
            'phrase/strong+em',
            'phrase/code',
            'phrase/link',
            'phrase/span',
            'phrase/acronym',
            'phrase/ins',
            'phrase/del',
            'phrase/sup',
            'phrase/sub',
            'link/url',
            'link/email',
            'link/definition',
            'image',
            'figure',
            'heading/surrounded',
            'heading/underlined',
            'blockquote',
            'list',
            'list/decimal',
            'list/definition',
            'table',
            'horizline',
            'block/code',
            'block/pre',
            'block/div',
            'blocks',
            'fenced-code',
        ],
        'config' => [
            'locale' => $lang,
            'typography' => true,
            'mergeLines' => true,
            'headingTop' => 3,
        ],
    ]);

    $themeFile = dirname(__DIR__) . '/public/assets/texyla/themes/' . $theme . '/theme.css';
    $assetsVersion = is_file($themeFile) ? (string) filemtime($themeFile) : '';

    $attributes = Texyla\editor()->getAttributes(
        $texy,
        '/endpoint.php',
        $theme,
        '/assets/texyla',
        $assetsVersion,
    );

    $result = '';

    foreach ($attributes as $name => $value) {
        $result .= ' ' . $name . '="' . $value . '"';
    }

    return $result;
}

/** Ukázkový Texy! text pro demo. */
function landing_demo_text(string $lang): string
{
    $file = dirname(__DIR__) . '/demo/' . ($lang === 'en' ? 'demo.en.txt' : 'demo.txt');
    $text = is_file($file) ? file_get_contents($file) : '';

    return $text === false ? '' : $text;
}

/** Vykreslí celou úvodní stránku. */
function render_landing(string $lang): string
{
    $t = landing_texts($lang);
    $theme = landing_theme();
    $attributes = landing_editor_attributes($lang, $theme);
    $demoText = landing_demo_text($lang);
    $anchors = $lang === 'en'
        ? ['features' => 'features', 'demo' => 'demo', 'install' => 'install']
        : ['features' => 'vlastnosti', 'demo' => 'demo', 'install' => 'instalace'];

    $features = '';

    foreach ($t['features'] as [$title, $body]) {
        $features .= '<article class="feature"><h3>' . $title . '</h3><p>' . $body . '</p></article>';
    }

    $docs = '';

    foreach ($t['docs'] as $item) {
        $docs .= '<li><a href="' . e($item['href']) . '">' . e($item['label']) . '</a>'
            . ($item['desc'] === '' ? '' : ' — ' . $item['desc']) . '</li>';
    }

    $themeLinks = '';

    foreach (['default' => 'Default', 'classic' => 'Classic', 'modern' => 'Modern'] as $name => $label) {
        $isActive = $name === $theme;

        $themeLinks .= '<a href="?theme=' . rawurlencode($name) . '#' . $anchors['demo'] . '"'
            . ($isActive ? ' class="is-active" aria-current="true"' : '')
            . '>' . e($label) . '</a>';
    }

    $codeSample = <<<'PHP'
        &lt;?php
        define('TEXYLA_ENTRY', true);
        require __DIR__ . '/vendor/autoload.php';

        $texy = new Texy\Texy();
        $texy->allowedSyntax['phrase/strong'] = true;

        $attributes = Texyla\editor()->getAttributes(
            $texy,
            'endpoint.php',   // __ENDPOINT__
            'default',        // __THEME__
            'assets/texyla',  // __ASSETS__
        );
        ?&gt;

        &lt;textarea name="content" &lt;?php foreach ($attributes as $attr =&gt; $value): ?&gt;
            &lt;?= $attr ?&gt;="&lt;?= $value ?&gt;"
        &lt;?php endforeach ?&gt;&gt;&lt;/textarea&gt;
        PHP;

    $codeSample = strtr($codeSample, [
        '__ENDPOINT__' => $lang === 'en' ? 'AJAX endpoint URL' : 'URL AJAX endpointu',
        '__THEME__' => $lang === 'en' ? 'theme' : 'téma',
        '__ASSETS__' => $lang === 'en' ? 'public URL path to assets' : 'veřejná URL cesta k assetům',
    ]);

    $home = $lang === 'en' ? SITE_URL . '/en/' : SITE_URL . '/';
    $otherHome = $lang === 'en' ? SITE_URL . '/' : SITE_URL . '/en/';
    $otherLang = $lang === 'en' ? 'cs' : 'en';
    $siteUrl = SITE_URL;

    // Do heredocu nelze vložit volání funkce, proto se escapované hodnoty připraví předem.
    $descriptionEsc = e($t['description']);
    $ogTitleEsc = e($t['ogTitle']);
    $ogDescriptionEsc = e($t['ogDescription']);
    $demoAriaEsc = e($t['demoAria']);
    $demoTextEsc = e($demoText);

    $head = <<<HTML
    <!DOCTYPE html>
    <html lang="{$lang}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{$t['title']}</title>
        <meta name="description" content="{$descriptionEsc}">
        <meta property="og:title" content="{$ogTitleEsc}">
        <meta property="og:description" content="{$ogDescriptionEsc}">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{$home}">
        <meta property="og:locale" content="{$t['ogLocale']}">
        <link rel="canonical" href="{$home}">
        <link rel="alternate" hreflang="{$lang}" href="{$home}">
        <link rel="alternate" hreflang="{$otherLang}" href="{$otherHome}">
        <link rel="alternate" hreflang="x-default" href="{$siteUrl}/">
        <link rel="icon" type="image/png" href="/assets/favicon.png">
        <link rel="stylesheet" href="/assets/site.css">
    </head>
    <body>
    HTML;

    $main = <<<HTML
    <main>
        <section class="hero">
            <div class="container hero-inner">
                <div class="hero-text">
                    <p class="eyebrow">{$t['eyebrow']}</p>
                    <h1>{$t['h1']}</h1>
                    <p class="lead">{$t['lead']}</p>
                    <p class="hero-actions">
                        <a class="button" href="#{$anchors['demo']}">{$t['ctaTry']}</a>
                        <a class="button button-secondary" href="#{$anchors['install']}">{$t['ctaInstall']}</a>
                    </p>
                </div>
                <div class="hero-art" aria-hidden="true">
                    <div class="mock-window">
                        <div class="mock-bar"><span></span><span></span><span></span></div>
                        <div class="mock-toolbar">
                            <span>B</span><span><em>I</em></span><span>H1</span><span>@</span><span>{$t['mockQuotes']}</span>
                        </div>
                        <div class="mock-text">
                            <p>{$t['mockLine1']}</p>
                            <p>{$t['mockLine2']}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="{$anchors['features']}" class="section">
            <div class="container">
                <h2>{$t['featuresHeading']}</h2>
                <div class="features">{$features}</div>
            </div>
        </section>

        <section id="{$anchors['demo']}" class="section section-demo">
            <div class="container">
                <div class="section-head">
                    <h2>{$t['demoHeading']}</h2>
                    <p class="section-note">{$t['demoNote']}</p>
                </div>

                <div class="demo-bar">
                    <span class="demo-label">{$t['demoLabel']}</span>
                    <nav class="theme-switch" aria-label="{$demoAriaEsc}">{$themeLinks}</nav>
                </div>

                <textarea class="texyla" rows="16"{$attributes}>{$demoTextEsc}</textarea>
            </div>
        </section>

        <section id="{$anchors['install']}" class="section">
            <div class="container narrow">
                <h2>{$t['installHeading']}</h2>
                <p>{$t['installIntro']}</p>

                <pre class="code"><code>composer require texyla/texyla</code></pre>

                <h3>{$t['step1']}</h3>
                <pre class="code"><code>{$codeSample}</code></pre>

                <h3>{$t['step2']}</h3>
                <pre class="code"><code>&lt;?php
    define('TEXYLA_ENTRY', true);
    require __DIR__ . '/vendor/autoload.php';
    (new Texyla\Endpoint())-&gt;handle();</code></pre>

                <h3>{$t['step3']}</h3>
                <p>{$t['step3Text']}</p>

                <p class="hint">{$t['hint']}</p>
            </div>
        </section>

        <section class="section section-muted">
            <div class="container narrow">
                <h2>{$t['docsHeading']}</h2>
                <ul class="doc-list">{$docs}</ul>
            </div>
        </section>
    </main>
    HTML;

    return $head
        . "\n" . site_header('home', $lang) . "\n"
        . $main . "\n"
        . site_footer($lang) . "\n"
        . '    <script src="/assets/texyla/texyla.js"></script>' . "\n</body>\n</html>\n";
}