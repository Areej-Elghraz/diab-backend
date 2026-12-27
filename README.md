# Diab Furniture - Laravel Backend

REST API for [Diab Furniture](https://diabfurniture.com), a furniture workshop in Damietta, Egypt. It serves the public product catalog and gives the admin secure endpoints to manage it.

## Features

- **Product catalog:** products and categories, with filtering by category and price range
- **Product images:** multiple images per product, with upload, update, and delete
- **Trash and restore:** soft delete, restore, and permanent delete for products
- **Site content:** banners, phone numbers, and social links
- **Authentication:** Laravel Sanctum access and refresh tokens, with login by email or username
- **Password reset:** hashed one-time passwords sent by email, with expiry and resend limits
- **Authorization:** admin middleware, token abilities, and a policy for each resource
- **Localization:** Arabic and English messages
- **Automatic cleanup:** a daily scheduled command removes orphaned product images

## Tech Stack

| Area | Technology |
|---|---|
| Framework | PHP 8.2+, Laravel 12 |
| Database | MySQL |
| Authentication | Laravel Sanctum |
| Testing | Pest |
| Deployment | GitHub Actions (FTP) |

## Getting Started

```bash
git clone https://github.com/Areej-Elghraz/diab-backend.git
cd diab-backend
composer install
cp .env.example .env
php artisan key:generate
```

Set your database and mail values in `.env`, then run:

```bash
php artisan migrate
php artisan storage:link
php artisan create:admin
php artisan serve
```

## Main Endpoints

| Method | Endpoint | Access |
|---|---|---|
| POST | `/api/login` | Public |
| POST | `/api/forget-password` | Public |
| GET | `/api/products` | Public |
| GET | `/api/categories` | Public |
| GET | `/api/products/{product}/images` | Public |
| POST | `/api/products` | Admin |
| POST | `/api/products/{product}/images` | Admin |
| PUT | `/api/products/restore/{id}` | Admin |

Example filter: `GET /api/products?category_id=1&min_price=1000&max_price=5000`

List every endpoint with `php artisan route:list --path=api`.

## Tests

Feature tests cover authentication, products, categories, images, banners, contact details, and the image cleanup command. They run on an in-memory SQLite database, which needs the `pdo_sqlite` PHP extension.

```bash
php artisan test
```

## Author

**Areej Elghraz** - Laravel Backend Developer
[GitHub](https://github.com/Areej-Elghraz) | areejelghraz@gmail.com
