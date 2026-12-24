/**
 * Smoke test of the generated TypeScript SDK (sdk/typescript), run before it
 * is published:
 *
 * - the package loads and the client can be built;
 * - every operation named in fern/openapi-overrides.yml is a method of the
 *   client (operations.json, from scripts/smoke/operations.py);
 * - a few calls against a local fake API send the right method, path, token
 *   and body, parse the response, and turn an API error into an error.
 *
 *     node scripts/smoke/smoke-typescript.cjs operations.json
 */
'use strict';

const assert = require('node:assert/strict');
const http = require('node:http');
const path = require('node:path');
const fs = require('node:fs');

const sdk = require(path.resolve(__dirname, '../../sdk/typescript'));
const operations = JSON.parse(fs.readFileSync(process.argv[2], 'utf8'));

async function main() {
  assert.equal(typeof sdk.UnlimitedMessagingApiClient, 'function', 'UnlimitedMessagingApiClient is exported');

  const requests = [];
  const server = http.createServer((req, res) => {
    let body = '';
    req.on('data', (c) => (body += c));
    req.on('end', () => {
      requests.push({ method: req.method, url: req.url, headers: req.headers, body });
      const reply = (status, json) => {
        res.writeHead(status, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify(json));
      };
      if (req.method === 'GET' && req.url === '/account') return reply(200, []);
      if (req.method === 'GET' && req.url.startsWith('/message?')) {
        return reply(200, { data: [], total: 0, page: 2, limit: 5, totalPages: 0 });
      }
      if (req.method === 'POST' && req.url === '/message') {
        return reply(422, { statusCode: 422, message: 'smoke test' });
      }
      reply(404, { statusCode: 404, message: 'not in the smoke test' });
    });
  });
  await new Promise((resolve) => server.listen(0, '127.0.0.1', resolve));
  const baseUrl = `http://127.0.0.1:${server.address().port}`;

  try {
    const client = new sdk.UnlimitedMessagingApiClient({ token: 'smoke-token', baseUrl });

    const missing = operations
      .filter((op) => typeof client[op.group]?.[op.method] !== 'function')
      .map((op) => `${op.http} -> client.${op.group}.${op.method}`);
    assert.deepEqual(missing, [], `methods missing from the TypeScript SDK:\n${missing.join('\n')}`);

    const accounts = await client.accounts.list();
    assert.deepEqual(accounts, []);
    let r = requests.at(-1);
    assert.equal(r.method, 'GET');
    assert.equal(r.url, '/account');
    assert.equal(r.headers.authorization, 'Bearer smoke-token');

    const page = await client.messages.list({ page: 2, limit: 5, channel: 'EMAIL' });
    assert.equal(page.totalPages, 0);
    r = requests.at(-1);
    const qs = new URL(r.url, baseUrl).searchParams;
    assert.equal(qs.get('page'), '2');
    assert.equal(qs.get('limit'), '5');
    assert.equal(qs.get('channel'), 'EMAIL');

    await assert.rejects(
      client.messages.send({ recipient: '+33612345678', text: 'smoke' }),
      (err) => err.statusCode === 422,
      'an API error becomes an error with its status code',
    );
    r = requests.at(-1);
    assert.equal(r.method, 'POST');
    assert.equal(r.url, '/message');
    assert.deepEqual(JSON.parse(r.body), { recipient: '+33612345678', text: 'smoke' });

    console.log(`TypeScript SDK smoke test OK: ${operations.length} methods present, calls behave.`);
  } finally {
    server.close();
  }
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
