# Laravel Translation API

A fully-featured **Translation Management API** built with **Laravel 12**, supporting:

- CRUD operations for translations
- Filtering by key, locale, and tags
- Pagination
- Export translations by locale
- Caching for faster responses
- Authentication via **Laravel Sanctum**
- Swagger / OpenAPI documentation

---

## Features

- **Secure endpoints**: All endpoints are protected using Laravel Sanctum.
- **Flexible filters**: Filter translations by `translation_key`, `locale`, and `tags`.
- **Pagination**: Supports `page` and `per_page` query parameters.
- **Caching**: Responses are cached for 60 seconds for better performance.
- **Swagger Integration**: Full OpenAPI documentation available for testing.

---

## Setup Instructions (Docker)

### 1. Clone the repository

```bash
git clone <your-repo-url>
cd <your-repo-folder>
```

### 2. Build and start Docker containers

```bash
docker-compose up -d --build
```

### 3. Install PHP dependencies

```bash
docker-compose exec app composer install
```

### 4. Environment setup

Copy the `.env` example and configure your database (Docker service name as host):

```bash
docker-compose exec app cp .env.example .env
```

Update database credentials in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=translation_service
DB_USERNAME=root
DB_PASSWORD=
DB_SSL=false
```

Generate app key:

```bash
docker-compose exec app php artisan key:generate
```

### 5. Migrate and seed database

```bash
docker-compose exec app php artisan migrate --seed
```

### 6. Serve the application (optional)

The app is served automatically via Docker, but you can also run:

```bash
docker-compose exec app php artisan serve --host=0.0.0.0 --port=8000
```

Access API at: `http://localhost:8000/api`

---

## Authentication

This API uses **Laravel Sanctum** for authentication.

### Generate API token for testing

```php
$user = \App\Models\User::first();
$token = $user->createToken('swagger-token')->plainTextToken;
```

Use this token in **Swagger UI** or as a **Bearer token** in headers:

```
Authorization: Bearer <token>
```

---

## API Documentation (Swagger/OpenAPI)

Swagger is integrated using **OpenAPI annotations**.
Visit `/api/documentation` (or your configured route) to see full docs and test endpoints.

---

## Design Choices

1. **Service Layer (`TranslationService`)**
    - Keeps controllers clean
    - Handles all business logic for translations
    - Supports filtering, pagination, and caching

2. **Repository Pattern**
    - Handles database queries
    - Separates data access from business logic

3. **Caching**
    - Reduces database queries on repeated requests
    - Uses a unique key based on filters

4. **Validation**
    - All `store` and `update` requests are validated to prevent bad data
    - Returns clear error messages (422 response)

5. **Swagger / OpenAPI**
    - Every endpoint is fully documented
    - Supports testing directly from Swagger UI

6. **Error Handling**
    - Try/catch blocks ensure the API never crashes
    - Returns consistent JSON responses with status codes

7. **Dockerized Setup**
    - PHP, MySQL, and Swagger are containerized for consistent environment
    - Easy to start with `docker-compose up -d`

---

## Example Endpoints

- `POst /api/login` - Login with email and passoword
- `GET /api/translations` – Get translations with filters and pagination
- `POST /api/translations` – Create a new translation
- `GET /api/translations/{id}` – Fetch a single translation
- `PUT /api/translations/{id}` – Update a translation
- `GET /api/translations/export/{locale}` – Export translations by locale

---
