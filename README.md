## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database, for example:

```sql
CREATE DATABASE sembark;
```

Then configure `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=sembark
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations and seed the super admin:

```bash
php artisan migrate --seed
php artisan serve
```

Default login:

- Email: `superadmin@example.com`
- Password: `password`

## Tests

```bash
php artisan test
```

## Demo Users


```bash
php artisan demo:user admin@example.com admin "Client Admin"
php artisan demo:user member@example.com member "Client Member"
```

Both users use password:

```text
password
```

## AI Usage

I used ChatGPT/Codex as a coding assistant for:

- Reading the assignment requirements from the provided PDF.
- Setting up the Laravel 10 project structure faster.
- Debugging local setup issues such as Composer install timeout, PHPUnit database configuration, and Laravel test app key.
- Drafting feature tests for the role/access rules.

The implementation decisions I focused on were the data model, role behavior, URL visibility rules, MySQL setup, and manual testing flow.
