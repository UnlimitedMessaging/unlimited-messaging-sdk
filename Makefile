.PHONY: generate install install-py install-ts

# Regenerate SDKs from openapi.yaml (requires Docker), with the Fern CLI
# version pinned in fern/fern.config.json, as CI does
generate:
	python3 scripts/check-overrides.py
	npx -y fern-api@$$(jq -r '.version' fern/fern.config.json) generate --group sdk --local --force

# Install all SDKs locally for testing
install: install-py install-ts

install-py:
	pip install -e ./sdk/python

install-ts:
	cd examples/typescript && npm install
