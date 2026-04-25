# Visio Techno — Setup Instructions

## Requirements

- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js (optional, not needed for CDN setup)

## Installation Steps

```bash
# 1. Install PHP dependencies
composer install

# 2. Copy environment file
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Configure database in .env
#    Set: DB_DATABASE=visiotechno, DB_USERNAME=root, DB_PASSWORD=yourpassword

# 5. Run migrations + seed all data
php artisan migrate --seed

# 6. Create storage symlink (for file uploads in Filament)
php artisan storage:link

# 7. Create Filament admin user
php artisan make:filament-user
#    Enter: name, email, password

# 8. Start development server
php artisan serve
```

## URLs

- **Frontend**: http://localhost:8000
- **Admin CMS**: http://localhost:8000/admin

## Filament CMS — What You Can Manage

| Resource      | Path                 |
| ------------- | -------------------- |
| Site Settings | /admin/site-settings |
| Services      | /admin/services      |
| Projects      | /admin/projects      |
| Team Members  | /admin/team-members  |
| Testimonials  | /admin/testimonials  |
| Hero Slides   | /admin/hero-slides   |

## Architecture Notes

### Blade Sections

Each page section is in `resources/views/sections/`. The `welcome.blade.php` simply `@include`s each one, keeping sections self-contained with their own `@push('scripts')` blocks.

### Settings System

- All site content (tagline, stats, contact info, etc.) lives in `site_settings` table.
- Access in Blade: `$settings['key']` (passed from `HomeController`) or globally via `$globalSettings['key']` (from `AppServiceProvider` view composer).
- Cache is used: after editing settings in Filament, run `php artisan cache:clear` to reflect changes immediately.

### Images

- Seeded projects use Unsplash CDN URLs directly in `image_url`.
- Filament `FileUpload` in `ProjectResource` stores relative paths like `projects/file.jpg` to `storage/app/public/projects/`.
- In Blade, the `Project::$image` accessor handles both `http://...` URLs and relative paths automatically.

### Animation Libraries (all CDN, no build step needed)

| Library                | Purpose                                                    |
| ---------------------- | ---------------------------------------------------------- |
| GSAP 3 + ScrollTrigger | Page load timeline, scroll-based reveals, magnetic buttons |
| Three.js r128          | Hero WebGL particle field + contact torus                  |
| Lenis                  | Smooth scroll (wired into GSAP ticker)                     |
| Splitting.js           | Character-level text animations                            |
| AOS                    | Simple scroll-fade for cards                               |
| Swiper.js              | Testimonials coverflow carousel                            |
| CountUp.js             | Animated stat numbers                                      |
| Typed.js               | Rotating words in hero                                     |

### Critical: Lenis + ScrollTrigger

`ScrollTrigger.scrollerProxy()` is registered in `layouts/app.blade.php` global init block. This is required so ScrollTrigger reads Lenis's virtual scroll position, not native `window.scrollY`. All ScrollTrigger animations are registered **after** this proxy call.

# Copy env dan set APP_KEY

cp .env.example .env

# Sesuaikan .env jika perlu, lalu:

docker compose up -d --build

# Generate app key

docker compose exec app php artisan key:generate

# Jalankan migration

docker compose exec app php artisan migrate --seed
