#!/usr/bin/env python3
"""Fail when an operation in openapi.yaml has no entry in fern/openapi-overrides.yml.

openapi.yaml is synced from the private API repository. Without an override,
Fern names a new endpoint after its operationId (thing.thingDoStuff) and that
name would ship in the public SDK. Each operation must either get a short name
(x-fern-sdk-group-name + x-fern-sdk-method-name) or be excluded (x-fern-ignore).
Overrides pointing at operations that no longer exist are reported too.
"""
import sys

import yaml

METHODS = {"get", "post", "put", "patch", "delete", "head", "options"}

spec = yaml.safe_load(open("openapi.yaml"))
overrides = yaml.safe_load(open("fern/openapi-overrides.yml")).get("paths", {})

errors = []
spec_ops = set()
for path, item in spec.get("paths", {}).items():
    for method, op in item.items():
        if method not in METHODS:
            continue
        spec_ops.add((path, method))
        o = (overrides.get(path) or {}).get(method)
        label = f"{method.upper()} {path} ({op.get('operationId')})"
        if not o:
            errors.append(f"missing override: {label}")
        elif o.get("x-fern-ignore"):
            continue
        elif not (o.get("x-fern-sdk-group-name") and o.get("x-fern-sdk-method-name")):
            errors.append(f"override needs x-fern-sdk-group-name and x-fern-sdk-method-name (or x-fern-ignore): {label}")

for path, item in overrides.items():
    for method in item or {}:
        if method in METHODS and (path, method) not in spec_ops:
            errors.append(f"override for an operation not in openapi.yaml: {method.upper()} {path}")

if errors:
    print("fern/openapi-overrides.yml is out of step with openapi.yaml:")
    for e in errors:
        print(f"  - {e}")
    print("Give each new operation a short SDK name in fern/openapi-overrides.yml.")
    sys.exit(1)

print(f"OK: all {len(spec_ops)} operations in openapi.yaml have an SDK name override.")
