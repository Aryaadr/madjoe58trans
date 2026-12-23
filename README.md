# Madjoe58trans — Car Rental Web Application

A Laravel-based web application for car rental management, including vehicle data and booking workflows. The project demonstrates server-rendered web development with Laravel and Blade.

## Key features

- Rental application dashboard.
- Vehicle data management.
- Booking workflow.
- Web interfaces built with Blade and Tailwind CSS.

## My contribution

I developed the rental web application interfaces, including dashboard, vehicle management and booking screens, using Blade and frontend tooling with Vite.

## Tech stack

| Technology | Purpose |
| --- | --- |
| PHP 8.2+ & Laravel 12 | Application framework |
| Blade | Server-rendered views |
| Tailwind CSS & Alpine.js | Interface styling and interactions |
| Vite | Frontend asset development and bundling |
| Composer & npm | Dependency management |

## Project structure

- `app/` — application code.
- `routes/` — application routes.
- `resources/` — views and frontend resources.
- `database/` — migrations and database-related files.
- `public/` — web-accessible assets.
- `tests/` — application tests.

## Getting started

### Requirements

- PHP 8.2 or a compatible later release, with required PHP extensions.
- Composer, Node.js and npm.
- A dedicated local database supported by the application's configuration.

```bash
git clone https://github.com/Aryaadr/madjoe58trans.git
cd madjoe58trans
composer install
npm ci
```

Copy `.env.example` to `.env` (use `copy .env.example .env` in Windows Command Prompt or `cp .env.example .env` on macOS/Linux). Configure the database connection in `.env` using local development credentials.

```bash
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Open the URL printed by Artisan (usually http://127.0.0.1:8000). For frontend development, run `npm run dev` in a separate terminal.

If the application requires initial records, review its migrations and seeders before populating the local database. Do not publish actual credentials, customer information, or private configuration.

## Testing

```bash
php artisan test
```
