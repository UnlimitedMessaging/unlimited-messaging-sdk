#!/bin/bash
set -euo pipefail

# Checks the generated TypeScript and Python SDKs before they are published
# (release.yml) and on every pull request that can change them (sdk-check.yml):
#
# TypeScript
#   - examples/typescript type-checks against the SDK, its .d.ts files included
#     (tsc --noEmit, no skipLibCheck): a renamed method or field fails here;
#   - smoke-typescript.cjs: every method named in fern/openapi-overrides.yml
#     exists, and a few calls against a local fake API behave.
# Python
#   - the wheel builds, and is installed in a clean virtualenv;
#   - every module of the installed package compiles;
#   - examples/python type-checks against it (mypy);
#   - smoke-python.py: same checks as the TypeScript smoke test, sync and async.
#
# Run from the repository root:  bash scripts/smoke/check-sdks.sh

ROOT=$(pwd)
WORK=$(mktemp -d "${RUNNER_TEMP:-/tmp}/sdk-check.XXXXXX")
trap 'rm -rf "$WORK"' EXIT

python3 -c "import yaml" 2>/dev/null || pip install --quiet pyyaml==6.0.4
python3 scripts/smoke/operations.py > "$WORK/operations.json"

echo "::group::TypeScript SDK"
(cd sdk/typescript && npm install --no-audit --no-fund --silent)
(cd examples/typescript && npm install --no-audit --no-fund --silent)
npx --yes -p typescript@5.9.3 tsc -p examples/typescript --noEmit
echo "examples/typescript type-checks against the SDK."
node scripts/smoke/smoke-typescript.cjs "$WORK/operations.json"
echo "::endgroup::"

echo "::group::Python SDK"
touch sdk/python/unlimited_messaging/py.typed
python3 -m venv "$WORK/venv"
PY="$WORK/venv/bin/python"
"$PY" -m pip install --quiet --upgrade pip
"$PY" -m pip install --quiet build==1.6.1 mypy==1.19.1
"$PY" -m build --outdir "$WORK/dist" sdk/python
"$PY" -m pip install --quiet "$WORK"/dist/*.whl
# From outside the repository, so the installed wheel is tested, not sdk/python.
cd "$WORK"
SITE=$("$PY" -c "import unlimited_messaging, os; print(os.path.dirname(unlimited_messaging.__file__))")
"$PY" -m compileall -q "$SITE"
"$PY" -m mypy "$ROOT/examples/python/src"
"$PY" -I "$ROOT/scripts/smoke/smoke-python.py" "$WORK/operations.json"
cd "$ROOT"
echo "::endgroup::"

echo "Generated SDKs OK."
