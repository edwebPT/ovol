# OVOL Exercício

**OVOL Exercício** is a Laravel-based web application built for managing authentication, products, customers, carts, and orders.
It uses **Laravel 13**, **Sanctum** for authentication, **MariaDB** as the database, **Redis** for queue processing, and **Vite + Tailwind CSS** for frontend assets.

---

## Table of Contents

- [Project Overview](#project-overview)
- [Main Features](#main-features)
- [Technology Stack](#technology-stack)
- [Project Requirements](#project-requirements)
- [Architecture Overview](#architecture-overview)
- [API Documentation](#api-documentation)
- [Web Routes](#web-routes)
- [Installation From Scratch](#installation-from-scratch)
- [Running the Project](#running-the-project)
- [Useful Commands](#useful-commands)
- [Adding Changes Later](#adding-changes-later)
- [Testing](#testing)
- [Build for Production](#build-for-production)
- [Troubleshooting](#troubleshooting)
- [License](#license)

---

## Project Overview

This project is a full-stack Laravel application focused on a commerce workflow:

- user registration and login
- role-based access control
- product management
- customer listing
- cart actions
- order creation and order status updates
- API endpoints protected by Laravel Sanctum
- background jobs for asynchronous processing
- real-time/event-oriented structure for future expansion

The application is designed to support both **API usage** and **web views**.

---

## Main Features

### Authentication
- Register new users
- Login with token-based authentication
- Logout
- Retrieve authenticated user profile

### Roles and Authorization
- Admin-only operations
- Admin + client access for shared resources
- Route protection with middleware

### Product Management
- List products
- Show product details
- Create products
- Update products

### Customer Management
- Admin can list customers

### Orders
- List orders
- Create orders
- View order details
- Update order status

### Cart
- Add items to cart
- View cart
- Remove items from cart

### Background Processing
- Job-based asynchronous processing for application tasks

### Frontend Asset Pipeline
- Vite for fast builds
- Tailwind CSS for styling

---

## Technology Stack

### Backend
- **PHP 8.3**
- **Laravel 13**
- **Laravel Sanctum**
- **Redis** for queue connection
- **MariaDB**

### Frontend
- **Vite**
- **Tailwind CSS 4**
- **laravel-vite-plugin**
- **concurrently**

### Testing and Quality
- **PHPUnit**
- **Laravel Pint**
- **Mockery**
- **Faker**

### Additional Tools
- **laravel-echo-server** for real-time/event-driven capabilities
- **Tinker** for interactive debugging
- **Pail** for log monitoring

---

## Project Requirements

Before running the project, make sure the following are installed:

### Required Software
- PHP **8.3 or higher**
- Composer
- Node.js and npm
- MariaDB
- Redis
- Git

### Recommended
- A local web server or Laravel's built-in server
- A terminal capable of running multiple processes

### PHP Extensions
- OpenSSL
- PDO
- Mbstring
- Tokenizer
- XML
- Ctype
- JSON
- BCMath
- Fileinfo

---

## Architecture Overview

The application follows a standard Laravel structure.

### Backend structure
- **Controllers**: handle HTTP requests
- **Requests**: validate request data
- **Services**: contain business logic
- **Jobs**: process background tasks
- **Events**: dispatch event-driven actions
- **Models**: represent database records
- **DTOs**: transfer structured data
- **Filters**: help build flexible queries
- **Providers**: register application services

### Application areas
- **Auth**: register/login/logout
- **Products**: catalog and product administration
- **Customers**: customer administration
- **Orders**: order lifecycle
- **Cart**: shopping cart actions

---

## API Documentation

### Base API Rules

- Base version prefix: **`/api/v1`**
- Most protected endpoints require:
    - `Authorization: Bearer <token>`
- Authentication is handled through **Laravel Sanctum**
- Role-based access:
    - `admin`
    - `client`
    - `admin,client`

### Response Format

The API returns JSON responses.

Common status codes:
- **200 OK** for successful reads/updates
- **201 Created** for successful resource creation
- **401 Unauthorized** when authentication is missing or invalid
- **403 Forbidden** when the role is not allowed
- **404 Not Found** when a resource is missing
- **422 Unprocessable Entity** for validation errors

---

### Authentication

#### Register
- **POST** `/api/v1/auth/register`
- Creates a new user account.
- Expected behavior:
    - validate registration payload
    - create the user
    - assign default role if needed
    - return auth result or user data

#### Login
- **POST** `/api/v1/auth/login`
- Authenticates a user and returns a Sanctum token.
- Expected behavior:
    - validate credentials
    - issue token on success
    - return role/user information

#### Logout
- **POST** `/api/v1/auth/logout`
- Invalidates the current authenticated session/token.
- Authentication required.

---

### Current User

#### Me
- **GET** `/api/v1/me`
- Returns the authenticated user profile.
- Authentication required.

---

### Products

#### List Products
- **GET** `/api/v1/products`
- Access: `admin` or `client`

#### Show Product
- **GET** `/api/v1/products/{id}`
- Access: `admin` or `client`

#### Create Product
- **POST** `/api/v1/products`
- Access: `admin` only

#### Update Product
- **PATCH** `/api/v1/products/{id}`
- Access: `admin` only

---

### Customers

#### List Customers
- **GET** `/api/v1/customers`
- Access: `admin` only

---

### Orders

#### List Orders
- **GET** `/api/v1/orders`
- Access: `admin` or `client`

#### Create Order
- **POST** `/api/v1/orders`
- Access: `admin` or `client`

#### Show Order
- **GET** `/api/v1/orders/{id}`
- Access: `admin` or `client`

#### Update Order Status
- **PATCH** `/api/v1/orders/{id}/status`
- Access: `admin` only

Typical order statuses:
- confirmed
- processing
- shipped
- completed
- cancelled

---

## Web Routes

The web layer provides pages and actions intended for browser use:
- login page
- shop page
- product detail page
- orders page
- order detail page
- cart add action
- cart view
- cart remove action

---

## Installation From Scratch

This guide assumes a clean machine with **no Laravel installed**.

### 1. Install system dependencies

#### PHP 8.3
```bash
php -v
```

#### Composer
```bash
composer -V
```

#### Node.js and npm
```bash
node -v
npm -v
```

#### MariaDB
Install MariaDB and make sure the service is running.

#### Redis
Install Redis and ensure it is running.

#### Git
```bash
git --version
```

---

### 2. Clone the repository
```bash
git clone <repository-url> ovol-exercicio
cd ovol-exercicio
```

---

### 3. Install PHP dependencies
```bash
composer install
```

---

### 4. Create the environment file
```bash
cp .env.example .env
```

---

### 5. Generate the application key
```bash
php artisan key:generate
```

---

### 6. Configure the database

Open `.env` and set MariaDB credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ovol_exercicio
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database:
```sql
CREATE DATABASE ovol_exercicio;
```

---

### 7. Configure Redis

In `.env`:
```env
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

---

### 8. Run database migrations
```bash
php artisan migrate
```

Optional seed data:
```bash
php artisan db:seed
```

---

### 9. Install frontend dependencies
```bash
npm install
```

---

### 10. Build frontend assets

Development:
```bash
npm run dev
```

Production:
```bash
npm run build
```

---

### 11. Start the Laravel server
```bash
php artisan serve
```

Default URL:
```
http://127.0.0.1:8000
```

---

## Running the Project

### Development mode (separate terminals)
```bash
php artisan serve
npm run dev
php artisan queue:listen --tries=1 --timeout=0
php artisan pail --timeout=0
```

### Combined dev workflow
```bash
composer run dev
```

Starts:
- Laravel server
- queue listener
- log viewer
- Vite dev server

---

## Useful Commands

### Laravel
```bash
php artisan optimize
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
php artisan migrate
php artisan migrate:fresh
php artisan tinker
php artisan test
```

### Composer
```bash
composer install
composer update
composer dump-autoload
```

### NPM
```bash
npm install
npm run dev
npm run build
```

### Code style
```bash
./vendor/bin/pint
```

---

## Adding Changes Later

### 1. Pull latest changes
```bash
git pull
```

### 2. Reinstall dependencies if needed
```bash
composer install
npm install
```

### 3. Run migrations if DB changed
```bash
php artisan migrate
```

### 4. Rebuild frontend assets if UI changed
```bash
npm run build
```

### 5. Clear caches if config/routes changed
```bash
php artisan optimize:clear
```

### 6. Restart long-running processes
Restart if you changed:
- jobs
- events
- queue logic
- config
- environment values

Restart:
- `php artisan serve`
- queue workers/listeners
- Vite dev server

### 7. Safe update order
1. update code
2. run tests
3. run migrations if needed
4. rebuild assets
5. verify in browser
6. commit changes

---

## Testing

Run the full suite:
```bash
php artisan test
```

Run a specific file:
```bash
php artisan test tests/Feature/ExampleTest.php
```

---

## Build for Production

### 1. Install dependencies
```bash
composer install --no-dev --optimize-autoloader
npm install
```

### 2. Build assets
```bash
npm run build
```

### 3. Optimize Laravel
```bash
php artisan optimize
```

### 4. Run migrations
```bash
php artisan migrate --force
```

### 5. Production `.env`
- `APP_ENV=production`
- `APP_DEBUG=false`
- correct DB credentials
- correct Redis credentials
- correct `APP_URL`

---

## Troubleshooting

### Composer fails
- verify PHP 8.3
- verify required PHP extensions
- clear Composer cache

### npm install fails
```bash
rm -rf node_modules package-lock.json
npm install
```

### Migration errors
- verify MariaDB is running
- verify database name/credentials
- ensure database exists

### Queue jobs not running
- verify Redis is running
- verify `QUEUE_CONNECTION=redis`
- restart queue listener

### Asset issues
- restart Vite
- rebuild assets
- clear browser cache

---

## License

This project follows the Laravel ecosystem conventions and uses open-source dependencies.
Refer to the repository license for the exact terms.
```
