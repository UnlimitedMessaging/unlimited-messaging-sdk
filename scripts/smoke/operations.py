#!/usr/bin/env python3
"""Prints, as JSON, every SDK method the generated clients must expose.

Read from fern/openapi-overrides.yml, the file that names each operation
(group + method), so a new endpoint is checked by the smoke tests as soon as
it gets its short name. Operations marked x-fern-ignore are left out.

    python3 scripts/smoke/operations.py > operations.json
"""
import json
import re
from pathlib import Path

import yaml

ROOT = Path(__file__).resolve().parents[2]
overrides = yaml.safe_load((ROOT / "fern" / "openapi-overrides.yml").read_text(encoding="utf-8"))


def snake(name: str) -> str:
    return re.sub(r"(?<!^)(?=[A-Z])", "_", name).lower()


operations = []
for path, item in (overrides.get("paths") or {}).items():
    for http_method, o in (item or {}).items():
        if not o or o.get("x-fern-ignore"):
            continue
        group, method = o["x-fern-sdk-group-name"], o["x-fern-sdk-method-name"]
        operations.append(
            {
                "http": f"{http_method.upper()} {path}",
                "group": group,
                "method": method,
                "pythonGroup": snake(group),
                "pythonMethod": snake(method),
            }
        )
print(json.dumps(operations, indent=2))
