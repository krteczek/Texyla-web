<?php

declare(strict_types=1);

/** Úvodní (prezentační) stránka webu – společná pro češtinu i angličtinu. */

use Texyla\Config;
use Texy\Texy;

// Seznam dokumentace na úvodní stránce se generuje z registru DOCS.
require_once __DIR__ . '/docs.php';

/** Texty úvodní stránky. Hodnoty smí obsahovat HTML. */
function landing_texts(string $lang): array
{
    if ($lang === 'en') {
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
                    'Classic with the original icons (the default), Light and Modern. A theme changes the looks only, never the behaviour. The editor UI speaks English and Czech, and further languages load from language packs — Slovak ships as the first one.',
                ],
            ],
            'demoHeading' => 'Try Texyla',
            'demoNote' => 'Write some Texy! and click <strong>Preview</strong>. Switching the theme reloads the page.',
            'demoLabel' => 'Theme:',
            'demoAria' => 'Theme selection',
            'installHeading' => 'Installation',
            'installIntro' => 'Install the library with Composer, then publish the public files with one command. '
                . 'The library itself stays in <code>vendor/</code>; only the assets and the preview endpoint '
                . 'land in <code>public/texyla/</code>.',
            'step1' => '1. Prepare the textarea',
            'step2' => '2. Publish the assets and endpoint',
            'step3' => '3. Load the script',
            'step2Text' => 'The command copies the JavaScript, themes, icons and the generated '
                . '<code>texyla-endpoint.php</code> into <code>public/texyla/</code>. You never write the '
                . 'endpoint by hand, and re-running publish after an update keeps your edited files.',
            'hint' => 'The detailed guide, including configuration and the security ceiling, is in the '
                . '<a href="/en/docs/">documentation</a>.',
            'docsHeading' => 'Documentation',
            'docsNote' => 'You will no longer find information for version 1.x here. Texyla 2.0 is not '
                . 'backwards compatible, so the old guides have been removed; the '
                . '<a href="/en/docs/migration-2.0.html">migration guide</a> describes how to upgrade.',
        ];
    }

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
                'Classic s původními ikonami (výchozí), Light a Modern. Téma mění jen vzhled, nikdy chování. Rozhraní editoru mluví česky a anglicky, další jazyky se načítají z jazykových balíčků — první je slovenština.',
            ],
        ],
        'demoHeading' => 'Vyzkoušejte Texylu',
        'demoNote' => 'Napište Texy! a klikněte na <strong>Náhled</strong>. Téma se přepne přenačtením stránky.',
        'demoLabel' => 'Téma:',
        'demoAria' => 'Volba tématu',
        'installHeading' => 'Instalace',
        'installIntro' => 'Knihovnu nainstalujete přes Composer a veřejné soubory pak publikujete jedním příkazem. '
            . 'Samotná knihovna zůstává ve <code>vendor/</code>; do <code>public/texyla/</code> přijdou jen '
            . 'assety a endpoint pro náhled.',
        'step1' => '1. Připravte textarea',
        'step2' => '2. Publikujte assety a endpoint',
        'step3' => '3. Načtěte script',
        'step2Text' => 'Příkaz zkopíruje JavaScript, témata, ikony a vygenerovaný '
            . '<code>texyla-endpoint.php</code> do <code>public/texyla/</code>. Endpoint nikdy nepíšete ručně '
            . 'a opakované spuštění po aktualizaci vaše upravené soubory zachová.',
        'hint' => 'Podrobný návod včetně konfigurace a bezpečnostního stropu najdete '
            . 'v <a href="/dokumentace/">dokumentaci</a>.',
        'docsHeading' => 'Dokumentace',
        'docsNote' => 'Informace k verzi 1.x tu už nenajdete. Texyla 2.0 není zpětně kompatibilní, '
            . 'proto jsme staré návody odstranili; přechod popisuje '
            . '<a href="/dokumentace/migration-2.0.html">migrační příručka</a>.',
    ];
}

/** Téma zvolené v query stringu. */
function landing_theme(): string
{
    $themes = ['classic', 'light', 'modern'];
    $requested = $_GET['theme'] ?? null;

    return is_string($requested) && in_array($requested, $themes, true) ? $requested : 'classic';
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
            'emoticon',
        ],
        'config' => [
            'locale' => $lang,
            'typography' => true,
            'mergeLines' => true,
            'headingTop' => 3,
        ],
    ]);

    $themeFile = dirname(__DIR__) . '/public/texyla/themes/' . $theme . '/theme.css';
    $assetsVersion = is_file($themeFile) ? (string) filemtime($themeFile) : '';

    $attributes = Texyla\editor()->getAttributes(
        $texy,
        '/texyla/texyla-endpoint.php',
        $theme,
        '/texyla',
        $assetsVersion,
        language: $lang,
        languageSwitch: true,
        // Cvičný limit počítadla bajtů jako v demu Texyly; demo text
        // má kolem 550 B, takže překročení jde snadno vyzkoušet.
        maxBytes: 1500,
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

    $docs = docs_landing_items($lang);

    $themeLinks = '';

    foreach (['classic' => 'Classic', 'light' => 'Light', 'modern' => 'Modern'] as $name => $label) {
        $isActive = $name === $theme;

        $themeLinks .= '<a href="?theme=' . rawurlencode($name) . '#' . $anchors['demo'] . '"'
            . ($isActive ? ' class="is-active" aria-current="true"' : '')
            . '>' . e($label) . '</a>';
    }

    $codeSample = <<<'PHP'
        &lt;?php
        require __DIR__ . '/vendor/autoload.php';

        $texy = new Texy\Texy();
        $texy->allowedSyntax['phrase/strong'] = true;
        $texy->allowedSyntax['phrase/em'] = true;

        $attributes = Texyla\editor()->getAttributes(
            $texy,
            '/texyla/texyla-endpoint.php',  // __ENDPOINT__
            'classic',                      // __THEME__
            '/texyla',                      // __ASSETS__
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

    $home = SITE_URL . site_home($lang);
    $otherLang = $lang === 'en' ? 'cs' : 'en';
    $otherHome = SITE_URL . site_home($otherLang);

    // Do heredocu nelze vložit volání funkce, proto se escapované hodnoty připraví předem.
    $demoAriaEsc = e($t['demoAria']);
    $demoTextEsc = e($demoText);

    $headExtra = '<link rel="canonical" href="' . $home . '">' . "\n    "
        . '<link rel="alternate" hreflang="' . $lang . '" href="' . $home . '">' . "\n    "
        . '<link rel="alternate" hreflang="' . $otherLang . '" href="' . $otherHome . '">' . "\n    "
        . '<link rel="alternate" hreflang="x-default" href="' . SITE_URL . '/">';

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
                <pre class="code"><code>vendor/bin/texyla publish</code></pre>
                <p>{$t['step2Text']}</p>

                <h3>{$t['step3']}</h3>
                <pre class="code"><code>&lt;script src="/texyla/texyla.js"&gt;&lt;/script&gt;</code></pre>

                <p class="hint">{$t['hint']}</p>
            </div>
        </section>

        <section class="section section-muted">
            <div class="container narrow">
                <h2>{$t['docsHeading']}</h2>
                <ul class="doc-list">{$docs}</ul>
                <p class="hint">{$t['docsNote']}</p>
            </div>
        </section>
    </main>
    HTML;

    return site_page(
        $t['title'],
        $t['description'],
        $main,
        'home',
        $lang,
        headExtra: $headExtra,
        og: [
            'title' => $t['ogTitle'],
            'description' => $t['ogDescription'],
            'url' => $home,
            'locale' => $t['ogLocale'],
        ],
        bodyEnd: '    <script src="' . asset_url('/texyla/texyla.js') . '"></script>',
        fullTitle: true,
    );
}
