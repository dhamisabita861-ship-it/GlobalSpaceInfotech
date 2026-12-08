# GlobalSpaceInfotech

A complete company website and content management system built with **Laravel 9**, **Bootstrap 5**, **Vite** and **SQLite**. The project contains a polished public website, secure authentication, user profiles, and a role-protected administration dashboard with full content management.

The demo is ready to run out of the box with realistic seeded data for a software services company.

---

## Table of contents

- [Highlights](#highlights)
- [Tech stack](#tech-stack)
- [Requirements](#requirements)
- [Quick start](#quick-start)
- [Demo accounts](#demo-accounts)
- [Seeded data](#seeded-data)
- [Public website](#public-website)
- [Admin dashboard](#admin-dashboard)
- [Database schema](#database-schema)
- [Project structure](#project-structure)
- [Security](#security)
- [SEO](#seo)
- [Image uploads](#image-uploads)
- [Testing](#testing)
- [Useful commands](#useful-commands)
- [Troubleshooting](#troubleshooting)
- [Customisation](#customisation)

---

## Highlights

### Public website

- Modern, responsive home page with hero, services, products, featured projects, testimonials, team preview, blog preview and newsletter signup.
- About page with company story, values, stats, milestones and call to action.
- Services listing and service detail pages.
- Product catalogue and product detail pages with pricing.
- Portfolio/projects listing with category filters and case-study detail pages.
- Customers, team, blog listing with search and category filtering, and blog article pages.
- Contact page with validated enquiry form that persists messages to SQLite.
- Feedback page showing **approved** reviews only, with a public star-rating submission form.
- Global search across services, products, projects and blog articles.
- Login, registration and authenticated user profile pages.
- Dynamic page titles/meta descriptions, Open Graph tags, `sitemap.xml`, `robots.txt`.
- Custom `403`, `404`, `419` and `500` error pages.

### Administration

- Separate responsive admin shell with sidebar, top bar, flash messages and quick actions.
- Dashboard with content counts, recent messages, recent feedback, recent users, recent posts and quick links.
- Full create/read/update/delete for:
  - Services
  - Products
  - Projects
  - Customers
  - Team members
  - Blog posts
  - Blog categories
  - Users
- Contact message inbox with search, status filter, status updates and delete.
- Feedback moderation (approve / reject / reset to pending) and delete.
- Newsletter subscriber list with search, subscribe/unsubscribe toggle and delete.
- Server-side search, pagination and validation in every listing.
- Secure image uploads with previews.
- Role-based access: only users with `is_admin = 1` may enter `/admin/*`.

### Engineering

- Laravel MVC architecture: routes, controllers, form requests, Eloquent models, Blade views, migrations, factories and seeders.
- Reusable slug generation and image upload traits.
- Route model binding throughout.
- CSRF protection, output escaping, hashed passwords and login rate limiting.
- 20 automated feature tests covering public pages, authentication, authorization, forms, CRUD, uploads, search and error pages.
- PHP 8.6 compatibility shim for Laravel 9's file session handler.

---

## Tech stack

| Layer | Technology |
| --- | --- |
| Framework | Laravel 9.52.24 (PHP 8.x MVC) |
| Language | PHP 8.0+ (developed and tested on PHP 8.6) |
| Database | SQLite 3 (`database/database.sqlite`) |
| Front end | Bootstrap 5.3.3, Bootstrap Icons 1.11.3 |
| Bundler | Vite 4.5 |
| Templates | Blade |
| Testing | PHPUnit 9.6 |
| Auth | Laravel session authentication + Sanctum dependency |

---

## Requirements

- PHP **8.0.2+** with the `pdo_sqlite`, `sqlite3`, `fileinfo`, `mbstring`, `openssl` and `tokenizer` extensions.
- Composer 2.
- Node.js 18+ and npm.
- A writable `storage/` and `bootstrap/cache/` directory (standard Laravel permissions).

> This project was developed on Windows with PHP 8.6, Node 26 and npm 11.

---

## Quick start

### 1. Install PHP dependencies

```bash
composer install --no-security-blocking
```

> `--no-security-blocking` is required because Laravel 9 is end-of-life and Composer 2.11+ otherwise blocks the install due to published security advisories. For a production project, upgrade to a supported Laravel release.

### 2. Create the environment file and application key

Windows (PowerShell / CMD):

```powershell
copy .env.example .env
php artisan key:generate
```

macOS / Linux:

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure SQLite

The application is configured for SQLite by default. Confirm these values in `.env`:

```dotenv
APP_NAME="GlobalSpaceInfotech"
APP_URL=http://localhost

DB_CONNECTION=sqlite
# DB_DATABASE=/absolute/path/to/database/database.sqlite
```

When `DB_DATABASE` is omitted, Laravel uses `database/database.sqlite`. Create the file if it does not exist:

Windows:

```powershell
if (!(Test-Path database\database.sqlite)) { New-Item database\database.sqlite }
```

macOS / Linux:

```bash
touch database/database.sqlite
```

### 4. Migrate and seed the database

```bash
php artisan migrate:fresh --seed
```

This creates all tables and inserts the demo content listed below.

### 5. Link public storage

```bash
php artisan storage:link
```

Uploaded images are stored in `storage/app/public` and served from `public/storage`.

### 6. Install and build front-end assets

```bash
npm install
npm run build
```

For development with hot reload:

```bash
npm run dev
```

### 7. Run the application

```bash
php artisan serve
```

Open **http://127.0.0.1:8000**.

If port 8000 is busy:

```bash
php artisan serve --port=8123
```

---

## Demo accounts

All demo accounts use the password **`password`**.

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@globalspaceinfotech.com` | `password` |
| User | `user1@example.com` | `password` |
| User | `user2@example.com` | `password` |
| User | `user3@example.com` | `password` |
| User | `user4@example.com` | `password` |
| User | `user5@example.com` | `password` |

- Admin login redirects to **`/admin`**.
- Normal users are redirected to the public home page and cannot access `/admin/*` (they receive a `403` page).

> Change the administrator password before deploying to a public server.

---

## Seeded data

| Content | Count |
| --- | --- |
| Users | 6 (1 administrator + 5 members) |
| Services | 8 |
| Products | 6 |
| Projects | 8 |
| Customers | 5 |
| Team members | 6 |
| Blog categories | 5 |
| Blog posts | 10 |
| Feedback entries | 10 (mix of pending, approved and rejected) |
| Newsletter subscribers | 10 |
| Contact messages | 6 demo enquiries |

Re-seed at any time with:

```bash
php artisan migrate:fresh --seed
```

> `migrate:fresh` drops every table. Use it only in development.

---

## Public website

| Page | URL |
| --- | --- |
| Home | `/` |
| About | `/about` |
| Services | `/services` |
| Service detail | `/services/{slug}` |
| Products | `/products` |
| Product detail | `/products/{slug}` |
| Projects / portfolio | `/projects` |
| Project detail | `/projects/{slug}` |
| Customers | `/customers` |
| Team | `/team` |
| Blog | `/blog` |
| Blog article | `/blog/{slug}` |
| Contact | `/contact` |
| Feedback | `/feedback` |
| Global search | `/search?q=term` |
| Privacy policy | `/privacy-policy` |
| Terms and conditions | `/terms-and-conditions` |
| Login | `/login` |
| Register | `/register` |
| Profile (authenticated) | `/profile` |
| Sitemap | `/sitemap.xml` |
| Robots | `/robots.txt` |

Public form endpoints:

- `POST /contact`
- `POST /feedback`
- `POST /newsletter`
- `POST /login`
- `POST /register`
- `POST /logout`

---

## Admin dashboard

Admin routes live under `/admin` and require `auth` + the custom `admin` middleware.

| Module | URL | Capabilities |
| --- | --- | --- |
| Dashboard | `/admin` | Counts and recent activity |
| Services | `/admin/services` | List, search, create, view, edit, delete |
| Products | `/admin/products` | List, search, create, view, edit, delete |
| Projects | `/admin/projects` | List, search, create, view, edit, delete |
| Customers | `/admin/customers` | List, search, create, view, edit, delete |
| Team | `/admin/team` | List, search, create, view, edit, delete |
| Blog posts | `/admin/blog-posts` | List, search, create, view, edit, delete |
| Blog categories | `/admin/blog-categories` | List, search, create, view, edit, delete |
| Users | `/admin/users` | List, search, create, view, edit, delete |
| Messages | `/admin/messages` | Inbox, search, filter, status update, delete |
| Feedback | `/admin/feedback` | Moderate, filter, delete |
| Newsletter | `/admin/newsletter` | Search, toggle status, delete |

Messages, feedback and newsletter subscribers are created through the public forms; the admin side manages their full lifecycle.

Administrator guard rails:

- You cannot remove your own administrator role.
- You cannot delete your own account.
- Every admin form request also verifies `is_admin` server-side.

---

## Database schema

SQLite database: `database/database.sqlite`.

| Table | Purpose |
| --- | --- |
| `users` | Accounts, roles (`is_admin`), profile fields and avatars |
| `services` | Service catalogue with slug, icon, image, features and status |
| `products` | Product catalogue with pricing and features |
| `projects` | Portfolio case studies linked to customers |
| `customers` | Client organisations and contact information |
| `team_members` | Team profiles, skills and social links |
| `blog_categories` | Blog taxonomy |
| `blog_posts` | Articles linked to categories with publishing state |
| `contact_messages` | Contact form submissions and inbox status |
| `feedback` | Client reviews with moderation status and rating |
| `newsletter_subscribers` | Unique newsletter email list with status |
| Framework tables | `password_resets`, `failed_jobs`, `personal_access_tokens`, `migrations` |

Key relationships:

- `projects.customer_id → customers.id` (`nullOnDelete`)
- `blog_posts.blog_category_id → blog_categories.id` (`nullOnDelete`)

---

## Project structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/                 # Dashboard + 11 management controllers
│   │   ├── Auth/                  # Login and registration
│   │   ├── Concerns/              # HandlesImageUploads trait
│   │   └── ...                    # Public page controllers
│   ├── Middleware/
│   │   └── AdminMiddleware.php    # is_admin authorization
│   └── Requests/
│       ├── Admin/                 # Admin validation rules
│       └── ...                    # Public/auth validation rules
├── Models/
│   ├── Concerns/
│   │   ├── HasMedia.php           # Image URL/list helpers
│   │   └── HasSlug.php            # Unique slug generation
│   └── ...                        # 11 Eloquent models
├── Providers/
│   └── AppServiceProvider.php     # Session shim + Bootstrap pagination
└── Session/
    └── FileSessionHandler.php     # PHP 8.6-compatible session handler

database/
├── database.sqlite
├── factories/                     # Model factories
├── migrations/                    # All schema migrations
└── seeders/
    └── DatabaseSeeder.php         # Demo content

resources/
├── css/app.css                    # Bootstrap + brand theme + admin styles
├── js/app.js                      # Bootstrap JS + UI behaviour
└── views/
    ├── layouts/                   # Public and admin layouts
    ├── admin/                     # Dashboard and module views
    ├── auth/, profile/, pages/    # Auth, profile and static pages
    ├── services/, products/, projects/, customers/, team/, blog/
    ├── errors/                    # 403, 404, 419, 500
    └── home.blade.php, about.blade.php, contact/, feedback/, search/, sitemap

routes/web.php                     # Public, auth, profile, search, sitemap, admin
tests/Feature/ApplicationTest.php  # End-to-end feature coverage
```

---

## Security

- **Authentication:** Laravel session guard, hashed passwords (`bcrypt`), hidden password/remember-token attributes.
- **Authorization:** `AdminMiddleware` protects every `/admin/*` route; admin form requests re-check the role.
- **CSRF:** `@csrf` on all POST/PUT/PATCH/DELETE forms and the `VerifyCsrfToken` middleware; expired tokens render the custom `419` page.
- **Validation:** dedicated Form Request classes validate every public and admin form, including unique slugs/emails, image MIME/size/dimensions, URLs, numeric prices and enum-like statuses.
- **Uploads:** images are validated (`image`, allowed MIME types, max size, minimum dimensions), stored with random filenames through Laravel's `store()` on the `public` disk, and old local files are deleted on replacement/removal. Remote URLs are never treated as local files.
- **Output escaping:** Blade escapes variables by default. The only multi-line rendering uses `nl2br(e(...))`.
- **Login throttling:** five failed attempts per email/IP trigger a temporary lockout.
- **Session security:** sessions regenerate on login; logout invalidates the session and regenerates the CSRF token.
- **Error handling:** custom error pages do not leak stack traces when `APP_DEBUG=false`.
- **SEO protection:** admin and account pages are marked `noindex, nofollow`.

Before deployment:

1. Set `APP_ENV=production` and `APP_DEBUG=false`.
2. Change the admin password and any demo credentials.
3. Generate a fresh `APP_KEY`.
4. Configure HTTPS, secure cookies and trusted proxies.
5. Run `php artisan config:cache route:cache view:cache`.
6. Back up `database/database.sqlite` and `storage/app/public`.

---

## SEO

- Every public view defines a dynamic `@section('title')` and meta description.
- Detail pages use item-specific titles and Open Graph images.
- Human-readable, unique slugs are generated automatically and can be overridden in admin.
- `/sitemap.xml` includes static pages plus all active services, products, projects and published posts.
- `/robots.txt` disallows `/admin`, `/profile`, `/login` and `/register`, and references the sitemap.
- Clean pagination, semantic headings and canonical-friendly URLs.

---

## Image uploads

- Upload directories: `storage/app/public/{services,products,projects,customers,team,blog,avatars}`.
- Public URL: `/storage/...` (requires `php artisan storage:link`).
- Accepted formats: JPG, JPEG, PNG, WebP.
- Size and dimension limits are enforced per resource (1–2 MB, minimum dimensions).
- If no image is uploaded, models fall back to a branded placeholder or generated avatar.
- Demo seed data uses remote placeholder images (`picsum.photos`, `pravatar.cc`, `ui-avatars.com`), which require internet access. Replace them through the admin upload forms for fully offline use.

---

## Testing

The suite uses an in-memory SQLite database and seeds the demo data for each test.

```bash
php artisan test
```

or directly:

```bash
vendor/bin/phpunit
```

Windows:

```powershell
vendor\bin\phpunit
```

Coverage includes:

- All public pages return `200`.
- Guests are redirected from admin routes.
- Non-admin users receive `403`.
- Admin can open every management index/show/create/edit page.
- Contact form persists messages and validates required fields.
- Feedback is stored as pending and only approved feedback is public.
- Newsletter duplicates are rejected.
- Admin service create/update/delete with image upload and file cleanup.
- Non-image uploads are rejected.
- Full create/delete lifecycle for products, projects, customers, team, posts, categories and users.
- Message status updates, newsletter toggles and deletes.
- Feedback moderation.
- Global search results.
- Custom `404` page.
- Registration/authentication and profile updates.

Current result: **20 tests, 182 assertions, all passing**.

---

## Useful commands

```bash
# Application
php artisan serve
php artisan route:list
php artisan about

# Database
php artisan migrate
php artisan migrate:fresh --seed
php artisan db:seed
php artisan db:table users

# Cache
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Storage
php artisan storage:link

# Tests
php artisan test
vendor/bin/phpunit --testdox

# Front end
npm run dev
npm run build
```

---

## Troubleshooting

### `Composer` refuses to install due to security advisories

Laravel 9 is end-of-life. For this demo only, install with:

```bash
composer install --no-security-blocking
```

Upgrade to Laravel 10/11/12 for a production system.

### PHP 8.6 deprecation: `create_sid()` / `validateId()`

Laravel 9's bundled session handlers predate PHP 8.6. The project includes `App\Session\FileSessionHandler`, which implements `create_sid()` and `validateId()`, and registers it in `AppServiceProvider`. Keep `SESSION_DRIVER=file`.

### `Vite manifest not found` or styles are missing

```bash
npm install
npm run build
```

For development, run `npm run dev` in a second terminal.

### `419 Page Expired`

The session or CSRF token expired. Refresh the page and submit again. Ensure `SESSION_DRIVER=file`, `storage/framework/sessions` is writable, and cookies are enabled. Clearing the browser cookie for the site also resolves stale sessions.

### `could not find driver` (SQLite)

Enable the PHP extensions `pdo_sqlite` and `sqlite3` in `php.ini`, then restart the web server.

### `Database file at path ... does not exist`

Create `database/database.sqlite` (see [Quick start](#quick-start)) and run `php artisan migrate:fresh --seed`.

### `database is locked`

SQLite allows one writer at a time. Close other PHP processes, DB Browser or long-running requests, then retry. Avoid running the test suite and the dev server against the same file simultaneously; tests use an in-memory database.

### Images return 404

Run:

```bash
php artisan storage:link
```

Confirm uploads exist under `storage/app/public` and that `public/storage` is a valid link.

### Placeholder images do not load

Seed data references remote image services. Use the admin upload forms to attach local images, or allow internet access while viewing the demo.

### Admin area returns `403`

The signed-in account is not an administrator. Use `admin@globalspaceinfotech.com` / `password`, or set `is_admin = 1` for the account.

---

## Customisation

- **Brand name:** `APP_NAME` in `.env`, or `config/app.php`.
- **Colours:** CSS custom properties at the top of `resources/css/app.css` (`--brand`, `--accent`, gradients, surface colours).
- **Navigation and footer:** `resources/views/layouts/app.blade.php`.
- **Admin navigation:** `resources/views/layouts/admin.blade.php`.
- **Content:** manage everything from `/admin` — no code changes required for services, products, projects, customers, team, blog, users, feedback or subscribers.
- **Home page sections:** `resources/views/home.blade.php`.

---

## Credits

- Built with [Laravel](https://laravel.com), [Bootstrap](https://getbootstrap.com) and [Bootstrap Icons](https://icons.getbootstrap.com).
- Demo images from [picsum.photos](https://picsum.photos), [pravatar.cc](https://pravatar.cc) and [ui-avatars.com](https://ui-avatars.com).

© GlobalSpaceInfotech. Demo project for evaluation and further development.
