# sitov.ro: personal CV site with a CMS and mini-projects (plan)

Written 30 Nov 2026 for a later session to pick up. Nothing here is built yet.

**Goal.** Turn sitov.ro into Cristian's personal site:
- a CV that gives his long web experience its due and tells the recent move into AI;
- a separate list of his other projects;
- the small apps he hosts here (today: the election turnout pages), each in its own folder under `app/`.

The content is edited in a CMS. Data can be seeded from his LinkedIn account. The design is black, animated and typography-led.

**Reading of "each miniproject has domain space in `app/`":** one namespace folder per mini-project, `app/Projects/<Name>/`. Each holds its own routes, controllers, models, views, migrations and commands. The site shell and the CMS sit outside these folders. Confirm this with the user at kickoff.

## Read first

- `~/Work/apb/AGENTS.md`: the workspace rules. The production server is read-only, and every server write needs the user's yes. Secrets stay where they are (never read `.env`). The deploy-trust list is there too.
- `CLAUDE.md` in this repo: the layout and the deploy.
- `docker/ledger.yaml`, entry `sitov.ro`, plus `docker/README.md`, which covers wiring a site into the local mirror.
- The open sitov.ro items in `~/Work/apb/docs/plan.md`: Laravel 11.33.2, open `/register`, the certificate, the Vite error, the dead `/alegeri2024/` block and `/varsta`.

## Facts this plan rests on (true on 30 Nov 2026)

**The app**
- Laravel 11.33.2 with Tablar (Bootstrap) and Vite 5, on PHP 8.3 in the shared `www` FPM pool, which runs as www-data.
- MySQL database `sitov_ro_alegeri2024`. Election data comes from AEP's public JSON, fetched by `app/Console/Commands/*`. Nothing is scheduled.
- Two auth stacks are installed: laravel/ui `Auth::routes()` in `routes/web.php`, and Breeze `routes/auth.php`. Both name `password.reset` and `password.update`, so `route:cache` is off in `deploy.yml`. Registration is open.

**Production**
- Production runs from release directories:
  - `/var/www/sitov.ro/current -> releases/<ts>`;
  - `shared/.env`;
  - `shared/storage`, with `public/storage -> storage/app/public -> shared`.
- `APP_ENV=production` and debug is off.
- The config cache is built on each deploy, so a `shared/.env` change needs a deploy (or `config:cache` in `current/`).

**Deploy**
- Push `main`, then run the `Deploy` workflow by hand (`gh workflow run deploy.yml -R CristianSitov/psifos --ref main`). It logs in as `psifos`, builds in CI (composer `--no-dev`, Node 22), migrates, caches and switches.
- **psifos is not deploy-trusted:** each push to `main` and each deploy needs the user's yes.

**Other**
- **No uploads:** nothing is uploaded today, so `shared/storage` holds only logs and views. Nothing backs up this site's data yet.
- **Baseline for "nothing broke".** A comparison URL list of 13 paths:
  - `/`, `/login`, `/register`, `/status.json`, `/prezidentiale2025`, `/password/reset`, `/build/assets/app-*.css` and `/robots.txt` give 200;
  - `/dashboard` gives 302 to `/login`;
  - `/varsta` gives 500 (table `votes` is missing);
  - `/alegeri2024/` gives 404;
  - `/assets/logo.svg` gives 200, and `/.env` gives 403.

## Hard constraints

1. **CMS writes only to the database or to `shared/`.** Anything written inside `releases/<ts>` disappears on the next deploy. That rules out a flat-file CMS that stores content in the code tree, unless its content driver is the database.
2. **Uploads need a backup before go-live.** The DB and media backup is part of this project. The user's standing rule is that no files may be lost.
3. **Elections keep working.** Every elections URL keeps answering as it does today throughout. `/varsta` stays a 500 until someone decides to fix or drop it.
4. **Public content is the user's.**
   - Don't invent career facts, dates or the AI story. The user writes or approves every line.
   - The project list needs the user's OK.
   - The site never shows server details, repo names, internal tooling or incidents.
5. **The LinkedIn archive stays on the Mac.** It holds messages and contacts. Only the extracted CV fields ever leave the Mac, and the archive goes in no repo and onto no server. No scraping, and no agent logins to LinkedIn: the user downloads the archive and creates any LinkedIn developer app.
6. **Content works without JavaScript.** Pages are server-rendered and fully readable without JS. Animation is an enhancement and honours `prefers-reduced-motion`.
7. **Work on a feature branch.** Each push, deploy, server write and ledger change is a named checkpoint (see the end).

## Decisions for the user (ask at kickoff)

| # | Decision | Recommendation |
|---|---|---|
| D1 | CMS | **Filament** (a database-backed admin panel) on the existing app. It fits constraint 1 and the release deploy, and the other apps are Laravel. Alternatives: Statamic with its Eloquent driver, or a small hand-built admin. |
| D2 | Languages | English first; Romanian as a second locale only if he wants it from day one. |
| D3 | What to stress | Which roles, years and themes lead, and how the AI part is told. The user supplies it; the session drafts structure, not facts. |
| D4 | Database | Keep `sitov_ro_alegeri2024` for everything, which needs no server change. The other option is a new `sitov_ro` database, which needs a server write, a ledger change and a second connection for the elections tables. |
| D5 | Contact | A `mailto:` link, which needs no mail setup. Or a form: postfix already relays to Resend, but a form needs spam protection. |
| D6 | Public auth | None. Keep only the admin login, and drop public `/login`, `/register` and `/dashboard`, redirecting them away. |
| D7 | CV download | A print stylesheet first; a generated PDF only if he wants one. |
| D8 | Canonical host | `sitov.ro`, with `www` and `sitov.is-a.dev` redirecting to it. This needs a certificate that covers them, which is a server write. |

### Decided at kickoff (30 Nov 2026)

| # | The user chose |
|---|---|
| D1 | **A small hand-built admin**, not Filament. Wherever this plan says Filament or "the admin package", read: our own Blade admin under `/admin`. |
| D2 | English only. |
| D3 | Asked when content work starts (Phase 3). |
| D4 | **A new `sitov_ro` database** for the site, with the elections tables staying in `sitov_ro_alegeri2024` on a second connection, `elections`. Creating the DB and its user is a server write, and the ledger changes too: both are ⛳ in Phase 6. Phase 1 already gives the Elections module its own connection. While both connections name the same database, nothing changes. |
| D5 | A `mailto:` link. |
| D6 | **No public auth.** Both stacks go in Phase 1, and the old auth URLs redirect to `/`. The only login is the admin's, and it needs a second factor: TOTP or a passkey/security key (Phase 2). |
| D7 | A print stylesheet. |
| D8 | `sitov.ro`, with `www` and `sitov.is-a.dev` redirecting to it. |
| Layout | Confirmed: `app/Projects/<Name>/`. |

**Kickoff check results (30 Nov 2026)**
- Filament 5.12.2 resolves with Laravel 13.44.1, Livewire 4.4.10 and Tablar 13.8.0 on PHP 8.3, and production's PHP 8.3 has intl, gd and imagick. It wasn't chosen (D1), but the result stands if that changes.
- Tablar 13 no longer requires laravel/ui. `staudenmeir/laravel-cte` 1.13 needs Laravel 13.
- **LinkedIn.** The self-serve "Member Data Portability API (Member)" product is open to EEA and Swiss members, with no partner review. The user requests access in the developer portal and generates a 60-day token with its token tool.
  - The Member Snapshot API's domains include `PROFILE` (headline and summary), `POSITIONS`, `EDUCATION`, `SKILLS` and `CERTIFICATIONS`.
  - The docs disagree on the scope name (`r_dma_portability_self_serve` vs `r_dma_portability_member`).
  - The optional "Sync from LinkedIn" route is therefore possible.
- **The export archive** wasn't on the Mac at kickoff. LinkedIn's help page lists no CSV names, so name them from the real archive.
- **Tests.** `RefreshDatabase` ran against the app's own database. Tests now use `sitov_ro_testing` (phpunit.xml), so they no longer wipe the mirror's production copy.

## Verify at kickoff (don't trust memory or blogs)

- **Admin package vs Laravel 13.** In the mirror's `heritage-php83`, run `composer require filament/filament --dry-run` against the upgraded app. The 30 Nov search found only community kits that pair Filament 5 with Laravel 13, and no official matrix.
- **LinkedIn API route.** The old full-profile API (`r_fullprofile`) is closed. LinkedIn's Member Data Portability API (built for the EU's DMA) may let an EU member pull their own data. Read the official Member Snapshot API docs: which domains include positions, education and skills, and whether a self-serve app qualifies. If it doesn't, the export archive is the only route.
- **Export contents.** Name the files from a real archive the user has downloaded, not from memory.

## Architecture

### Mini-projects (`app/Projects/<Name>/`)

```
app/Projects/Elections/
  ElectionsServiceProvider.php   registers routes, views (namespace "elections"), migrations, commands
  routes.php
  Http/Controllers/  Models/  Console/Commands/
  resources/views/
  database/migrations/
  project.php                    manifest: slug, title, summary, status, public, entry route
```

- `App\Providers\ProjectsServiceProvider` finds each `app/Projects/*/project.php` and registers that project's provider. Removing a folder removes the project.
- A project keeps its own public paths. Elections keeps `/prezidentiale2025`, `/status.json` and `/varsta` as they are.
- `php artisan make:project <Name>` scaffolds the folder.
- The CMS reads the manifests to list mini-projects. Text written about a project lives in the CMS; whether it exists comes from the code.

### CMS (assuming D1 = Filament)

- Panel at `/admin`. One admin user, created with an artisan command; no registration. Turn on the package's multi-factor login if it has one.
- **Content models:**
  - `Profile`: name, headline, summary, the AI-transition story, portrait, links.
  - `Experience`: organisation, role, start and end, location, description, highlights, era tag (`foundation` or `ai`), featured flag, order.
  - `Education`, `Skill` (with group and era), `Certification`.
  - `WorkProject`: the other projects, listed separately. Title, URL, his role, period, summary, image, tags, visible, order.
  - `MiniProject`: CMS text for each `app/Projects` module, keyed by slug.
- Every importable model carries `source` (`linkedin` or `manual`), `source_key`, `imported_at` and `edited_at`.
- **Media** goes on the `public` disk, which is `shared/storage/app/public` on the server, with resized variants. Nothing goes in `public/` of the release.

### LinkedIn import (CMS is the source of truth)

1. **On the Mac:** `php artisan cv:extract-linkedin <archive.zip>`, run in the mirror, reads only the profile files. These are confirmed at kickoff, for example profile, positions, education, skills and certifications. It writes `cv-import.json` outside the repo, which is gitignored and holds only CV fields.
2. **In the admin:** an "Import from LinkedIn" action uploads that JSON, previews a diff and applies it. Nothing uploaded is stored.
3. **Merge rule:**
   - A new `source_key` creates a draft record.
   - An existing record has only its empty fields filled.
   - A record edited in the CMS (`edited_at` later than `imported_at`) is never overwritten.
   - Nothing is deleted by an import.
4. **Optional, only if the kickoff check says yes:** a "Sync from LinkedIn" OAuth action using the portability API, feeding the same merge step.

Ask the user to request the export now: LinkedIn → Settings → Data privacy → Get a copy of your data. The full archive can take up to a day.

### Public site

**Pages:**
- `/`: hero, the career story as a timeline that turns at the AI era, featured work, and contact.
- `/cv`: the full CV, printable.
- `/work`: the other projects, separately. Draw candidates from the ledger's public sites and let the user pick and describe them: heritageoftimisoara.ro, windowsoftimisoara.ro, whyculturematters.eu, commonheritage.eu, camineinmiscare.ro, prinbanat.ngo, prinbanat.ro, casteluldeapa.ro, the HoT mobile app, vidconcept.com.
- `/lab`: the mini-projects hosted here, Elections first.

**Stack:**
- Blade with Tailwind 4 and a small JS layer, Alpine, plus GSAP or CSS scroll-driven animations; pick in the design gate.
- No SPA. The election pages keep Tablar inside their own module until the user wants them restyled.

**SEO:**
- Titles and descriptions, and Open Graph images.
- JSON-LD `Person`, a sitemap, and canonical URLs per D8.

**Budget:**
- Mobile LCP under 2.5 s.
- First-load JS under about 100 KB gzipped, excluding an optional WebGL layer that loads after first paint.
- WCAG AA contrast on black.

## Phases

Each phase ends with something runnable. Checkpoints are marked ⛳ and wait for the user's yes.

**0. Kickoff and local setup**
1. Read the files above, then ask D1–D8.
2. Run the checks under "Verify at kickoff".
3. Wire sitov.ro into the mirror. Another session started this on 30 Nov: it added a repo `Makefile`, `.env.docker`, a `Local` section in `CLAUDE.md` and a `docker/mirror/sites` line. Check what landed in git and whether https://sitov.ro.local serves, then finish only what is missing:
   - Add `sitov.ro` to `docker/mirror/sites`, then run `make -C docker config`. The ledger already has `mount: /var/www/sitov.ro/current`.
   - Add a repo `Makefile` with `up`, `pull-db` and `artisan` targets like the other sites. `pull-db` runs `mysqldump --single-transaction` over SSH, which is read-only.
   - The user runs `make -C docker hosts`, which needs sudo.
4. ⛳ Commit the workspace changes and push them.

**1. Foundation (ships on its own, before any CMS work)**
1. Upgrade Laravel 11 → 12 → 13, one major at a time, with the tests green after each.
2. Drop laravel/ui: remove `Auth::routes()` and Tablar's auth views if unused. Apply D6.
3. Turn `route:cache` back on in `deploy.yml`.
4. Fix the guest layout's `resources/css/app.css` Vite reference, or remove the layout.
5. Move Elections into `app/Projects/Elections/` behind `ProjectsServiceProvider`.
6. **Acceptance:** the 13-URL baseline is unchanged, except auth URLs that D6 removed (now redirects), and `php artisan route:list` matches apart from those.
7. ⛳ Push `main`, then ⛳ Deploy.

**2. CMS and content model**
1. Install the admin package from D1 and add the models, migrations and admin resources above.
2. Add the admin-user artisan command and media handling on the public disk.
3. Write feature tests for the merge rule and for "CMS writes only to the DB or `shared/`": no writes under `base_path()` except `storage/`.

**3. LinkedIn import**
1. Build `cv:extract-linkedin` against the user's real archive, then the admin import action and its diff preview.
2. Do the first import locally. The user edits the content in the local admin.
3. Getting the content to production is decided here. Either the same JSON is imported through the production admin, or a `cv:export-content` / `cv:import-content` pair moves the reviewed content. No database is copied up.

**4. Design gate**
1. Produce 2–3 directions as static mock-ups of `/` and `/cv`, each with a motion sketch. The `design-shotgun` and `impeccable` skills fit.
2. Common brief: near-black ground, one accent, large type, and the career shown as eras that turn at AI. Restrained motion: scroll reveals, a timeline that draws itself, and an optional subtle generative background. Reduced-motion and no-JS fallbacks.
3. ⛳ The user picks a direction before any page is built.

**5. Public site**
1. Build the pages, the print CSS, SEO and the budget checks.
2. Fill in content with the user.
3. Run Lighthouse and axe on mobile and desktop.

**6. Before go-live: backups and server items**
1. **Backups.** A weekly read-only pull to the Mac of a `mysqldump --single-transaction` and of `shared/storage/app/public`. Reuse the pattern and checks of `~/Work/apb/scripts/hot-images-backup.py`, either as a second target or as a small sibling script.
   - Test a restore into the mirror.
   - Document it in `docs/server.md`.
2. ⛳ Server: expand the certificate to `www.sitov.ro` and `sitov.is-a.dev`, and add their redirects (D8).
3. ⛳ Server: remove the dead `/alegeri2024/` vhost block.
4. ⛳ Server (D4 chose a new database): create `sitov_ro` and its user.
   - Point the default connection at it, and set `DB_ELECTIONS_*` to the old database. Both are `shared/.env` writes.
   - Before the first deploy against it, copy the six Elections rows (`2024_11_23_*`, `2024_11_24_*`, `2025_05_17_*`) from the old `migrations` table into the new one. If they're missing, `migrate --force` tries to create the voting tables again and the deploy stops before switching.
   - The old `users`, `sessions`, `cache` and `jobs` tables stay behind in `sitov_ro_alegeri2024`. The 33 bot accounts go nowhere.
5. ⛳ Update the ledger entry (status, notes, `db`) after checking the server.

**7. Go-live**
1. Merge the feature branch.
2. ⛳ Push `main`, then ⛳ Deploy.
3. Check the baseline URLs and the new pages, then logs and Lighthouse.
4. Update `CLAUDE.md`, `~/Work/apb/AGENTS.md` and `docs/plan.md`, then ⛳ push the workspace.

## Checkpoints, all in one place

- Every push to psifos `main` and every `Deploy` run.
- **Server writes:** the certificate, vhost edits, a database or DB user, a crontab, and anything in `shared/`.
- Ledger changes, and workspace pushes.
- Picking the design direction.
- **Content:** the published text of the CV and of the project list, before go-live.
