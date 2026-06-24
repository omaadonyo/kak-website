<p align="center">
    <img src="https://img.shields.io/badge/Laravel-13.7-red?logo=laravel" alt="Laravel 13.7">
    <img src="https://img.shields.io/badge/Livewire-4.1-pink?logo=livewire" alt="Livewire 4.1">
    <img src="https://img.shields.io/badge/Tailwind_CSS-4-blue?logo=tailwindcss" alt="Tailwind CSS 4">
    <img src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php" alt="PHP 8.3">
    <img src="https://img.shields.io/badge/license-MIT-green" alt="MIT License">
</p>

# Kak Technical Services — Corporate Website & CMS

A full-featured corporate website and content management system for **Kak Technical Services Ltd**, a Kampala-based professional handyman and contracting company. Built on the Laravel Livewire Starter Kit with a reactive admin panel, page builder, blog, media library, and analytics.

## Features

### Public Website
- **8 Service Lines** — Plumbing, Electricals, Carpentry, Civil Works, Painting, Tiling, Roofing, Landscaping
- **Project Portfolio** — Kanban-style project tracker with lightbox gallery
- **Blog** — Company news and tips with publish/draft workflow
- **Contact & Lead Capture** — Contact form, quote requests, company info
- **SEO Ready** — Meta tags, OG tags, Twitter cards, sitemap.xml, robots.txt
- **Multi-locale Ready** — `locale` column on page sections for easy i18n

### Admin Panel (`/admin`)
| Feature | Route | Description |
|---|---|---|
| **Dashboard** | `/admin` | Overview stats, top pages, recent media, recent posts |
| **Page Editor** | `/admin/pages/{page?}` | Split-panel editor with live iframe preview & dynamic section forms |
| **Media Library** | `/admin/media` | Upload, search, paginate images with alt text |
| **Blog Manager** | `/admin/posts` | CRUD with publish/draft toggle, featured image, excerpt |
| **Analytics** | `/admin/analytics` | Visits, unique visitors, top pages, countries, hourly activity |
| **Site Settings** | `/admin/settings` | Tabbed form — Brand, Contact, Social Media, Footer & SEO |

## Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | Laravel 13.7, PHP 8.3 |
| **Frontend** | Livewire 4 + Flux UI 2 + Tailwind CSS 4 |
| **Auth** | Laravel Fortify (2FA, passkeys, email verification) |
| **Database** | SQLite (default; MySQL compatible) |
| **Build** | Vite + `@tailwindcss/vite` |
| **Testing** | Pest PHP |
| **Quality** | Laravel Pint, PHPStan |

## Quick Start

### Prerequisites
- PHP 8.3+
- Composer
- Node.js 20+
- SQLite (included with PHP)

### Setup

```bash
# Clone the repository
git clone https://github.com/omaadonyo/kak-website.git
cd kak-website

# Install PHP dependencies
composer install

# Environment configuration
cp .env.example .env
php artisan key:generate

# Create SQLite database
touch database/database.sqlite
php artisan migrate --seed

# Install & build frontend assets
npm install
npm run build

# Start the dev server
php artisan serve
```

Or use the convenience commands:

```bash
composer setup    # Full project setup (install, migrate, build)
composer dev      # Start dev server + queue + Vite HMR
composer test     # Run lint, static analysis, and test suite
```

### Default Admin Credentials
- **URL:** `http://127.0.0.1:8000/admin`
- **Register** a new account at `/register`, then verify email

## Project Architecture

```
├── app/
│   ├── Livewire/Admin/    # Admin Livewire components
│   ├── Models/             # Eloquent models
│   └── ...
├── resources/
│   ├── views/
│   │   ├── components/     # Blade components (logo, layouts)
│   │   ├── layouts/        # Page layouts (admin sidebar, public)
│   │   ├── livewire/admin/ # Admin panel views
│   │   └── pages/          # Public page views
│   └── css/app.css        # Tailwind config & theme
├── routes/web.php          # All web routes
└── database/
    └── migrations/         # Schema migrations
```

## Data Models

| Model | Table | Purpose |
|---|---|---|
| `PageSection` | `page_sections` | Dynamic page content sections (JSON-based fields) |
| `Media` | `media` | Uploaded images with metadata |
| `Post` | `posts` | Blog articles with publish workflow |
| `PageVisit` | `page_visits` | Analytics visit logs |
| `SiteSetting` | `site_settings` | Key-value site configuration |

## Code Quality

```bash
composer lint        # Laravel Pint (PSR-12)
composer stan        # PHPStan static analysis
composer test        # Full test suite (Pest)
```

## License

This project is open-sourced under the [MIT license](LICENSE.md).

---

<p align="center">Built with ❤️ for <strong>Kak Technical Services Ltd</strong> — Kampala, Uganda</p>
