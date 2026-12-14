# Inside the Machine

**A computer hardware encyclopedia built with Laravel.**

Inside the Machine explains the components that power a personal computer through a focused, image-led reference experience. The project is being developed as a seven-day university project and follows the PHP/Laravel concepts covered in the practical sessions.

> Work in progress. The Laravel foundation and first complete Blade interface are implemented. Local browser verification and final presentation checks remain in progress.

## Project goals

- Present essential PC components in a clear, editorial-style catalog.
- Provide a dedicated detail page for each component.
- Store component content in MySQL and retrieve it through Laravel Eloquent.
- Keep the implementation aligned with the course workflow: routes, controllers, Blade views, migrations, models, and database-backed detail pages.
- Deliver a distinctive, responsive interface with smooth, purposeful motion.
- Support both dark and light appearance modes, including a persistent user preference.

## Initial content scope

The first release covers eight component categories:

1. CPU — Processor
2. GPU — Graphics card
3. RAM — Memory
4. Motherboard
5. Storage — SSD / HDD
6. PSU — Power supply
7. Cooling system
8. PC case

## Technology

- PHP
- Laravel 12
- MySQL / MariaDB (including the compatible local database service supplied by XAMPP)
- Laravel Migrations and Eloquent ORM
- Blade, HTML, CSS, and lightweight JavaScript
- Vite

## Core experience

- Home page introducing the encyclopedia.
- Component catalog populated from the database.
- Component detail page resolved by its database identifier.
- About page.
- Responsive navigation and footer.
- Dark / light theme toggle with saved preference and system-theme detection on first visit.
- Motion that respects the user's reduced-motion preference.
- English and Arabic component explanations.

## Visual direction

**Industrial Editorial × Premium Technology**

The visual identity is based on graphite and midnight surfaces, restrained electric-cyan accents, precise typography, generous spacing, and technical annotation. The light theme uses an equally considered ivory and charcoal palette rather than simply inverting the dark theme.

The current interface uses original inline technical illustrations as local, dependency-free visual placeholders. Selected component photography can be introduced later as optimized local assets with suitable licensing.

The design should avoid generic dashboard patterns, repetitive card grids, gratuitous gradients, excessive glass effects, and motion without a clear purpose.

## Curriculum alignment

| Course concept | Project application |
|---|---|
| PHP variables and arrays | Seed/content preparation and dynamic output |
| HTML and CSS | Page structure, layout, responsive styling |
| Composer | PHP dependency management |
| Laravel routes | Home, catalog, detail, and about endpoints |
| Controllers | Preparing component data for views |
| Blade | Rendering catalog and detail pages |
| MySQL | Persisting component records |
| Migrations | Creating the components table |
| Eloquent models | Retrieving component records |
| Dynamic detail route | Loading one component by its identifier |

## Delivery boundaries

The seven-day release focuses on the catalog and detail experience. Authentication, payments, a full admin dashboard, advanced comparison tools, and external APIs are outside the initial scope unless the course brief later requires them.

## Development status

- [x] Repository created
- [x] Project scope and initial architecture documented
- [x] Laravel application scaffold
- [x] Database migration and component model
- [x] Database seed data for the eight components
- [x] Routes and controllers
- [x] Shared Blade layout and core pages
- [x] Initial dark/light visual system and responsive layout
- [ ] Local browser verification and presentation refinement
- [ ] Final functional and accessibility review

## Local development

1. Copy `.env.example` to `.env`.
2. Configure the local MySQL / MariaDB connection.
3. Install PHP dependencies with `composer install`.
4. Generate the local application key with `php artisan key:generate`.
5. Run database migrations and seed the component entries with `php artisan migrate --seed`.
6. Install frontend dependencies with `npm ci` (or `npm install` for the first setup).
7. Start Vite with `npm run dev`, then serve the application with `php artisan serve`.

For automated tests, PHPUnit is configured to use an isolated in-memory SQLite database. The local development database is not used by the test suite.

Do not commit local environment files such as `.env`, dependency folders such as `vendor/` or `node_modules/`, or generated secrets.
