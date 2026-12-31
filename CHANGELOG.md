# Changelog

All notable changes to this template are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). The template derives from
[MicroSymfony](https://github.com/parler-haut-interagir-librement/MicroSymfony), the PHIL version of
[strangebuzz/MicroSymfony](https://github.com/strangebuzz/MicroSymfony); its own changes are listed here.

## [Unreleased]

The next version is 8.2.5.

### Changed

- The version follows the other templates of PHIL, released together: nothing else changes in this one.

## [8.2.4] - 2026-12-29

### Security

- `api-platform/serializer` rises to 5.0.16, and the versions that carry its two advisories of 2026-12-28 are refused:
  GHSA-f4fw-x2vr-6r6w (high) and GHSA-gmjj-x67f-pwrf (medium).
- The floor of `league/commonmark` rises to 2.12, the version that fixes the denial of service of its Embed extension
  (GHSA-5gh6-chcf-gvwv, medium), and `nette/utils` before 4.1.7 is refused (GHSA-hccp-p4jh-xqp3, low).
- The development tools of `vendor-bin/twig` refuse `nette/php-generator` before 4.2.7 (GHSA-gf66-crvh-w4mc, high) and
  `nette/utils` before 4.1.7.

## [8.2.3] - 2026-12-26

### Security

- The floors of `twig/twig` (3.32.1) and `league/commonmark` (2.11.1) rise to the versions that fix their latest
  advisories, CVE-2026-156287 of Twig among them, and `composer audit` of the lock file is back to zero.
- `vendor-bin/twig` refuses `nette/php-generator` before 4.2.5 (GHSA-mp5c-9gfw-hcpj), a development tool only.
- The development tools of `vendor-bin/` refuse the versions that carry an advisory: `twig/twig` before 3.32.1
  (CVE-2026-156285 to CVE-2026-156288) in `twig`, `symfony/http-client` before 8.2.2 in `biome`, `symfony/serializer`
  before 8.2.2 in `composer-unused` and `colinodell/json5` before 3.1 in `infection`.

## [8.2.2] - 2026-12-18

### Added

- Symfony AI Mate in development: `symfony/ai-mate`, `symfony/ai-symfony-mate-extension` and
  `symfony/ai-monolog-mate-extension` (`^1.0@beta`) in `require-dev`, `mate/` initialised, the skills of the extensions
  in `.agents/skills/` (linked from `.claude/skills/`) and the managed block of `AGENTS.md`, imported by `CLAUDE.md`.
  The README and its French mirror describe it under "Tasks".
- `castor template:drift`: clones the template, or reads a checkout given to it, at the branch or tag of `--ref`, and
  lists the tooling files that the project changed or lacks (`.github/workflows`, `docker`, `vendor-bin` and the
  configurations of the gates), then the Composer constraints that differ from those of the template. It fails when it
  finds a drift, so that a scheduled job of the continuous integration of a project signals it.
- The README and its French mirror gain an "Upgrading from the template" section, the checklist for taking a new version
  of the template, and their "Requirements" name Composer 2.11 or later: the 2.2 LTS branch gets no fix after
  2026-12-31.
- `doc/extension-points.md` and its French mirror name the tooling files that `castor template:drift` watches: a
  change made to them on purpose is noted.

### Security

- The floors of the components and bundles touched by the advisories of 2026-12-16 rise to their fixed versions
  (Symfony 8.2.2, UX Turbo 3.9.1), and `composer audit` of the lock file is back to zero.

## [8.2.1] - 2026-12-11

### Added

- Precompressed assets: in prod, `asset-map:compile` writes the Brotli, Zstandard and gzip copies of each compiled
  file at the strongest level, `config/packages/asset_mapper.yaml` listing the three formats so that a missing
  `brotli` or `zstd` command stops the build instead of leaving a warning. `symfony/process`, which runs the two
  commands, moves from `require-dev` to `require`. `docker/Dockerfile` installs both commands, and `docker/Caddyfile`,
  copied over the Caddyfile of the FrankenPHP image, serves the copies of a compiled file with
  `file_server { precompressed br zstd gzip }`, the rest going to `php_server` as before. `castor assets:precompressed`
  compiles the assets for prod and fails when a `.js` or `.css` file lacks one of its three copies; the new `assets`
  job of the continuous integration runs it. `doc/precompressed-assets.md` and its French mirror, listed in the README,
  describe the build, the web server, a check with `curl` by `Accept-Encoding`, and the proxies to trust
  (`SYMFONY_TRUSTED_PROXIES`, unset: none).
- `doc/extension-points.md` and its French mirror: what an application built from the template changes first, where
  it lives, and what the rest of the template expects of it. The README gains a "Documentation" section that lists it,
  its "Requirements", "Contributing" and "License" headings lose their emoji so that `phil-dev check-docs` finds them,
  and its licence section names the holder, a Parler Haut Interagir Librement project.

### Changed

- `PDO::ATTR_EMULATE_PREPARES` is off in `config/packages/doctrine.yaml`: under MySQL, `pdo_mysql` no longer emulates
  the prepared statements, the server prepares them and returns typed values. PostgreSQL already prepared them on the
  server and SQLite ignores the option. The test suites pass on MySQL 8.4.
- Symfony 8.2.1 in the lock, its first maintenance release, the requirements kept at `^8.2`: among its fixes, a `$`
  in the path of an `access_control` entry or a firewall no longer matches before a trailing newline, and the
  comparison constraints of the Validator refuse a value they cannot compare instead of letting it pass.
- The entities of `src/` are found by the container scan of Symfony 8.2: `auto_discover_entities: true` next to
  `auto_mapping: true` in `config/packages/doctrine.yaml`, which no longer maps `App\Entity` by hand, and the bundles
  keep mapping their own entities. An entity is mapped wherever it lives in `src/`. `src/Entity/` is no longer excluded
  from the services in `config/services.yaml`, an exclusion that would hide the entities from the discovery; Symfony
  leaves them out of the container by itself. The new `EntityDiscoveryTest` checks that no `App\` namespace is mapped
  and that `Book` is.
- `ContainerTest` leaves out the definitions tagged `container.excluded`, such as the entities the scan of `src/` now
  finds: they are no services.

### Fixed

- Rector: PHPStan is held at 2.3.x in `vendor-bin/rector`, because PHPStan 2.4.0 crashes Rector 2.9.2
  (`array_values(null)` in `PhpDocNodeResolver`, on type aliases).

### Security

- API Platform 5.0.14 in the lock, the requirements kept at `^5.0`: from 5.0.11, the serializer no longer follows the
  dotted keys of an input DTO as property paths, which went past `#[Ignore]` and wrote to related entities
  (GHSA-74mw-9v8j-74g2).
- `twig/markdown-extra` is required at `^3.31.1`, the release that fixes GHSA-cxp7-29fv-2j25.
- The image of `docker/Dockerfile` is to be built again, with `docker compose build --pull`, so that its floating tag
  `dunglas/frankenphp:1-php8.5` takes FrankenPHP 1.14.1, a security release that embeds the Mercure hub 1.1.7.
  `FRANKENPHP_CONFIG` in `compose.yaml` declares the worker by its `file`, without a `match` rule, builds no `root` from
  the request, and OPcache's JIT stays off: none of the three advisories of FrankenPHP (GHSA-2v8j-j26h-cpx5,
  GHSA-h69m-723r-5w86, GHSA-hg2f-3j3f-v3r3) reaches the template as it is shipped.

## [8.2.0] - 2026-11-29

### Added

- `symfony/panther` 2.4 as a development requirement, its `ServerExtension` in `phpunit.dist.xml` and its variables in
  `.env.test`: the E2E suite, `HomeActionTest`, opens the home page in Chrome on `localhost`, waits for the theme its
  Stimulus controller sets on the root element, then switches it to dark with a click, which proves that the
  JavaScript of the page runs. `castor test:e2e` runs it alone, with Chrome and chromedriver on the `PATH`; the suite
  is left out of the `suites` of `PHIL_CASTOR`, so `castor test`, `castor coverage`, `castor ci` and the continuous
  integration need no browser. `/drivers/` is ignored by git.
- `bin/console app:example:seed` and `castor seed`: a few example books, in the public domain, added to an empty
  database, and an API token for `example-client` with the scope `books:write`, printed alone on the last line;
  `--expires` sets its lifetime. The browser demo runs it on its embedded copy when it is built, so its page shows the
  example token and the API starts with books.

### Changed

- Symfony 8.2.0, its stable release, instead of its release candidate: the Symfony components required at `^8.2`, kept
  on 8.2 by `extra.symfony.require`.

### Removed

- `AppControllerTest`, the E2E test on the kernel client with Panther commented out, replaced by `HomeActionTest`.

## [8.2.0-RC2] - 2026-11-26

### Added

- The route smoke test of `phil/dev-tools` in the functional suite, `RouteSmokeTest`: every GET route that needs no
  parameter answers under 500, `/api/docs`, the entry point of the API and the GET collection of each resource
  included; only the error routes of API Platform, the profiler and the error preview are left out.

### Changed

- `phil/cors-bundle` ^0.1.0@alpha answers the cross-origin requests on `/api` instead of NelmioCorsBundle:
  `config/packages/phil_cors.yaml` keeps the origins of `CORS_ALLOW_ORIGIN`, the methods, the headers and the
  `max_age`, without credentials; preflights are answered before the firewall, every answer of `/api` varies on
  `Origin`, and `CorsTest` checks a preflight, a simple request and a refused origin.
- The configuration back in YAML: `config/packages/*.yaml` with `when@dev`, `when@test` and `when@prod` blocks,
  `config/routes.yaml`, `config/routes/*.yaml` and `config/services.yaml`; only `config/bundles.php` and
  `config/preload.php` stay PHP. `castor lint:yaml` checks `config/` too.
- `phil/dev-tools` ^0.2.1@alpha.
- `castor.php` imports the common tasks of `phil/dev-tools` (`resources/castor/tasks.php`) and sets them through
  `PHIL_CASTOR`: it keeps only the tasks of this application (the servers, the database, the API token,
  `test:schema`, `lint:doctrine`, `lint:openapi`, `helpers:check-requirements`). The task names stay; `castor lint`
  runs `lint:doctrine` and `lint:openapi` after the common lints, `castor ci` runs `test:schema` after them, and
  `test:suite` is new. `test:coverage` reads the threshold itself: `bin/coverage-checker.php` is gone, and PHPUnit
  writes its coverage summary without colours.
- Every requirement of `composer.json` at its latest minor (`symfony/ux-turbo` ^3.8, `symfony/stimulus-bundle` ^3.8,
  `twig/twig` ^3.31, `symfony/flex` ^2.12, `phpunit/phpunit` ^13.4…), the Symfony components at `~8.2.0`, and the lock
  updated.

### Removed

- `nelmio/cors-bundle` and `config/packages/nelmio_cors.yaml`, replaced by `phil/cors-bundle`.
- `StaticRoutesSmokeTest`, replaced by `RouteSmokeTest`.

## [8.2.0-RC1] - 2026-11-25

### Added

- The application of MicroSymfony, without its form and Stimulus examples: the home page that shows the README in
  English or in French, the slug endpoint, the custom error template, the five test suites and the PHIL identity (the
  name, the logo, the copyright linked to ph-il.ca, the credit to Strangebuzz).
- Symfony 8.2 from its first release candidate, on PHP 8.5 or later, every other dependency at its latest version.
- `composer create-project phil/apisymfony`: the package is of type `project`.
- API Platform 5, REST only: JSON-LD and JSON for the resources, merge-patch for the changes, problem details
  (RFC 9457) for the errors, the OpenAPI document and its Swagger UI under `/api/docs`.
- An example resource, `Book`, on Doctrine ORM: read by everyone, created, changed and deleted with a token that holds
  the scope `books:write`.
- The API tokens of `phil/api-keys-bundle`: a stateless firewall on `/api` with the `access_token` authenticator of
  Symfony, the scopes as roles and attributes, refusals answered `401` and `403` as problem details, the owners kept
  by a user provider in memory, `castor token` to create one.
- `phil/api-contract-bundle`: problem details for the refusals of the firewall and for `ProblemException`,
  `#[Idempotent]` and `#[DeprecatedEndpoint]` ready for the controllers, and the OpenAPI document checked against the
  rules of an unversioned REST and JSON API, by `castor lint:openapi` and by a test.
- Doctrine ORM 3 with its migrations: SQLite by default for the Symfony binary, PostgreSQL in `compose.yaml`, MySQL
  documented; one migration, written through the schema API of Doctrine DBAL, runs on the three.
- NelmioCorsBundle: cross-origin requests on `/api`, from the origins of `CORS_ALLOW_ORIGIN`.
- Tasks run by Castor only: the servers, the migrations, an API token, tests by suite, coverage and its threshold,
  mutation testing, the taint analysis, every lint, every fixer, the local continuous integration and the git hooks.
- The quality gates of `phil/dev-tools`, each tool in its own `vendor-bin/` directory, the Doctrine mapping and the
  OpenAPI contract besides; tests that name what they cover, PHPUnit failing on a deprecation, a notice or a warning;
  the code coverage at 100 %.
- `compose.yaml`: FrankenPHP in worker mode, with its workers restarted when a file changes, and PostgreSQL.
- Sentry in the production environment, off while `SENTRY_DSN` is empty.
- A GitHub Actions workflow: security, tests on PHP 8.5 and 8.6 with the coverage threshold and the migrations against
  the Doctrine mapping (`castor test:schema`, also in `castor ci`), lints; the security files of `phil/dev-tools` in
  `.github/`.
- The README and its French mirror: the quick start, the API and its tokens, the tasks, the quality gates, the
  differences from MicroSymfony, what the template does not ship, the other PHIL templates and what is built with it.
