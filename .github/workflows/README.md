# Release workflows

## `release.yml`: TypeScript and Python SDKs

Runs on every push to `main` and on a manual run (**Actions > Release SDKs > Run workflow**). It releases when `openapi.yaml` changed, when a hand-written file under `sdk/` changed (outside `sdk/wordpress/`), or on a manual run:

```text
scripts/check-overrides.py
  -> every operation in openapi.yaml has a short SDK name in fern/openapi-overrides.yml
openapi.yaml or fern/ changed (or manual run)
  -> Fern regenerates the TypeScript and Python SDKs
_version.sh
  -> next version = max(local manifests, published registries) with the patch bumped,
     written into both manifests (one version, one tag, one GitHub release)
scripts/smoke/check-sdks.sh
  -> examples type-check against both SDKs (tsc, mypy), every method named in
     fern/openapi-overrides.yml exists, calls against a local fake API behave
_publish-typescript.sh  -> npm publish --provenance
_build-python.sh        -> python -m build (adds py.typed)
pypa/gh-action-pypi-publish -> PyPI, Trusted Publishing, provenance attestations
  -> commit the regenerated code and version, GitHub release, CHANGELOG.md
```

A hand-written `## [X.Y.Z]` entry already in `CHANGELOG.md` for the version being released is used as the GitHub release notes and left as is; otherwise the notes are generated from the spec diff and inserted.

## `check-overrides.yml`

Runs `scripts/check-overrides.py` on pull requests touching `openapi.yaml` or `fern/`, so a spec sync PR adding an endpoint without a short SDK name fails before it is merged.

## `sdk-check.yml`

Runs on pull requests that can change the TypeScript or Python SDK (`openapi.yaml`, `fern/`, `sdk/typescript`, `sdk/python`, `examples/`): regenerates both SDKs from the PR as `release.yml` would, then runs `scripts/smoke/check-sdks.sh`. A spec sync that would generate a broken SDK fails before the merge. Locally: `make check` (after `make generate`).

## `wordpress.yml`: WordPress plugin

The plugin (`sdk/wordpress`) has its own version (`Stable tag` in `readme.txt`) and its own channel (wordpress.org SVN). `release.yml` ignores `sdk/wordpress/**`. See the comments at the top of `wordpress.yml`.

## The n8n node

It lives in its own repository, [n8n-nodes-unlimited-messaging](https://github.com/UnlimitedMessaging/n8n-nodes-unlimited-messaging), which publishes it to npm. n8n's review requires one package per repository.

## Secrets

| Secret           | Used for                                                     |
| ---------------- | ------------------------------------------------------------ |
| `GEMINI_API_KEY` | Release notes from the OpenAPI diff (optional)               |
| `DISCORD_WEBHOOK`| Start / end notifications                                    |
| `WPORG_SVN_*`    | Deploy the WordPress plugin to wordpress.org                 |

npm and PyPI need no secret: `release.yml` publishes through npm and PyPI Trusted Publishing (OIDC), configured on npmjs.com and pypi.org for this repository and workflow file. The npm package requires 2FA and disallows tokens, so a token would not work anyway.

