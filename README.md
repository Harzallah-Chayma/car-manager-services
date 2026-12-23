# Car Manager Services

A lightweight PHP and MySQL web application for managing vehicle service reservations. It provides a client area for registration, login, service browsing, and booking, plus an administrative area for managing dashboard data, services, bookings, customers, and users.

## Features

- Client registration and authentication
- Role-based access for clients, staff, and administrators
- Service catalog browsing
- Vehicle service reservation creation and personal booking history
- Administrative dashboard
- Service and user CRUD
- Session-based authentication and flash messages
- Apache-friendly front-controller routing

## Tech Stack

- PHP 8.0 or newer
- MySQL or MariaDB
- PDO MySQL extension
- Apache with `mod_rewrite`
- Plain HTML, CSS, and server-rendered PHP templates

## Project Structure

```text
.
├── config.php              # Configuration, router, authentication, and app bootstrap
├── index.php               # Public front-controller entry point
├── .htaccess               # Apache rewrite rules
├── Controller/
│   ├── Client/             # Public and authenticated client actions
│   └── Admin/              # Administrative controllers
├── Model/
│   ├── Entity/             # Domain entities
│   └── Repository/         # Database repositories
├── View/
│   ├── client/             # Client templates
│   └── admin/              # Administration templates
└── sql/
    ├── init.sql            # Database schema and seed data
    └── 2025-10-17_add_role_column.sql
                            # Migration for role-based authentication
```

## Installation

### 1. Requirements

Install PHP 8.0+ with the PDO MySQL extension, MySQL or MariaDB, and Apache. Enable Apache's rewrite module:

```bash
sudo a2enmod rewrite
```

### 2. Deploy the application

Place the repository in an Apache-served directory, for example:

```text
/var/www/html/car-manager-services
```

Make sure Apache allows `.htaccess` overrides for that directory:

```apache
<Directory "/var/www/html/car-manager-services">
    AllowOverride All
</Directory>
```

Apache must be able to read and serve the project files. The application is also compatible with a PHP development server for local use.

### 3. Configure the database

Update the database values in `config.php` if they differ from the local defaults:

```php
const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'car_manager';
const DB_USER = 'root';
const DB_PASS = '';
```

Create the initial database and tables:

```bash
mysql -u root -p < sql/init.sql
```

For databases created before role-based authentication was introduced, apply the migration:

```bash
mysql -u root -p car_manager < sql/2025-10-17_add_role_column.sql
```

The initial script creates an administrator record:

```text
Email: admin@example.com
Password: admin123
```

Change the seed credentials before exposing the application to untrusted users.

### 4. Start the application

#### Apache

If the project is deployed as `/var/www/html/car-manager-services`, open:

```text
http://localhost/car-manager-services/
```

#### PHP development server

The included rewrite configuration is written for an Apache subdirectory. With PHP's built-in server, serve the project root and use the front controller:

```bash
php -S localhost:8000 index.php
```

Then open `http://localhost:8000/`.

## Application Routes

| Route | Access | Purpose |
|---|---|---|
| `/` | Public | Home page |
| `/client/services` | Public | Service catalog |
| `/client/register` | Public | Create a client account |
| `/client/login` | Public | Sign in |
| `/client/logout` | Authenticated | Sign out |
| `/client/booking` | Authenticated | Create a reservation |
| `/client/my-bookings` | Authenticated | View personal reservations |
| `/admin` | Staff or admin | Administration dashboard |
| `/admin/services` | Staff or admin | Manage services |
| `/admin/bookings` | Staff or admin | View reservations |
| `/admin/customers` | Staff or admin | View customers |
| `/admin/users` | Staff or admin | Manage users |

## Database Tables

- `users` stores account data and role/administrator information
- `vehicles` stores vehicles and their optional owners
- `services` stores the available vehicle services
- `reservations` stores customer, vehicle, service, date, and status information

The application upgrades legacy `is_admin` databases by automatically detecting the optional `role` column. New users receive the `client` role by default.
