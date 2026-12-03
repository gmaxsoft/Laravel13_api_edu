# Testowanie API w Postmanie (Laravel)

Przewodnik dla **5 endpointów** Products API na Laravel 13.

## 1. Uruchom API lokalnie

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

```text
http://localhost:8081
```

Klucz API (domyślnie):

```text
dev-secret-key-change-me
```

## 2. Zmienne kolekcji

| Variable    | Wartość                          |
|-------------|----------------------------------|
| `baseUrl`   | `http://localhost:8081`          |
| `apiKey`    | `dev-secret-key-change-me`       |
| `productId` | *(uzupełnisz po POST)*           |

Header mutacji: `X-API-Key` = `{{apiKey}}`.

## 3. Requesty

### GET lista

`GET {{baseUrl}}/api/v1/products?page=1&per_page=20&sort=id`

Opcjonalnie: `q`, `sort` (`id|name|price|-id|-name|-price`).

### GET szczegóły

`GET {{baseUrl}}/api/v1/products/{{productId}}`

### POST utwórz

`POST {{baseUrl}}/api/v1/products`  
Headers: `Content-Type: application/json`, `X-API-Key: {{apiKey}}`

```json
{
  "name": "Telefon",
  "description": "Smartfon demo",
  "price": 1999
}
```

Zapisz `id` z odpowiedzi do `productId`.

### PUT aktualizacja

`PUT {{baseUrl}}/api/v1/products/{{productId}}`  
Headers jak przy POST.

```json
{
  "name": "Telefon X",
  "description": null,
  "price": 1899.5
}
```

### DELETE

`DELETE {{baseUrl}}/api/v1/products/{{productId}}`  
Header: `X-API-Key: {{apiKey}}`  
Oczekiwany status: **204**.

## 4. Negatywne

| Case | Oczekiwanie |
|------|-------------|
| POST bez API Key | `401` + `application/problem+json` |
| POST z pustym `name` / ujemnym `price` | `422` + `errors` |
| GET nieistniejącego id | `404` |

## 5. Swagger zamiast Postmana

[http://localhost:8081/swagger/](http://localhost:8081/swagger/) → **Authorize** → **Try it out**.
