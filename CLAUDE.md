# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

Red-Criminals (oorspronkelijk crimewar2004.com) is een PHP-browsergame uit circa 2004. Spelers kiezen een type (drugsdealers, wetenschappers of agenten), rekruteren volgelingen ("clicks"), kopen wapens, vallen andere spelers aan en vormen clans.

## Deployment

Er is geen build-stap. Kopieer de PHP-bestanden naar een Apache/PHP-webserver met een MySQL-database. Initialiseer de database met `MySQL.txt`.

Database-connectie staat hardcoded in `_include-config.php`:
- Host: `localhost`, gebruiker: `criminals`, wachtwoord: `1024`, database: `criminals`

## Architectuur

### Bootstrap-flow
Elke pagina (behalve `index.php` en `login.php`) begint met:
```php
include("_include-config.php");
if(! check_login()) { header("Location: login.php"); exit; }
```

`_include-config.php` doet bij elke request:
1. MySQL-verbinding opzetten
2. Session starten en `$data` vullen (alle velden van de ingelogde gebruiker als object)
3. IP-ban controleren
4. Cron-jobs uitvoeren indien `$UPDATE_DB` is gezet (uur/dag/week/maand/horserace)

`_include-funcs.php` bevat `check_login()`, die sessie én cookie valideert via de `[online]`-tabel.

### Cron-systeem
De cron wordt getriggerd vanuit `_include-config.php` wanneer een pagina `$UPDATE_DB = 1` instelt. MySQL `GET_LOCK` voorkomt race conditions. Cron-bestanden beveiligen zichzelf met `$cron_pass != "secretcronpassword"`.

### UI-versies
`index.php` stuurt naar `index-v1.php` of `index-v2.php` op basis van cookie `v`. Alle pagina's laden `css-v1.css` of `css-v2.css` afhankelijk van dezelfde cookie.

### Wapens via `eval()`
De `[weapons]`-tabel bevat kolommen `eval`, `error` en `max` met PHP-code die dynamisch wordt uitgevoerd in `shop.php` en `clanshop.php`. Dit is de kern van het wapensysteem — wil je een nieuw wapen toevoegen, dan gaat dat via een `INSERT` in die tabel.

### Spelertypen
`$data->type` bepaalt spelgedrag door de hele codebase:
- `1` = drugsdealer — 5% korting in de winkel
- `2` = wetenschapper — 5% bonus op aanval/verdediging
- `3` = agent — ontvangt bankinkomen, mag andere agenten niet aanvallen

`$data->clicks` = aantal gerekruteerde volgelingen. De vechtformule: `(attack + clicks*5) * rand(90,115)`.

### Admin
`admin.php` routeert op `$_GET['p']` naar vier sub-bestanden. Geen aparte authenticatielaag — admin-functionaliteit veronderstelt dat de aanroeper geautoriseerd is (dit wordt elders geregeld).

### Databasepatroon
Alle tabelnamen staan tussen rechte haken: `` `[users]` ``, `` `[clans]` `` etc. Input wordt gesaniteerd via `addslashes()` in `_include-config.php` — er zijn géén prepared statements. Wachtwoorden worden opgeslagen als ongezouten MD5.
