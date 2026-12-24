.PHONY: generate build-py check install install-py install-ts

# Regenerate SDKs from openapi.yaml (requires Docker), with the Fern CLI
# version pinned in fern/fern.config.json, as CI does
generate:
	python3 scripts/check-overrides.py
	npx -y fern-api@$$(jq -r '.version' fern/fern.config.json) generate --group sdk --local --force
	# Fern recreates unlimited_messaging/ without the PEP 561 marker
	touch sdk/python/unlimited_messaging/py.typed

# Build the Python wheel and sdist into sdk/python/dist (as release.yml does)
build-py:
	touch sdk/python/unlimited_messaging/py.typed
	cd sdk/python && rm -rf dist && python3 -m build

# Type-check and smoke-test the generated SDKs (as release.yml does before publishing)
check:
	bash scripts/smoke/check-sdks.sh

# Install all SDKs locally for testing
install: install-py install-ts

install-py:
	pip install -e ./sdk/python

install-ts:
	cd examples/typescript && npm install
