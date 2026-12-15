# Inside the Machine

**A bilingual computer hardware encyclopedia built with Laravel.**

Inside the Machine explains the components that power a personal computer through a focused, image-led reference experience. The project is being developed as a seven-day university project and follows the PHP/Laravel concepts covered in the practical sessions.

> Work in progress. The Laravel foundation and first Blade interface are implemented. The bilingual interface and RTL support are in place; final local Arabic verification and accessibility review remain.

## Project goals

- Present essential PC components in a clear, editorial-style catalog.
- Provide a dedicated detail page for each component.
- Store component content in MySQL and retrieve it through Laravel Eloquent.
- Keep the implementation aligned with the course workflow: routes, controllers, Blade views, migrations, models, and database-backed detail pages.
- Deliver a distinctive, responsive interface with smooth, purposeful motion.
- Support both dark and light appearance modes, including a persistent user preference.
- Provide a complete English / Arabic interface, translated component metadata and specifications, and right-to-left Arabic presentation.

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
- English / Arabic language switch with a one-year preference cookie.
- Arabic document language, right-to-left layout, and Arabic-aware typography.
- Localized component titles, categories, summaries, explanations, and technical specifications.
- Dark / light theme toggle with saved preference and system-theme detection on first visit.
- Cinematic local hardware photography with optimized image assets.
- Motion reveals, Lenis-enhanced scrolling, and neon-accented component imagery; all motion respects reduced-motion preferences.

## Visual direction

**Industrial Editorial × Premium Technology**

The visual identity is based on graphite and midnight surfaces, restrained electric-cyan accents, precise typography, generous spacing, and technical annotation. The light theme uses an equally considered ivory and charcoal palette rather than simply inverting the dark theme.

Component illustrations remain as resilient fallbacks. Optimized local photography is stored under `public/images/components`, so image display does not rely on a third-party CDN at runtime. Source and photographer credits are recorded in `docs/ASSET_CREDITS.md`.

The design should avoid generic dashboard patterns, repetitive card grids, gratuitous gradients, excessive glass effects, and motion without a clear purpose.

## Curriculum alignment

| Course concept | Project application |
|---|---|
| PHP variables and arrays | Seed/content preparation and dynamic output |
| HTML and CSS | Page structure, layout, responsive styling |
| Composer | PHP dependency management |
| Laravel routes | Home, catalog, detail, about, and locale endpoints |
| Controllers | Preparing component data and saving language choice |
| Middleware | Applying the visitor's selected language |
| Blade | Rendering the localized pages |
| MySQL | Persisting component records |
| Migrations | Creating the components table |
| Eloquent models | Retrieving component records and localized display values |
| Dynamic detail route | Loading one component by its identifier |

## Localization approach

- English is the default language.
- Laravel translation catalogs under lang/en and lang/ar contain interface copy and Arabic component metadata/specifications.
- The itm_locale cookie preserves the selected language for one year.
- Middleware applies the selected locale on each web request.
- The existing database schema is unchanged. Bilingual summaries and explanations use the existing content fields; translation catalogs provide the Arabic titles, categories, and specification labels/values.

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
- [x] English / Arabic translation catalogs and locale persistence
- [x] Arabic RTL document and layout support
- [x] Local English browser verification and responsive smoke test
- [x] Local Arabic browser verification
- [x] Source-level review of focus states, reduced motion, RTL direction, and core text contrast tokens
- [ ] Final presentation refinement
- [ ] Final functional and accessibility review

## Local development

1. Copy .env.example to .env.
2. Configure the local MySQL / MariaDB connection.
3. Install PHP dependencies with composer install.
4. Generate the local application key with php artisan key:generate.
5. Run database migrations and seed the component entries with php artisan migrate --seed.
6. Install frontend dependencies with npm ci (or npm install for the first setup).
7. Build production assets with npm run build, or start Vite with npm run dev.
8. Serve the application with php artisan serve.

For automated tests, PHPUnit is configured to use an isolated in-memory SQLite database. The local development database is not used by the test suite.

Do not commit local environment files such as .env, dependency folders such as vendor/ or node_modules/, or generated secrets.
