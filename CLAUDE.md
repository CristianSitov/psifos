# psifos (sitov.ro)

Laravel 13 app, becoming Cristian's personal CV site (plan and decisions: `docs/cv-site-plan.md`). MySQL database `sitov_ro_alegeri2024`.
Workspace-wide rules (read-only server, secrets, deploy trust) are in `~/Work/apb/AGENTS.md`; this repo is not deploy-trusted.

There is no public auth. The old `/login`, `/register`, `/dashboard` and similar URLs redirect to `/`. The only login will be the admin's, with a second factor.

## Mini-projects (`app/Projects/<Name>/`)

Each mini-project is a folder holding its own routes, controllers, models, views (namespace `<slug>::`), migrations and commands.
Its `project.php` manifest names its provider, and `App\Providers\ProjectsServiceProvider` registers every manifest it finds.
Deleting the folder removes the project. A project keeps its own public URLs.

**Elections** (`app/Projects/Elections`): Romanian election turnout and results from AEP's public JSON.
- Its URLs are `/prezidentiale2025`, `/status.json` and `/varsta`. `/varsta` is a 500 because table `votes` is missing; fixing or dropping it is the user's call.
- Tablar (Bootstrap) is used only here. The module overrides three Tablar views in `resources/views/tablar`: no top bar, Highcharts, and Tablar 11's footer.
- Its tables use the `elections` connection. That connection falls back to the default `DB_*` settings unless `DB_ELECTIONS_*` is set.
- The fetchers are `app:fetch:hours:*`, `app:fetch:results:*` and `app:fetch:finals`. Each polls AEP and writes what it gets.
  `routes/console.php` schedules none of them: they ran only while a count was live. Don't uncomment one without the user's say-so.

## Local

Served by the workspace mirror at https://sitov.ro.local (this folder is `/var/www/sitov.ro/current` there, with production's
vhost and `www` pool). `make setup` once (composer, key, production's DB, assets), then `make up`; `make help` lists the rest.
`make pull-db` brings production's data, real user accounts included: the dump (`sitov_ro_alegeri2024.sql`) stays gitignored.
`make test` runs the suite against `sitov_ro_testing`: the tests refresh their database, so never point them at the app's own.

## Production

`/var/www/sitov.ro`, served by the shared `www` FPM pool (www-data), PHP 8.3. Release directories since 30 Nov 2026:

```
/var/www/sitov.ro/
  current -> releases/<timestamp>
  releases/<timestamp>/   built by GitHub Actions (composer --no-dev, vite build); 5 kept
  shared/.env             server only
  shared/storage/         logs and compiled views (no uploads)
```

nginx serves `current/public` with `$realpath_root`. www-data's crontab runs `schedule:run` from `current/`. No queue worker.

## Deploy

Push `main`, then run the workflow by hand; a push alone deploys nothing:

```bash
gh workflow run deploy.yml -R CristianSitov/psifos --ref main
```

It runs `migrate --force`, the config/route/view/event caches and a boot check before switching `current`.
After editing `shared/.env`, deploy again or run
`php8.3 artisan config:cache` in `current/`. Envoy is retired and refuses to run.
