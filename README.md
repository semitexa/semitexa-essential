# Semitexa Essential

The light project skeleton of Semitexa, for small sites: server-rendered pages, PHP with Swoole, SQLite and Redis. It holds only the packages a page needs, so more sites fit on one server.

It is not a separate framework. The packages are the ones [semitexa/ultimate](https://github.com/semitexa/semitexa-ultimate) uses, at the same versions; Ultimate only has more of them.

## Start a project

You need Docker with Compose v2 and a user in the `docker` group. PHP and Composer run in the container.

```bash
curl -fsSL https://semitexa.com/install.sh | bash -s my-site --essential
cd my-site
bin/semitexa server:start      # prints the address
bin/semitexa orm:sync          # creates the tables in var/database/semitexa.sqlite
```

`--essential` comes with the first release of this package. An older `install.sh` answers `Unknown option` and makes a project of the full set.

`composer create-project` alone is not an install path: `bin/semitexa`, the Dockerfile and the compose files come from the installer.

The page at `/` is the module `src/modules/Welcome/`. Change it, or put a module of your own beside it.

## What is in it

| Package | Why |
|---|---|
| `semitexa/core` | the server, routes, the container, sessions in Redis |
| `semitexa/orm` | the data, in one SQLite file |
| `semitexa/ssr` | pages from Twig templates, assets, the sitemap |
| `semitexa/theme` | the page a visitor sees on a 404 or a 500: `semitexa/ssr` takes its template from here |
| `semitexa/locale`, `semitexa/tenancy`, `semitexa/scheduler`, `semitexa/platform-settings` | `semitexa/ssr` requires them |
| `semitexa/update`, `semitexa/installer` | `bin/semitexa update` and the project's own files |

For development it also has PHPUnit, PHPStan and `semitexa/testing`: `bin/semitexa test:run`, `bin/semitexa sh -c 'composer phpstan'`.

## When a site needs more

| The site needs | Add |
|---|---|
| an admin where its owner edits the pages | `composer require semitexa/cms` (brings `os`, `platform-ui` and `media`) |
| uploads and resized pictures | `composer require semitexa/media` |
| pages for a signed-in visitor | `composer require semitexa/rbac` (brings `auth` and `authorization`) |
| calls to a language model | `composer require semitexa/llm` |
| the agent tools (`ai:verify`, `make:page`) | `composer require --dev semitexa/dev` |
| everything Ultimate has | the packages of `semitexa/ultimate`, the same way |

`semitexa/cms` is the heavy one: it brings 17 packages and, measured on one site, 18 MB of memory at rest. A site that needs it gains little from starting here.

Composer runs in the container: `bin/semitexa sh -c 'composer require semitexa/media'`. After adding a package: `bin/semitexa orm:sync`, then `bin/semitexa server:restart`.

Before `semitexa/media` or `semitexa/cms`, take the line `PHP_INI_SCAN_DIR=…` out of `.env` and `.env.essential` and run `bin/semitexa server:restart`: the light set starts PHP without imagick, which resizes the pictures, and Composer refuses the package without it.

A project that grew into Ultimate can say so: in `composer.json`, set `extra.semitexa.skeleton` to `semitexa/ultimate`, and `bin/semitexa update` tells about new packages of that set.

## Settings

The installer writes what makes the project light into `.env.essential` and into `.env`: SQLite, no NATS, one server process, small shared tables (they take 40 MB less than the defaults), PHP without imagick (5 MB less), and no worker process that waits for the schedule (50 MB less: what is due is looked at once a minute). `.env` is not committed, `.env.essential` is: where a clone of the project has no `.env`, the first `bin/semitexa` command makes it from `.env.essential`.

MySQL instead of SQLite: set `DB_DRIVER=mysql` and the `DB_*` settings in `.env`. The site's code does not change; its data has to be copied over.

## Redis stays

Sessions, live updates (SSE), rate limits and the cache live in Redis. Without it a restart signs everybody out and live tables never load, and the application takes more memory, not less: the same data then sits in its own shared tables.

## Moving a page from Ultimate

Ultimate puts the styles of `semitexa/platform-ui` on every page, its reset among them. A site that never used that package may still look a little different without them: compare the pages, and put the few rules it leaned on into the site's own styles.

## Learn more

- Documentation: https://semitexa.com/docs
- Security reports: https://github.com/semitexa/semitexa-essential/security/advisories/new
