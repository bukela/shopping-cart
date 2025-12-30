# Copilot Instructions for AI Agents

## Project Overview
- This is a Laravel-based web application using Inertia.js and Vue 3 for the frontend, with Tailwind CSS for styling and Vite for asset bundling.
- The backend follows standard Laravel conventions: controllers in `app/Http/Controllers`, models in `app/Models`, routes in `routes/`, and Blade templates in `resources/views`.
- Inertia.js bridges server-side Laravel and client-side Vue, with pages in `resources/js/Pages` and shared layouts/components in `resources/js/Layouts` and `resources/js/Components`.

## Key Workflows
- **Development server:** `npm run dev` (starts Vite for hot-reloading frontend assets)
- **Build assets:** `npm run build`
- **Run tests:** `vendor/bin/phpunit` or `php artisan test`
- **Database migrations:** `php artisan migrate`
- **Seeding:** `php artisan db:seed` (see `database/seeders`)
- **Creating models/controllers:** Use `php artisan make:model` and `php artisan make:controller`

## Project-Specific Patterns
- **Routing:**
  - Web routes are defined in `routes/web.php` and typically return Inertia responses.
  - Auth routes are loaded from `routes/auth.php`.
- **Frontend:**
  - Main entry: `resources/js/app.js` sets up Inertia and Vue.
  - Pages are auto-resolved by name via Inertia's `resolvePageComponent`.
  - Use `@vite` and `@inertiaHead` in Blade for asset and meta management.
- **Backend:**
  - Eloquent models in `app/Models`.
  - Controllers in `app/Http/Controllers`.
  - Migrations in `database/migrations`.
- **Testing:**
  - Feature and unit tests are in `tests/Feature` and `tests/Unit`.
  - PHPUnit config is in `phpunit.xml`.

## Integration Points
- **Inertia.js:** Connects Laravel routes/controllers to Vue pages.
- **Ziggy:** Provides route names to the frontend (see `resources/js/app.js`).
- **Tailwind CSS:** Configured via `tailwind.config.js` and used in all frontend Vue/Blade files.
- **Vite:** Asset bundling and hot reload (see `vite.config.js`).

## Conventions & Notes
- Use Laravel's artisan commands for code generation and migrations.
- Follow Laravel's directory structure and naming conventions.
- Prefer Inertia responses in controllers for SPA-like navigation.
- Use `@routes` and `@vite` in Blade templates for JS route helpers and asset loading.
- All new frontend pages should be placed in `resources/js/Pages`.
- All new backend logic should be placed in appropriate Laravel directories.

## References
- [README.md](../README.md) for general project info
- [Laravel Docs](https://laravel.com/docs)
- [Inertia.js Docs](https://inertiajs.com/)
- [Vue 3 Docs](https://vuejs.org/)
- [Tailwind CSS Docs](https://tailwindcss.com/)
- [Vite Docs](https://vitejs.dev/)
