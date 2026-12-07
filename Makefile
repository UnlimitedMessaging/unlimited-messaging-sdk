.PHONY: generate install install-py install-ts

# Regenerate SDKs from openapi.yaml (requires Docker)
generate:
	echo "Yes" | fern generate --group sdk --local

# Install all SDKs locally for testing
install: install-py install-ts

install-py:
	pip install -e ./sdk/python

install-ts:
	cd examples/typescript && npm install
