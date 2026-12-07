#!/bin/bash
set -euo pipefail

# Build the Python SDK at whatever version _version.sh already wrote into
# pyproject.toml. Version selection lives there, once, for all packages.
#
# The upload itself is the next step of release.yml, pypa/gh-action-pypi-publish
# with PyPI Trusted Publishing: no token, and the files get provenance
# attestations. There is no "already published, skip" guard: _version.sh always
# yields a version strictly above every registry, so a collision cannot happen.

cd sdk/python

# PEP 561 marker: the package ships inline type hints. Fern deletes and
# recreates unlimited_messaging/ on every generation without it, so it is
# created here, right before the build, whatever the generation did.
touch unlimited_messaging/py.typed

VERSION=$(python3 -c "import re; print(re.search(r'version = \"(.+?)\"', open('pyproject.toml').read()).group(1))")

pip install --quiet build==1.6.1

echo "Building unlimited-messaging@$VERSION..."
# Stale artifacts from an earlier version would otherwise be uploaded too.
rm -rf dist
python -m build

# Fail here rather than publish a wheel without the marker.
python3 - <<'PY'
import glob, sys, zipfile
wheel = glob.glob("dist/*.whl")[0]
if "unlimited_messaging/py.typed" not in zipfile.ZipFile(wheel).namelist():
    sys.exit(f"{wheel} does not contain unlimited_messaging/py.typed")
print(f"{wheel} contains unlimited_messaging/py.typed")
PY

echo "version=$VERSION" >> "$GITHUB_OUTPUT"
