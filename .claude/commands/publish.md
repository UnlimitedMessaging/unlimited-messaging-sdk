# Publish a new SDK version

Both packages (`@unlimited-messaging/sdk` on npm, `unlimited-messaging` on PyPI) share **one version** and are released together by `.github/workflows/release.yml` on push to `main`.

## What triggers a release

- `openapi.yaml` changed (Fern regenerates the SDKs first)
- a hand-written file under `sdk/` changed, outside `sdk/wordpress/` (package READMEs, `package.json`, `pyproject.toml`)
- a manual run (**Actions > Release SDKs > Run workflow**)

A change only to the root `README.md`, `examples/`, `CLAUDE.md` or `.github/` does not release. The WordPress plugin has its own release (`wordpress.yml`), and the n8n node is released from its own repository, n8n-nodes-unlimited-messaging.

## How the version is chosen

`_version.sh` takes the highest of the local manifests and the published registries, bumps the patch, and writes it into both manifests (`sdk/typescript/package.json`, `sdk/python/pyproject.toml`). Never bump the patch by hand.

For a minor or major release, set the new base in both manifests (e.g. `0.2.0`): the release then publishes `0.2.1`, since the patch is always bumped on top of the highest version.

npm and PyPI only show a new description, keywords or README once a new version is published.

## Checking current versions

```bash
npm view @unlimited-messaging/sdk version
pip index versions unlimited-messaging 2>/dev/null | head -1
```
