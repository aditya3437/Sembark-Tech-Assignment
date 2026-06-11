# Local Setup

## Clone the Repository

```bash
git clone https://github.com/aditya3437/Sembark-Tech-Assignment.git
cd Sembark-Tech-Assignment
```

## Install Dependencies

```bash
composer install
cp .env.example .env
php artisan key:generate
```

## Create Database

Create a MySQL database, for example:

```sql
CREATE DATABASE sembark;
```

Then configure your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=sembark
DB_USERNAME=root
DB_PASSWORD=
```

## Run Migrations and Seed Data

Run the following command to migrate the database and seed the Super Admin user:

```bash
php artisan migrate --seed
php artisan serve
```

## Default Login Credentials

* **Email:** `superadmin@example.com`
* **Password:** `password`

## Run Tests

```bash
php artisan test
```

## Create Demo Users

Run the following commands to create demo users:

### Admin User

```bash
php artisan demo:user admin@example.com admin "Client Admin"
```

### Member User

```bash
php artisan demo:user member@example.com member "Client Member"
```

### Demo User Password

Both demo users use the following password:

```text
password
```
