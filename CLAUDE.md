# Unlimited Messaging SDK - Claude Context

## What this repo is

Public SDK repository for the [Unlimited Messaging](https://unlimitedmessaging.app) API.
It exposes a TypeScript (npm) and a Python (pip) client generated automatically from the OpenAPI spec, for sending and receiving WhatsApp, email and SMS from the user's own accounts.

The private NestJS API lives in a separate private repo. This repo only holds:
- the OpenAPI spec (source of truth pushed here via PR from the private repo)
- the Fern generator configuration
- the generated SDK files
- usage examples

## How it works

```
Private API repo (NestJS)
  → generates openapi.yaml
  → opens a PR here with the updated spec
  → dev merges PR
  → GitHub Action triggers:
      1. fern generate --group sdk --local  → regenerates sdk/, commits
      2. npm publish                         → publishes TypeScript to npm
      3. pypa/gh-action-pypi-publish         → publishes Python to PyPI (Trusted Publishing, attestations)
```

## Key files

| File                              | Role                                                                                                          |
| --------------------------------- | ------------------------------------------------------------------------------------------------------------- |
| `openapi.yaml`                    | OpenAPI 3.0 spec, auto-synced from the private API                                                            |
| `fern/generators.yml`             | Fern config: `sdk` group (local output to sdk/) and `production` group (unused, publishing is done directly) |
| `fern/fern.config.json`           | Fern org + CLI version                                                                                        |
| `fern/openapi-overrides.yml`      | Short SDK method names (`messages.send`, `accounts.list`...) merged over `openapi.yaml` at generation time   |
| `scripts/check-overrides.py`      | Fails when an operation in `openapi.yaml` has no entry in the overrides file (run in CI before generation)  |
| `sdk/typescript/src/`             | Generated TypeScript SDK source (compiled JS + .d.ts), deleted/recreated by Fern                             |
| `sdk/typescript/package.json`     | npm package config, survives Fern regen (outside `src/`)                                                     |
| `sdk/typescript/README.md`        | npm package README, survives Fern regen (outside `src/`)                                                     |
| `sdk/python/unlimited_messaging/` | Generated Python SDK source, deleted/recreated by Fern                                                       |
| `sdk/python/pyproject.toml`       | Python package config, survives Fern regen (outside `unlimited_messaging/`)                                  |
| `sdk/python/README.md`            | PyPI package README, survives Fern regen (outside `unlimited_messaging/`)                                    |
| `examples/typescript/`            | TypeScript usage examples (tsx runner)                                                                        |
| `examples/python/`                | Python usage examples                                                                                         |
| `Makefile`                        | Local dev commands: `make generate`, `make install`                                                           |
| `.github/workflows/release.yml`   | CI: regenerates sdk/, commits, publishes to npm + PyPI directly                                               |

## API

- Site: https://unlimitedmessaging.app
- API base URL: https://api.unlimitedmessaging.app
- Auth: Bearer token (an API key from the dashboard), passed as `token`; no need to pass a base URL, it defaults to the production API

## SDK method names

Fern would name methods after the private API's operationIds (`messages.messageSend`, `accounts.accountListAccounts`). `openapi.yaml` is synced from the private repo and never edited here, so `fern/openapi-overrides.yml` (referenced from `fern/generators.yml` under `api.specs[].overrides`) sets `x-fern-sdk-group-name` and `x-fern-sdk-method-name` for every operation, or `x-fern-ignore: true` to keep one out of the SDKs. The names are short and identical in both languages (camelCase in TypeScript, snake_case in Python, derived by Fern):

| Resource | Methods |
| --- | --- |
| `messages` | `send`, `list`, `listConversations`, `get`, `getStatusHistory` |
| `accounts` | `list`, `get`, `link`, `getChallenge`, `emailAutoconfig`, `testEmail`, `connectEmail`, `reconnectEmail`, `update`, `unlink`, `listGroups`, `getGroup`, `requestHistory`, `getQrCode` (deprecated) |
| `webhooks` | `create`, `list`, `get`, `update`, `delete` |
| `apiKeys` | `create`, `list`, `revoke` |
| `media` | `upload` |

Generated type names follow the method names (`SendMessagesRequestTo`, `ListAccountsResponseItem`...).

**When the private repo adds an endpoint**, the synced `openapi.yaml` PR fails `check-overrides.yml` (and `release.yml` would too) until the new operation gets an entry in `fern/openapi-overrides.yml`. Pick a short verb consistent with the table above, add it to the package READMEs, and remove entries for operations that disappeared (the check reports those as well). The deprecated `/sim` routes are ignored (`x-fern-ignore`) and their entries can go once the spec drops them.

## SDK packages

| Language   | Package                          | Import                                                  |
| ---------- | -------------------------------- | ------------------------------------------------------- |
| TypeScript | `@unlimited-messaging/sdk` (npm) | `UnlimitedMessagingApiClient`                           |
| Python     | `unlimited-messaging` (PyPI)     | `from unlimited_messaging import UnlimitedMessagingApi` (async: `AsyncUnlimitedMessagingApi`) |

## Local development

Requires Docker (for Fern).

```bash
# 1. Regenerate SDKs from openapi.yaml
make generate
# This runs scripts/check-overrides.py, then the Fern CLI pinned in
# fern/fern.config.json: fern generate --group sdk --local --force
# Fern only deletes sdk/typescript/src/ and sdk/python/unlimited_messaging/
# package.json, README.md, pyproject.toml all survive outside those dirs

# 2. Install locally for testing examples
make install
# This runs: pip install -e ./sdk/python
# And: cd examples/typescript && npm install

# 3. Run examples
UM_API_KEY=your_api_key python3 examples/python/src/send_message.py
UM_API_KEY=your_api_key npx tsx examples/typescript/src/send-message.ts
```

## Fern generator versions

| Generator                        | Version |
| -------------------------------- | ------- |
| fernapi/fern-typescript-node-sdk | 0.51.7  |
| fernapi/fern-python-sdk          | 3.10.8  |

To upgrade: `fern generator upgrade`
To include major versions: `fern generator upgrade --include-major`

## CI workflow

`release.yml` runs on every push to `main` (and on a manual run). It releases when `openapi.yaml` changed, when a hand-written file under `sdk/` changed (outside `sdk/wordpress/`, e.g. a package README, `package.json` or `pyproject.toml`), or on a manual run. A change only to the root `README.md`, `examples/`, `CLAUDE.md` or `.github/` does not release.

When it releases:

1. `scripts/check-overrides.py` checks every operation has a short SDK name; then, if `openapi.yaml` or `fern/` changed (or manual run): `fern generate --group sdk --local --force` regenerates `sdk/typescript/src/` and `sdk/python/unlimited_messaging/`
2. `_version.sh` computes the next version, max(local manifests, published registries) with the patch bumped, and writes it into both manifests: versions are bumped automatically, never by hand
3. Publishes `@unlimited-messaging/sdk` to npm and `unlimited-messaging` to PyPI
4. Commits `sdk/` and the version with `[skip ci]`, creates the GitHub release, updates `CHANGELOG.md`

npm and PyPI only show a new description, keywords or README once a new version is published.

No Fern cloud auth needed: publishing is done directly with npm and `pypa/gh-action-pypi-publish`.

PyPI uses Trusted Publishing: the `unlimited-messaging` project on pypi.org trusts `release.yml` of this repository (OIDC, `id-token: write`), so no token is involved and every file gets a PEP 740 provenance attestation. Renaming `release.yml` breaks PyPI publishing until the trusted publisher is updated on pypi.org.

The Python package ships `unlimited_messaging/py.typed` (PEP 561). Fern does not emit it and deletes it on each generation, so `release.yml`, `_build-python.sh` and `make generate` recreate it, and `pyproject.toml` declares it as package data.

Secrets required in GitHub Settings → Secrets:

- `NPM_TOKEN`, granular access token with read+write on `@unlimited-messaging/sdk` and "bypass 2FA" enabled. **Expires periodically**, if CI publish fails with 403, regenerate it on npmjs.com → Account Settings → Access Tokens, then update the secret in GitHub Settings → Secrets.
- `PYPI_TOKEN`, no longer used by `release.yml` (PyPI Trusted Publishing); only the unused Fern `production` group in `fern/generators.yml` still names it

## Package READMEs

Each package has its own README displayed on npm and PyPI:

- `sdk/typescript/README.md` → shown on [npmjs.com/@unlimited-messaging/sdk](https://www.npmjs.com/package/@unlimited-messaging/sdk)
- `sdk/python/README.md` → shown on [pypi.org/project/unlimited-messaging](https://pypi.org/project/unlimited-messaging/)

**Always keep these files up to date** when adding new endpoints, changing method names, or updating examples. These are the public-facing docs for SDK users, the root `README.md` is for the GitHub repo only.

## SDK versioning

Both packages share one version, computed and written by `.github/workflows/_version.sh` at release time. See `.github/workflows/README.md` and `/publish`.

| Package    | File                          | Field                       |
| ---------- | ----------------------------- | --------------------------- |
| TypeScript | `sdk/typescript/package.json` | `"version"`                 |
| Python     | `sdk/python/pyproject.toml`   | `version` under `[project]` |

The n8n node lives in its own repository ([n8n-nodes-unlimited-messaging](https://github.com/UnlimitedMessaging/n8n-nodes-unlimited-messaging)) since n8n's review requires one package per repository; it is versioned and published from there.

The WordPress plugin (`sdk/wordpress`) is not part of this shared version: it has its own (`Stable tag` in its `readme.txt`), is released to wordpress.org SVN by `wordpress.yml`, and `release.yml` ignores changes under `sdk/wordpress/`. See `sdk/wordpress/README.md`.
