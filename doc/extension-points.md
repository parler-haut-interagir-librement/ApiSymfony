# Extension points

ApiSymfony is a template: an application starts from a copy and owns every file of it. This page lists what an
application usually changes first, where it lives, and what the rest of the template expects of it.

## Resources

| What | Where | What the template expects |
|---|---|---|
| A resource of the API | a Doctrine entity marked `#[ApiResource]`, as [`Book`](../src/Entity/Book.php), and its repository, as [`BookRepository`](../src/Repository/BookRepository.php) | Found anywhere in `src/` by `auto_discover_entities`; a field added to it needs a migration (`bin/console make:migration`), and the serializer groups say what is read and what is written |
| The rights of the operations that write | the `security` expression of each operation, as `Book::WRITE` | A scope of the token, checked by the `API_SCOPE` voter of `phil/api-keys-bundle`; each scope is declared in [`phil_api_keys.yaml`](../config/packages/phil_api_keys.yaml) |
| The example data | [`SeedExampleCommand`](../src/Command/SeedExampleCommand.php), [`BookFactory`](../tests/Factory/BookFactory.php) | The command fills an empty database only; the API tests build their books with Foundry |
| The OpenAPI contract | [`phil_api_contract.yaml`](../config/packages/phil_api_contract.yaml) | `OpenApiContractTest` checks the document at the `recommended` level; an error under `/api` is answered as problem details (RFC 9457) |

## Clients and security

| What | Where | What the template expects |
|---|---|---|
| The owners of the tokens | the `api_clients` provider of [`security.yaml`](../config/packages/security.yaml) | Kept in memory in the template; an application with accounts replaces it with its own provider, an entity provider for instance |
| The tokens | [`phil_api_keys.yaml`](../config/packages/phil_api_keys.yaml) | `API_KEYS_HASH_KEY` holds 32 random bytes or more, from the secrets vault outside of development |
| Cross-origin requests | [`phil_cors.yaml`](../config/packages/phil_cors.yaml) | Allowed on `/api` only, from the origins that `CORS_ALLOW_ORIGIN` matches |
| The error reports | [`sentry.yaml`](../config/packages/sentry.yaml) | Sent in production only, when `SENTRY_DSN` is set |

## The home page

| What | Where | What the template expects |
|---|---|---|
| The page | [`HomeAction`](../src/Controller/HomeAction.php), its template in `templates/App/Controller/` | The route is named after the class, as `HomeAction::class` |
| The languages | [`translation.yaml`](../config/packages/translation.yaml), [`translations`](../translations) | Each key in English and in French |

## Tasks and quality gates

| What | Where | What the template expects |
|---|---|---|
| A task | [`castor.php`](../castor.php) | Each task through Castor; `composer.json` holds no task script |
| An exception to a shared gate | [`phil-dev.php`](../phil-dev.php) | A library used by `src/` is added to `deptrac.allow` after `composer.json` requires it; a package used only by the configuration goes to `unused.ignore` |
| A tooling file of the template | `.github/workflows`, `docker`, `vendor-bin`, the configurations of the gates | Kept as the template ships it; `castor template:drift` lists each change as a drift, so a change made on purpose is noted (README, "Upgrading from the template") |
