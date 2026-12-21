# 🧂 SALLT

**S**treams · **A**lpine.js · **L**aravel · **L**ivewire · **T**ailwind

SALLT starts with a Laravel app, Streams Core and the Streams SDK. The SDK generates your app from a recipe rather than copying a starter template.

## Path 1 — Laravel create-project (this repo)

Follow these steps to generate a local Todos example with a public page, an API and an admin panel.

### Prerequisites

- [PHP and Composer](https://laravel.com/docs/12.x/installation#installing-php). Use PHP 8.2 or newer with `dom`, `xml` and `pdo_sqlite` enabled. The starter uses SQLite for the first migration.
- [Node.js and npm](https://nodejs.org/en/download) for the frontend build.

The steps below were tested on Linux with PHP 8.5, Composer 2 and Node.js 24.

### Create the app

Run this from the directory that should contain `my-app`. SALLT has no stable release yet, so Composer needs `--stability=dev`.

```bash
composer create-project ryanthompson/sallt my-app --stability=dev \
  --repository='{"type":"vcs","url":"https://github.com/RyanThompson/SALLT"}'
```

Composer sets up SQLite, runs migrations and starts `php artisan streams:onboard` automatically. If prompted, accept the defaults for this walkthrough. This saves your choices in `streams.onboard.json` without generating the example yet.

### Generate the Todos example

The next command uses the full `--kitchen-sink` recipe instead of the initial defaults. `--apply` generates the example and installs `streams/ui` and `streams/api` through Composer.

> Use `--force` only in the fresh app below. It can overwrite existing scaffold files.

```bash
cd my-app
php artisan streams:onboard --kitchen-sink --apply --force
php artisan migrate
php artisan streams:validate
```

Check that validation reports `3 checked, 0 invalid.` This checks the stream definitions, not the running app.

### Build and run

```bash
npm install
npm run build
php artisan serve
```

Open the URL printed by Artisan and check these paths:

| Path | Expected result |
|---|---|
| `/` | A placeholder page titled **Todos** |
| `/api/streams/todos/entries` | A JSON response, which can have `data: null` before any entries exist |
| `/admin` | The sign-in page if you're signed out, then **Manage Todos** after sign-in |

The generated example is not a complete task manager. **Add Todo** opens a title field but does not yet offer a save button. The admin panel may appear unstyled even after a successful build.

### Other onboarding options

`php artisan sallt:onboard` is an alias for `php artisan streams:onboard`. These are alternatives, not additional installation steps:

| Option | Purpose |
|---|---|
| `--defaults` | Write a minimal recipe without prompts. |
| `--kitchen-sink` | Write the full recipe without prompts. |
| `--json --no-write` | Print the recipe without saving it. |
| `--kitchen-sink --apply --dry-run` | Preview the full recipe without writing files or running Composer. |
| `--apply` | Run the implemented generation steps for the selected recipe. |
| `--surface=js` | Preview the JS path below. |

## Path 2 — JS / front-end (later)

Same discovery fashion for a JS client app. Onboard can ask: *Do you have a Streams API / client to discover?* and coordinate with a Path 1 Laravel SALLT app. Not shipped as a create-project yet; `--surface=js` exercises the shared recipe shape.

## Golden app: `RyanThompson/todos`

When generation works, regenerate a todos app from a kitchen-sink (or documented) recipe and **rebase `ryanthompson/todos` onto that output** so the public sample always matches the generator — not a hand-maintained fork.

## Local dogfood

- The starter uses VCS repositories for Streams packages (see [composer.json](composer.json)). You don't need a local SDK checkout.
- Optional canon: `ln -sfn ../../_packages/ADR-SALLT packages/adr-sallt`
- ADR lens: `adr/0001` · punch list: ADR-SALLT `PUNCHLIST.md`

## License

MIT
