# Texyla — web

Prezentační web knihovny [texyla/texyla](https://packagist.org/packages/texyla/texyla).

## Struktura

```
texyla-web/
├── bin/publish-assets.php   # kopíruje assety z vendor/ do public/assets/texyla
├── bin/build-docs.php       # generuje dokumentaci z Markdownu (PHP 8.4+)
├── demo/demo.txt            # ukázkový Texy text pro demo (cs, mimo docroot)
├── demo/demo.en.txt         # ukázkový Texy text pro demo (en)
├── src/                     # layout, úvodní stránka a generátor dokumentace
├── public/                  # document root
│   ├── index.php            # česká úvodní stránka + živé demo
│   ├── en/index.php         # anglická úvodní stránka + živé demo
│   ├── endpoint.php         # AJAX náhled
│   ├── dokumentace/         # vygenerovaná dokumentace (cs)
│   ├── en/docs/             # vygenerovaná dokumentace (en)
│   └── assets/              # site.css + publikované assety Texyly
├── vendor/
└── composer.json
```

Web je dvojjazyčný: čeština na `/`, angličtina na `/en/`. Přepínač jazyka je
v hlavičce, dokumentace se páruje stránka na stránku (`/dokumentace/x.html`
↔ `/en/docs/x.html`).

## Lokální spuštění

```bash
composer install
php -S localhost:8000 -t public
```

nebo v Laragonu nastavte document root na `public/`.

Dokumentace se generuje z Markdownu v nainstalovaném balíčku přes
`texy/markdown` (proto potřebuje PHP 8.4+):

```bash
composer build-docs
```

Composer ji přegeneruje i po `install`/`update`.

## Nasazení

Document root musí mířit na `public/`. `vendor/`, `demo/` a `composer.json`
zůstávají mimo web. Assety publikujte přes:

```bash
composer publish-assets
```
