# Architecture Baseline

## Application shape

The first release is a read-only hardware encyclopedia. Its core flow is:

1. The visitor opens the home page or component catalog.
2. A Laravel route dispatches the request to a controller.
3. The controller retrieves records through the Eloquent model.
4. A Blade view renders the list or the selected component.
5. A component detail URL identifies the record by its database ID.

This deliberately mirrors the course's Route → Controller → Model → Blade workflow.

## Stack

- Laravel 12
- PHP
- MySQL / the compatible local database service supplied by XAMPP
- Blade templates
- HTML and CSS
- Lightweight vanilla JavaScript for theme preference and small interactions
- Vite for compiling local CSS and JavaScript assets

No SPA framework, external API, authentication package, payment service, or paid infrastructure is required for the first release.

## Data model

One table, `components`, is sufficient for the approved initial scope.

| Column | Type | Rules | Purpose |
|---|---|---|---|
| id | big integer | primary key, auto increment | Stable record identifier |
| title | string | required | Display name |
| category | string | required | Component family, e.g. Processor |
| summary | text | required | Short catalog description |
| content | longText | required | Full explanatory content |
| image_path | string | nullable | Local/public image path |
| specifications | JSON | nullable | Structured technical specifications |
| created_at | timestamp | nullable | Laravel creation timestamp |
| updated_at | timestamp | nullable | Laravel update timestamp |

The initial content set contains eight records: CPU, GPU, RAM, motherboard, storage, PSU, cooling system, and PC case.

The project uses the numeric `id` in the detail route, consistent with the course example. A separate slug field is not required for this release.

## Routes

| Method | URI | Action | Purpose |
|---|---|---|---|
| GET | / | HomeController@index | Landing page |
| GET | /components | ComponentController@index | All components |
| GET | /components/{id} | ComponentController@show | One component |
| GET | /about | HomeController@about | Project information |

The detail action should use Eloquent's `findOrFail($id)` so an unknown identifier receives Laravel's normal 404 response.

## Responsibilities

- **Routes:** define URLs and dispatch requests.
- **Controllers:** fetch records and select the Blade view.
- **Models:** represent persisted component records through Eloquent.
- **Migrations:** define the database table in code.
- **Seeders:** provide the eight initial encyclopedia records reproducibly.
- **Blade:** render the home, catalog, detail, and about pages.
- **CSS:** own layout, responsive behavior, design tokens, and theme variants.
- **JavaScript:** handle theme preference and restrained interface interactions.

## Theme behavior

- Two complete themes: dark and light.
- On the first visit, follow `prefers-color-scheme`.
- After the visitor makes a choice, persist it in `localStorage`.
- Apply the selected theme consistently across all routes.
- Prevent a visible theme flash by applying the saved/system choice before the page is painted where practical.
- Respect `prefers-reduced-motion`.

## Scope controls

Included:
- Home, catalog, component detail, and about pages.
- Eight seeded component records.
- Dark/light theme switch.
- Responsive layout.
- Purposeful transitions and micro-interactions.
- Functional checks for routes, data retrieval, and missing records.

Excluded from the seven-day release:
- Authentication and user accounts.
- Admin CRUD dashboard.
- Shopping cart, checkout, and payment.
- External APIs.
- Advanced product comparison or benchmarking.

## Quality gates

A stage is ready to commit when:
- The changed files are internally consistent.
- Secrets and local environment files are not included.
- The relevant local checks pass, or the remaining unrun checks are explicitly recorded.
- The README and setup notes reflect any change that affects how the project is run.
