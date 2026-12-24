#!/usr/bin/env python3
"""Smoke test of the generated Python SDK, run before it is published.

Run it with the built wheel installed (not the source tree), so it tests what
PyPI would get:

- the package imports and the sync and async clients can be built;
- every operation named in fern/openapi-overrides.yml is a method of both
  clients (operations.json, from scripts/smoke/operations.py);
- a few calls against a local fake API send the right method, path, token and
  body, parse the response, and turn an API error into an exception.

    python scripts/smoke/smoke-python.py operations.json
"""
import json
import sys
import threading
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from urllib.parse import parse_qs, urlparse

import unlimited_messaging
from unlimited_messaging import AsyncUnlimitedMessagingApi, UnlimitedMessagingApi
from unlimited_messaging.core.api_error import ApiError

operations = json.load(open(sys.argv[1], encoding="utf-8"))
requests = []


class FakeApi(BaseHTTPRequestHandler):
    def log_message(self, *args):
        pass

    def _reply(self, status, payload):
        data = json.dumps(payload).encode()
        self.send_response(status)
        self.send_header("Content-Type", "application/json")
        self.send_header("Content-Length", str(len(data)))
        self.end_headers()
        self.wfile.write(data)

    def _handle(self):
        length = int(self.headers.get("Content-Length") or 0)
        body = self.rfile.read(length).decode() if length else ""
        requests.append({"method": self.command, "url": self.path, "headers": dict(self.headers), "body": body})
        url = urlparse(self.path)
        if self.command == "GET" and url.path == "/account":
            return self._reply(200, [])
        if self.command == "GET" and url.path == "/message":
            return self._reply(200, {"data": [], "total": 0, "page": 2, "limit": 5, "totalPages": 0})
        if self.command == "POST" and url.path == "/message":
            return self._reply(422, {"statusCode": 422, "message": "smoke test"})
        self._reply(404, {"statusCode": 404, "message": "not in the smoke test"})

    do_GET = do_POST = do_PUT = do_PATCH = do_DELETE = _handle


server = ThreadingHTTPServer(("127.0.0.1", 0), FakeApi)
threading.Thread(target=server.serve_forever, daemon=True).start()
base_url = f"http://127.0.0.1:{server.server_address[1]}"

try:
    print(f"unlimited_messaging from {unlimited_messaging.__file__}")
    client = UnlimitedMessagingApi(token="smoke-token", base_url=base_url)
    async_client = AsyncUnlimitedMessagingApi(token="smoke-token", base_url=base_url)

    missing = []
    for op in operations:
        for name, c in (("sync", client), ("async", async_client)):
            group = getattr(c, op["pythonGroup"], None)
            if not callable(getattr(group, op["pythonMethod"], None)):
                missing.append(f"{op['http']} -> {name} client.{op['pythonGroup']}.{op['pythonMethod']}")
    assert not missing, "methods missing from the Python SDK:\n" + "\n".join(missing)

    assert client.accounts.list() == []
    r = requests[-1]
    assert (r["method"], r["url"]) == ("GET", "/account"), r
    assert r["headers"].get("Authorization") == "Bearer smoke-token", r["headers"]

    page = client.messages.list(page=2, limit=5, channel="EMAIL")
    assert page.total_pages == 0, page
    qs = parse_qs(urlparse(requests[-1]["url"]).query)
    assert qs.get("page") == ["2"] and qs.get("limit") == ["5"] and qs.get("channel") == ["EMAIL"], qs

    try:
        client.messages.send(recipient="+33612345678", text="smoke")
        raise AssertionError("an API error must raise")
    except ApiError as err:
        assert err.status_code == 422, err
    r = requests[-1]
    assert (r["method"], r["url"]) == ("POST", "/message"), r
    assert json.loads(r["body"]) == {"recipient": "+33612345678", "text": "smoke"}, r["body"]

    print(f"Python SDK smoke test OK: {len(operations)} methods present on both clients, calls behave.")
finally:
    server.shutdown()
