# Texyla — web

Prezentační web knihovny [texyla/texyla](https://packagist.org/packages/texyla/texyla).

Web přijímá Texylu, jaká je: veřejné soubory i endpoint publikuje oficiální
příkaz `vendor/bin/texyla publish` do výchozího `public/texyla/`, platí výchozí
nastavení balíčku (včetně dodávaných `texyla-security.json`
a `texyla-emoticons.json`) a žádná vlastní publikační logika tu není.
Aktualizace na novou verzi Texyly je proto jen composer update a kontrola
dem. Ani dokumentace se negituje: generuje ji `build-docs` z Markdownu
v nainstalovaném balíčku, stejně jako publish generuje `public/texyla/`.

## Struktura

```
texyla-web/
├── bin/build-docs.php       # generuje dokumentaci z Markdownu (PHP 8.4+)
├── bin/check.php            # composer check: syntaxe, parita textů, registr DOCS
├── demo/demo.txt            # ukázkový Texy text pro demo (cs, mimo docroot)
├── demo/demo.en.txt         # ukázkový Texy text pro demo (en)
├── src/                     # layout, úvodní stránka a generátor dokumentace
├── public/                  # document root
│   ├── index.php            # česká úvodní stránka + živé demo
│   ├── en/index.php         # anglická úvodní stránka + živé demo
│   ├── texyla/              # generuje vendor/bin/texyla publish (mimo git):
│   │                        # texyla.js, témata, ikony, texyla.png,
│   │                        # toolbar.json a texyla-endpoint.php
│   ├── dokumentace/         # generuje bin/build-docs.php (cs, mimo git)
│   ├── en/docs/             # generuje bin/build-docs.php (en, mimo git)
│   └── assets/              # site.css a favicon webu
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

`composer install` i `composer update` po doběhnutí samy spustí
`vendor/bin/texyla publish` a generování dokumentace z Markdownu
v nainstalovaném balíčku přes `texy/markdown` (proto PHP 8.4+).
Samostatně lze spustit:

```bash
composer publish
composer build-docs
composer check   # syntaxe PHP, parita textů cs/en a registr dokumentace
```

Registr stránek dokumentace je jeden, `DOCS` v `src/docs.php`; seznam
dokumentace na úvodní stránce se z něj generuje. Když balíček přinese
novou stránku dokumentace, kterou registr nezná, `build-docs` selže
a řekne, kterou stránku do registru přidat.

## Aktualizace na novou verzi Texyly

Po vydání nové Texyly na Packagistu, lokálně:

```bash
# jen pokud nová verze překročí stávající constraint, zvedněte ho
# v composer.json
composer update texyla/texyla
```

Tím se aktualizuje `composer.lock`, publish přepíše `public/texyla/`
a dokumentace se přegeneruje (ta se negituje, zůstává jen na disku).
Zkontrolujte demo v obou jazycích, témata classic/light/modern
a dokumentaci, spusťte `composer check`, pak commitněte `composer.json`,
`composer.lock` a případné úpravy zdrojů a pushněte.

## Nasazení

Na serveru je web git checkout v `_sub/texyla/`, document root míří
na `public/`. `vendor/`, `demo/` a `composer.json` zůstávají mimo web.
Po pushi stačí na serveru:

```bash
git pull
composer install --no-dev
```

Lock je v gitu, takže `install`, ne `update`. Post-install skripty samy
spustí publish i generování dokumentace. Pořadí `git pull` →
`composer install --no-dev` je povinné: pull smaže staré sledované HTML
dokumentace (nově se negituje) a teprve následující install ji vygeneruje,
takže mezi oběma kroky dokumentace na webu krátce chybí. Nenechávejte
nasazení stát mezi nimi. Nakonec ověřte:

```bash
git status                        # musí být čistý
vendor/bin/texyla publish --check # musí vrátit 0, žádné *.new soubory
```

Při prvním nasazení této podoby navíc na serveru smažte starý generovaný
adresář `public/assets/texyla`, aby tam nezůstaly assety předchozí verze.
