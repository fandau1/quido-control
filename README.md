# Quido Control

Webová aplikace pro vzdálené ovládání a správu přístupů do I/O modulů
[Papouch Quido](https://papouch.com/io-moduly/quido/) přes Ethernet.

<p align="center">
  <img src="docs/screenshots/quido-control-v1.0.0-dashboard.png" alt="Dashboard Quido Control" width="840">
</p>

Quido samo o sobě umí ovládat vstupy a výstupy, ale nezná uživatele ani role.
Quido Control vzniklo proto, aby šlo určit, kdo co smí ovládat – přidává
přihlášení, role a oprávnění pro jednotlivé vstupy a výstupy. Běží na serveru
v místní síti a s Quidy komunikuje přes jejich HTTP/XML rozhraní.

## Co umí

- Dashboard s výběrem zařízení, stavem vstupů (`din`), výstupů (`dout`)
  a teploty (`temp`) – včetně čítačů impulzů.
- Ovládání výstupů pulzem přímo z prohlížeče.
- Automatické obnovování stavu (8 s, po akci zrychleně 1 s).
- Uživatelé s rolemi `admin`/`user` a právy `r`, `w`, `rw` pro každé I/O.
- API tokeny přes Laravel Sanctum s evidencí IP a user-agenta.
- Administrace zařízení, uživatelů, tokenů a oprávnění.
- Instalovatelné PWA.

## Požadavky

- PHP 8.3+ (`pdo_sqlite`, `simplexml`, `mbstring`, `openssl`, `curl`)
- Composer
- Node.js 20.19+ nebo 22.12+ a npm
- Quido dostupné ze serveru (např. `http://192.168.1.50/fresh.xml`)

## Databáze

Výchozí databáze je **SQLite** – data se ukládají do souboru
`database/database.sqlite` a není potřeba instalovat databázový server.
Při ruční instalaci se ujistěte, že soubor existuje.

## Instalace

```bash
git clone https://github.com/fandau1/quido-control.git
cd quido-control

composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate

php artisan migrate --seed
npm install
npm run build

php artisan serve
```

Aplikace poběží na `http://127.0.0.1:8000`. Zkráceně lze použít
`composer setup` a poté `php artisan db:seed`.

Seeder vytvoří administrátora `admin` s výchozím heslem `quido`. Po prvním
přihlášení si heslo změňte v administraci v sekci **Users**.

## Přidání Quida

1. Přihlaste se do administrace na `/admin/login`.
2. V **Devices → Add device** vyplňte název, namespace (bez mezer) a IP adresu
   zařízení (případně celou URL včetně `http://`).
3. Aplikace sama načte `fresh.xml` a zaeviduje vstupy, výstupy a teplotní čidla.
4. V **Permissions** nastavte uživatelům práva k jednotlivým I/O.

<p align="center">
  <img src="docs/screenshots/quido-control-v1.0.0-admin.png" alt="Administrace a oprávnění" width="840">
</p>

## Testy

```bash
composer test        # nebo php artisan test
```

Testy běží nad SQLite v paměti, takže nepotřebují databázový server ani
nezasahují do vývojové databáze.

## Nasazení

Repozitář obsahuje skript `deploy.sh` pro nasazení na Linuxový server:

```bash
./deploy.sh
```

Skript postupně:

1. nainstaluje produkční PHP závislosti (`composer install --no-dev`),
2. nainstaluje npm balíčky a sestaví frontend (`npm ci`, `npm run build`),
3. vyčistí cache a spustí migrace (`php artisan migrate --force`),
4. obnoví config, route a view cache,
5. nastaví práva pro `storage` a `bootstrap/cache`.

Předpoklady: webový server míří do složky `public/`, běží na něm PHP 8.3+
a složky `storage` a `bootstrap/cache` jsou zapisovatelné. Soubor `.env`
musí na serveru existovat (necommituje se) a obsahovat vygenerovaný `APP_KEY`.

Pro produkci v `.env` nastavte:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://quido.example.com
```

Poté můžete spustit `php artisan optimize` pro obnovení cache. `.env` ani
databázové soubory nikdy necommitujte.

## Odkazy

- [Papouch Quido](https://papouch.com/io-moduly/quido/)
- [Laravel dokumentace](https://laravel.com/docs)
- [Vue 3 dokumentace](https://vuejs.org/)
