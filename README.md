# Katalog akcí s registracemi návštěvníků

Laravel 13 aplikace: správa akcí (CRUD), veřejný seznam budoucích publikovaných akcí,
registrace návštěvníků z detailu akce, kontrola kapacity a filtr podle měsíce a místa.

## Datový model
- **Event**: `title`, `location`, `starts_at`, `capacity`, `published`
- **Registration**: `event_id`, `name`, `email`, `registered_at` (unikátní dvojice `event_id` + `email`)

## Spuštění
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```
- Veřejný seznam: `/`
- Správa akcí: `/admin/events` (**bez autentizace** – před nasazením přidejte middleware `auth`)

## Testy
```bash
php artisan test
```
Pokrývají neveřejné akce, duplicitní e-mail, plnou kapacitu, filtry a validace CRUD.

## Struktura
- `app/Models/Event.php` – scope `publicUpcoming`, `filter`, výpočet zbývající kapacity
- `app/Http/Controllers/RegistrationController.php` – registrace v transakci se zámkem řádku akce
- `resources/views/components/event-card.blade.php` – responzivní Blade komponenta karty akce
