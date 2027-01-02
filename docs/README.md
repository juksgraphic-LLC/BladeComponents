# docs

The documentation site, a small [Flight](https://flightphp.com) app that uses the package. Not shipped with Composer.

```bash
composer install
npm install
npm run build          # CSS and JavaScript, into docs/public/build
composer docs          # http://localhost:8000
```

| Path | Job |
|---|---|
| `public/index.php` | Entry point |
| `app/bootstrap.php` | Loads the configuration, the services, then the routes |
| `app/config/` | `config.php`, `services.php` (BladeOne + Tracy), `routes.php` |
| `app/controllers/HomeController.php` | `/`, `/docs`, `/components/{name}` |
| `app/controllers/TableController.php` | JSON of the demo tables (`/tables/users/table`...) |
| `app/services/` | Demo data. `TableQuery` and `TableService` are a good **model of the server side** of a table |
| `resources/` | CSS and JavaScript entries, built by Vite |
| `views/components/` | One demo page per component |
| `views/partials/` | Blocks of a page: example, props table, code, search |

**New page:** add `views/components/foo.blade.php`; the route already exists (`/components/foo`).

## Deployment

Every push to `main` runs the tests, then `.github/workflows/deploy.yml` sends the site to the hosting over SSH.
The `.htaccess` at the project root only opens `docs/public`.
