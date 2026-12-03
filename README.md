# Products REST API (Laravel 13)

To samo API CRUD produktów co w `api_example`, ale na **Laravel 13** — maks. **5 endpointów**, OpenAPI/Swagger (Composer, code-first), Pint, Larastan.

## Stack

- Laravel **13** / PHP **8.3+** (`declare(strict_types=1)` w kodzie aplikacji)
- Eloquent + migracje / seeder
- Form Request + middleware `X-API-Key`
- Problem Details (RFC 9457) dla błędów API
- **Laravel Pint** – styl kodu
- **Larastan / PHPStan** – analiza statyczna
- **PHPUnit** – Feature + Unit (SQLite `:memory:`)
- **OpenAPI 3.1** (`zircote/swagger-php`) + **Swagger UI** (`swagger-api/swagger-ui`)

## Endpointy

| Metoda | Ścieżka | Auth | Opis |
|--------|---------|------|------|
| `GET` | `/api/v1/products` | nie | Lista (`page`, `per_page`, `q`, `sort`) |
| `GET` | `/api/v1/products/{id}` | nie | Szczegóły |
| `POST` | `/api/v1/products` | `X-API-Key` | Utwórz |
| `PUT` | `/api/v1/products/{id}` | `X-API-Key` | Pełna aktualizacja |
| `DELETE` | `/api/v1/products/{id}` | `X-API-Key` | Usuń |

## Szybki start (MySQL + Docker)

```bash
cd api_example_laravel
cp .env.example .env
php artisan key:generate
docker compose up -d
composer install
composer swagger-assets
php artisan migrate --seed
composer start
```

MySQL w Dockerze: host **`localhost:3308`** (żeby nie kolidować z `api_example` na 3307).

Serwer: [http://localhost:8081](http://localhost:8081)  
Swagger UI: [http://localhost:8081/swagger/](http://localhost:8081/swagger/)  
OpenAPI JSON: [http://localhost:8081/openapi.json](http://localhost:8081/openapi.json)

Postman: [POSTMAN.md](./POSTMAN.md)

### Przykłady cURL

```bash
curl -s http://localhost:8081/api/v1/products

curl -s -X POST http://localhost:8081/api/v1/products \
  -H "Content-Type: application/json" \
  -H "X-API-Key: dev-secret-key-change-me" \
  -d '{"name":"Telefon","description":"Demo","price":1999}'

curl -s http://localhost:8081/api/v1/products/1

curl -s -X PUT http://localhost:8081/api/v1/products/1 \
  -H "Content-Type: application/json" \
  -H "X-API-Key: dev-secret-key-change-me" \
  -d '{"name":"Telefon X","description":null,"price":1899.5}'

curl -s -o /nul -w "%{http_code}" -X DELETE http://localhost:8081/api/v1/products/1 \
  -H "X-API-Key: dev-secret-key-change-me"
```

## Testy i jakość

```bash
composer test          # PHPUnit (Feature + Unit)
composer pint          # Laravel Pint – formatowanie
composer pint:test     # Pint w trybie check
composer stan          # Larastan / PHPStan level 6
composer qa            # pint:test + stan + test
composer openapi       # opcjonalny eksport public/openapi.json
```

Testy **nie** wymagają MySQL — używają SQLite `:memory:`.

## Swagger / OpenAPI (Composer, code-first)

| Element | Rola |
|---------|------|
| `zircote/swagger-php` | Spec z atrybutów `#[OA\…]` |
| `swagger-api/swagger-ui` | Assety UI → `public/swagger-ui/` |
| `app/OpenApi/OpenApiSpec.php` | info, schematy, security |
| Atrybuty na `ProductController` | paths — nowy endpoint = nowy atrybut |
| `GET /openapi.json` | generacja na żywo |
| `GET /swagger/` | UI bez CDN |
| `composer swagger-assets` | kopia UI z `vendor/` (także po install/update) |

W UI: **Authorize** → `X-API-Key` → **Try it out**.

### Nowy endpoint

1. Metoda w `ProductService` (+ ewentualnie model/migracja).
2. Metoda w `ProductController` **z atrybutem** `#[OA\Get|Post|Put|Delete]`.
3. Trasa w `routes/api.php` (+ `api.key` przy mutacjach).
4. Form Request / walidacja.
5. Test Feature.
6. Podgląd w `/swagger/` (bez ręcznego YAML).

## Struktura (skrót)

```text
api_example_laravel/
├── app/
│   ├── Http/Controllers/Api/V1/ProductController.php
│   ├── Http/Controllers/DocsController.php
│   ├── Http/Middleware/EnsureApiKey.php
│   ├── Http/Requests/ProductWriteRequest.php
│   ├── Models/Product.php
│   ├── OpenApi/
│   └── Services/ProductService.php
├── routes/api.php
├── database/migrations|seeders|factories
├── scripts/publish-swagger-ui.php
├── phpstan.neon
├── docker-compose.yml          # MySQL :3308
└── composer.json               # pint, stan, swagger-*
```

## Uwagi

- Mutacje chronione API Key (`hash_equals`)
- Błędy API w stylu Problem Details
- `PUT` = pełna zamiana pól zapisu (`name`, `description`, `price`)
- Porty: API **8081**, MySQL host **3308** (obok vanilla `api_example`)
