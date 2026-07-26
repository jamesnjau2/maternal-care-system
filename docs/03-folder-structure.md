# 3. Folder Structure

This document describes the directory layout of the Maternal Care System Laravel project at `C:\xampp\htdocs\maternal-care-system`.

## Root Directory

```
maternal-care-system/
├── app/                    # Application core (models, controllers, etc.)
├── bootstrap/              # Framework bootstrap and caching
├── config/                 # Configuration files
├── database/               # Migrations, seeders, factories
├── docs/                   # Project documentation (this folder)
├── public/                 # Web server document root
├── resources/              # Views, CSS, JS, lang files
├── routes/                 # Route definitions
├── storage/                # Logs, cache, uploads, compiled views
├── tests/                  # PHPUnit tests
├── vendor/                 # Composer dependencies (generated)
├── .env / .env.example     # Environment configuration
├── artisan                 # CLI entry point
├── composer.json           # PHP dependencies
├── package.json            # Node dependencies
├── vite.config.js          # Vite bundler config
├── tailwind.config.js      # Tailwind CSS config
├── phpunit.xml             # PHPUnit configuration
└── README.md               # Project readme
```

## `app/` — Application Code

Contains all application-specific PHP classes.

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/                    # Breeze authentication controllers (9 files)
│   │   ├── Controller.php           # Base abstract controller
│   │   └── ProfileController.php    # User profile CRUD
│   └── Requests/
│       ├── Auth/
│       │   └── LoginRequest.php     # Login validation + rate limiting
│       └── ProfileUpdateRequest.php # Profile update validation
├── Models/
│   └── User.php                     # Authenticatable user model
├── Providers/
│   └── AppServiceProvider.php       # Service registration (empty)
└── View/
    └── Components/
        ├── AppLayout.php            # Authenticated layout component
        └── GuestLayout.php          # Guest layout component
```

**What belongs here:**

- Controllers, models, form requests, middleware, policies, services, jobs, events, listeners, notifications, mail classes, console commands, and view components.

**Currently missing (planned):**

- `app/Http/Middleware/`
- `app/Policies/`
- `app/Services/`
- `app/Jobs/`
- `app/Events/`
- `app/Notifications/`
- Domain models (`Patient`, `Facility`, etc.)

## `bootstrap/` — Framework Bootstrap

```
bootstrap/
├── app.php           # Application configuration (routing, middleware, exceptions)
├── providers.php     # Service provider registration
└── cache/            # Cached config/routes (generated at runtime)
```

**What belongs here:**

- Application factory configuration. In Laravel 11+, this replaces much of what lived in `app/Http/Kernel.php`.

## `config/` — Configuration

```
config/
├── app.php           # App name, locale, timezone, encryption key
├── auth.php          # Guards, providers, password reset
├── cache.php         # Cache drivers (database default)
├── database.php      # DB connections (SQLite/MySQL)
├── filesystems.php   # Storage disks
├── logging.php       # Log channels
├── mail.php          # Mail drivers
├── queue.php         # Queue connections (database default)
├── services.php      # Third-party credentials (Mailgun, AWS, etc.)
└── session.php       # Session driver and lifetime
```

**What belongs here:**

- All configuration arrays. Environment-specific values should use `env()` with defaults.

**Planned additions:**

- `config/africastalking.php` — SMS API credentials
- `config/maternal-care.php` — App-specific settings (facility levels, ANC numbering)

## `database/` — Database Layer

```
database/
├── factories/
│   └── UserFactory.php              # User test data factory
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 0001_01_01_000001_create_cache_table.php
│   └── 0001_01_01_000002_create_jobs_table.php
├── seeders/
│   └── DatabaseSeeder.php           # Creates test user
└── database.sqlite                  # SQLite file (if used)
```

**What belongs here:**

- Migrations (schema changes), seeders (initial/reference data), factories (test data).

## `public/` — Document Root

```
public/
├── index.php         # Front controller — all requests enter here
├── favicon.ico
├── robots.txt
└── build/            # Compiled Vite assets (after npm run build)
```

**What belongs here:**

- Only files that must be publicly accessible. Never expose `.env` or application code.

## `resources/` — Frontend Assets & Views

```
resources/
├── css/
│   └── app.css       # Tailwind directives
├── js/
│   ├── app.js        # Alpine.js initialization
│   └── bootstrap.js  # Axios setup
└── views/
    ├── auth/         # Login, register, password reset, verify email (6 files)
    ├── components/   # Reusable Blade components (13 files)
    ├── layouts/      # app, guest, navigation (3 files)
    ├── profile/      # Profile edit + partials (4 files)
    ├── dashboard.blade.php
    └── welcome.blade.php
```

**What belongs here:**

- Blade templates, CSS, JavaScript, language files (`lang/` when added), and email templates.

**Not used:** Livewire, Inertia, Vue, or React (within this Laravel project).

## `routes/` — Route Definitions

```
routes/
├── web.php           # Main web routes (/, /dashboard, /profile)
├── auth.php          # Authentication routes (login, register, etc.)
└── console.php       # Artisan commands and scheduled tasks
```

**What belongs here:**

- All HTTP route definitions. API routes would go in `api.php` (not yet created).

## `storage/` — Runtime Storage

```
storage/
├── app/              # Application-generated files (uploads, exports)
├── framework/        # Compiled views, sessions (if file driver), cache
└── logs/             # laravel.log
```

**What belongs here:**

- Writable runtime data. Must be writable by the web server user in production.

## `tests/` — Automated Tests

```
tests/
├── Feature/
│   ├── Auth/         # 6 authentication test files
│   ├── ExampleTest.php
│   └── ProfileTest.php
├── Unit/
│   └── ExampleTest.php
└── TestCase.php
```

**What belongs here:**

- PHPUnit feature and unit tests. Uses SQLite in-memory per `phpunit.xml`.

## `vendor/` — Composer Dependencies

Auto-generated by `composer install`. **Do not edit manually.** Contains Laravel framework, Breeze (dev), PHPUnit, and all PHP packages.

## Key Files Outside Standard Directories

| File | Purpose |
|------|---------|
| `artisan` | CLI for migrations, cache, queue, etc. |
| `composer.json` | PHP package manifest and scripts |
| `package.json` | Node dev dependencies and build scripts |
| `vite.config.js` | Bundles `resources/css/app.css` and `resources/js/app.js` |
| `phpunit.xml` | Test environment (SQLite, sync queue, array mail) |
| `.env.example` | Template environment variables |

## Composer Scripts

| Script | Command | Purpose |
|--------|---------|---------|
| `setup` | Full install + migrate + build | First-time setup |
| `dev` | Concurrent server, queue, logs, Vite | Local development |
| `test` | `php artisan test` | Run test suite |

## Related Documentation

- [Developer Guide](./14-developer-guide.md)
- [Database Documentation](./04-database-documentation.md)
