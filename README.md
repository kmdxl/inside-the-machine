# Inside the Machine

<p>
  <a href="https://github.com/kmdxl/inside-the-machine/actions/workflows/ci.yml"><img src="https://github.com/kmdxl/inside-the-machine/actions/workflows/ci.yml/badge.svg?branch=feature/laravel-foundation" alt="CI status" /></a>
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 12" />
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.2 or newer" />
  <img src="https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL or MariaDB" />
  <img src="https://img.shields.io/badge/Interface-English%20%2B%20Arabic-0D9488?style=flat-square" alt="English and Arabic interface" />
</p>

<p>
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 12" />
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.2 or newer" />
  <img src="https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL or MariaDB" />
  <img src="https://img.shields.io/badge/Interface-English%20%2B%20Arabic-0D9488?style=flat-square" alt="English and Arabic interface" />
</p>

**A bilingual computer hardware encyclopedia built with Laravel.**

Inside the Machine explains the components that power a personal computer through a focused, image-led reference experience. Its Laravel implementation applies the PHP and web-development concepts covered in the course through a complete, localized catalog experience.

> Work in progress. The repository's default branch contains the project baseline and documentation.

## Current implementation

The runnable bilingual Laravel application is currently maintained on the [feature/laravel-foundation branch](https://github.com/kmdxl/inside-the-machine/tree/feature/laravel-foundation). That branch contains the implemented catalog, localized detail pages, theme and language preferences, local hardware photography, and the current functional-test record.

The default main branch remains the project documentation baseline until the implementation branch is reviewed and merged.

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
- Motion for lightweight interface animations
- Lenis for enhanced scrolling, with reduced-motion support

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
- [x] Local English and Arabic browser verification
- [x] Responsive checks on desktop and mobile layouts
- [x] Local hardware photography and motion behavior verified
- [x] Theme switching and saved appearance preference verified
- [x] Language switching, RTL layout, and saved language preference verified
- [x] Keyboard navigation and visible focus checks
- [x] Reduced-motion behavior verified
- [x] Core text contrast tokens reviewed
- [x] Functional test suite: 13 tests and 73 assertions passing
- [x] Local HTTP smoke test for application pages and all nine image assets
- [x] PHP syntax, Composer validation, and platform requirement checks
- [x] Composer and npm dependency security audits report no known advisories
- [ ] Full screen-reader and Lighthouse accessibility audit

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
