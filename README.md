# Texyla — web

Prezentační web knihovny [texyla/texyla](https://packagist.org/packages/texyla/texyla).

## Struktura

```
texyla-web/
├── bin/publish-assets.php   # kopíruje assety z vendor/ do public/assets/texyla
├── bin/build-docs.php       # generuje dokumentaci z Markdownu (PHP 8.4+)
├── demo/demo.txt            # ukázkový Texy text (mimo docroot)
├── src/                     # layout a generátor dokumentace
├── public/                  # document root
│   ├── index.php            # landing + živé demo
│   ├── endpoint.php         # AJAX náhled
│   ├── dokumentace/         # vygenerovaná dokumentace (cs)
│   ├── en/docs/             # vygenerovaná dokumentace (en)
│   └── assets/              # site.css + publikované assety Texyly
├── vendor/
└── composer.json
```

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
