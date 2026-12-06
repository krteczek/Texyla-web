<?php

declare(strict_types=1);

define('TEXYLA_ENTRY', true);

require __DIR__ . '/../vendor/autoload.php';

use Texyla\Config;
use Texy\Texy;

$themes = ['default', 'classic', 'modern'];
$theme = 'default';

if (isset($_GET['theme']) && is_string($_GET['theme']) && in_array($_GET['theme'], $themes, true)) {
    $theme = $_GET['theme'];
}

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
        'locale' => 'cs',
        'typography' => true,
        'mergeLines' => true,
        'headingTop' => 3,
    ],
]);

$themeFile = __DIR__ . '/assets/texyla/themes/' . $theme . '/theme.css';
$assetsVersion = is_file($themeFile) ? (string) filemtime($themeFile) : '';

$attributes = Texyla\editor()->getAttributes(
    $texy,
    'endpoint.php',
    $theme,
    'assets/texyla',
    $assetsVersion,
);

$demoText = file_get_contents(__DIR__ . '/../demo/demo.txt');

if ($demoText === false) {
    $demoText = '';
}

$attributeString = '';

foreach ($attributes as $attr => $value) {
    $attributeString .= ' ' . $attr . '="' . $value . '"';
}

$themeNames = [
    'default' => 'Default',
    'classic' => 'Classic',
    'modern' => 'Modern',
];
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Texyla — pohodlný editor pro Texy!</title>
    <meta name="description" content="Texyla je univerzální editor pro Texy! 4 s náhledem HTML. PHP knihovna a vanilla JavaScript, bez závislosti na frameworku.">
    <meta property="og:title" content="Texyla — pohodlný editor pro Texy!">
    <meta property="og:description" content="Univerzální editor pro Texy! 4 s náhledem HTML. PHP knihovna a vanilla JavaScript.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://texyla.krteczek.cz/">
    <link rel="icon" type="image/png" href="assets/favicon.png">
    <link rel="stylesheet" href="assets/site.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="/" aria-label="Texyla – domů">
                <img src="assets/texyla/texyla.png" alt="Texyla" width="90" height="36">
            </a>
            <nav class="site-nav">
                <a href="#vlastnosti">Vlastnosti</a>
                <a href="#demo">Demo</a>
                <a href="#instalace">Instalace</a>
                <a href="/dokumentace/">Dokumentace</a>
                <a class="nav-github" href="https://github.com/krteczek/Texyla">GitHub</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-inner">
                <div class="hero-text">
                    <p class="eyebrow">Texy! 4 · PHP 8.4+ · vanilla JavaScript</p>
                    <h1>Pohodlný editor pro Texy!</h1>
                    <p class="lead">
                        Texyla obalí obyčejnou <code>&lt;textarea&gt;</code> nástrojovou lištou,
                        dialogy a živým náhledem. Nemusíte si pamatovat syntaxi — stačí klikat.
                    </p>
                    <p class="hero-actions">
                        <a class="button" href="#demo">Vyzkoušet</a>
                        <a class="button button-secondary" href="#instalace">Nainstalovat</a>
                    </p>
                </div>
                <div class="hero-art" aria-hidden="true">
                    <div class="mock-window">
                        <div class="mock-bar"><span></span><span></span><span></span></div>
                        <div class="mock-toolbar">
                            <span>B</span><span><em>I</em></span><span>H1</span><span>@</span><span>„ “</span>
                        </div>
                        <div class="mock-text">
                            <p><strong>Texyla</strong> je editor pro <em>Texy!</em> 4.</p>
                            <p>Nahoře je lišta, dole náhled.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="vlastnosti" class="section">
            <div class="container">
                <h2>Co Texyla umí</h2>
                <div class="features">
                    <article class="feature">
                        <h3>Lišta a dialogy</h3>
                        <p>Tlačítka pro formátování, odkazy, tabulky, obrázky i bloky kódu. Všechno přes dialogy s validací.</p>
                    </article>
                    <article class="feature">
                        <h3>Živý náhled</h3>
                        <p>Náhled se počítá na serveru přes Texy, takže odpovídá skutečnému výstupu — včetně zdrojového HTML.</p>
                    </article>
                    <article class="feature">
                        <h3>Bez závislostí</h3>
                        <p>Vanilla JavaScript, žádné jQuery ani framework. Jediný soubor <code>texyla.js</code>.</p>
                    </article>
                    <article class="feature">
                        <h3>Konfigurace z PHP</h3>
                        <p>Co povolí Texy, to nabídne i editor. Konfigurace se přenáší jako JSON a server ji může jen zúžit.</p>
                    </article>
                    <article class="feature">
                        <h3>Více instancí</h3>
                        <p>Na stránce může být libovolný počet editorů, každý s vlastním nastavením a izolovanými chybami.</p>
                    </article>
                    <article class="feature">
                        <h3>Témata</h3>
                        <p>Default, Classic s původními ikonami a Modern. Téma mění jen vzhled, nikdy chování.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="demo" class="section section-demo">
            <div class="container">
                <div class="section-head">
                    <h2>Vyzkoušejte Texylu</h2>
                    <p class="section-note">Napište Texy! a klikněte na <strong>Náhled</strong>. Téma se přepne přenačtením stránky.</p>
                </div>

                <div class="demo-bar">
                    <span class="demo-label">Téma:</span>
                    <nav class="theme-switch" aria-label="Volba tématu">
                        <?php foreach ($themeNames as $name => $label): ?>
                            <a
                                href="?theme=<?= rawurlencode($name) ?>#demo"
                                class="<?= $name === $theme ? 'is-active' : '' ?>"
                                <?= $name === $theme ? 'aria-current="true"' : '' ?>
                            ><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
                        <?php endforeach ?>
                    </nav>
                </div>

                <textarea class="texyla" rows="16"<?= $attributeString ?>><?= htmlspecialchars($demoText, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></textarea>
            </div>
        </section>

        <section id="instalace" class="section">
            <div class="container narrow">
                <h2>Instalace</h2>
                <p>Knihovnu nainstalujete přes Composer. Do veřejného docrootu pak publikujete jen statické
                   assety a vlastní HTTP endpoint — samotná knihovna zůstává ve <code>vendor/</code>.</p>

                <pre class="code"><code>composer require texyla/texyla</code></pre>

                <h3>1. Připravte textarea</h3>
                <pre class="code"><code>&lt;?php
define('TEXYLA_ENTRY', true);
require __DIR__ . '/vendor/autoload.php';

$texy = new Texy\Texy();
$texy->allowedSyntax['phrase/strong'] = true;

$attributes = Texyla\editor()->getAttributes(
    $texy,
    'endpoint.php',   // URL AJAX endpointu
    'default',        // téma
    'assets/texyla',  // veřejná URL cesta k assetům
);
?&gt;

&lt;textarea name="content" &lt;?php foreach ($attributes as $attr =&gt; $value): ?&gt;
    &lt;?= $attr ?&gt;="&lt;?= $value ?&gt;"
&lt;?php endforeach ?&gt;&gt;&lt;/textarea&gt;</code></pre>

                <h3>2. Vytvořte endpoint</h3>
                <pre class="code"><code>&lt;?php
define('TEXYLA_ENTRY', true);
require __DIR__ . '/vendor/autoload.php';
(new Texyla\Endpoint())-&gt;handle();</code></pre>

                <h3>3. Publikujte assety</h3>
                <p>Zkopírujte z balíčku <code>Texyla/Js/texyla.js</code>, <code>Texyla/themes/</code>
                   a <code>Texyla/texyla.png</code> do veřejné cesty, kterou předáte jako
                   <code>$assetsBaseUrl</code>.</p>

                <p class="hint">Podrobný návod včetně konfigurace a bezpečnostního stropu najdete
                   v <a href="/dokumentace/">dokumentaci</a>.</p>
            </div>
        </section>

        <section class="section section-muted">
            <div class="container narrow">
                <h2>Dokumentace</h2>
                <ul class="doc-list">
                    <li><a href="/dokumentace/api.html">Veřejné API</a> — <code>Editor</code>, <code>Config</code>, <code>Endpoint</code></li>
                    <li><a href="/dokumentace/configuration.html">Konfigurace</a> — jak nastavit Texy přes JSON</li>
                    <li><a href="/dokumentace/editor.html">Editor a toolbar</a> — tlačítka, dialogy, témata</li>
                    <li><a href="/dokumentace/json-contract.html">JSON kontrakt</a> — komunikace JS ↔ PHP</li>
                    <li><a href="/dokumentace/security.html">Bezpečnost</a> — limity a serverový strop</li>
                    <li><a href="/en/docs/">English documentation</a></li>
                </ul>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>
                © <?= date('Y') ?> Petr Vaněk ·
                <a href="https://github.com/krteczek/Texyla">GitHub</a> ·
                <a href="https://github.com/krteczek/Texyla/blob/main/LICENSE">MIT</a> ·
                <a href="https://www.krteczek.cz">krteczek.cz</a>
            </p>
            <p class="muted">Texy! je projekt <a href="https://texy.deegee.dev/">deegee.dev</a>.</p>
        </div>
    </footer>

    <script src="assets/texyla/texyla.js"></script>
</body>
</html>
