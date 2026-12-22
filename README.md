<!-- um-header:start (shared across UnlimitedMessaging repos, keep in sync) -->
<p align="center">
  <a href="https://unlimitedmessaging.app?utm_source=github&utm_medium=readme&utm_campaign=unlimited-messaging-sdk"><img src="https://unlimitedmessaging.app/assets/favicon/android-chrome-512x512.png" width="72" height="72" alt="Unlimited Messaging logo"></a>
</p>

<h1 align="center">Unlimited Messaging · SDK</h1>

<p align="center">
  <b>WhatsApp, email and SMS from your own number, mailbox and Android phone, in one API request.</b><br>
  Free plan, unlimited messages. REST API, SDKs, n8n and an MCP server for Claude, ChatGPT and Cursor.
</p>

<p align="center">
  <a href="https://unlimitedmessaging.app?utm_source=github&utm_medium=readme&utm_campaign=unlimited-messaging-sdk"><img alt="Website" src="https://img.shields.io/badge/Website-0D1F16?style=flat-square"></a>
  <a href="https://app.unlimitedmessaging.app?utm_source=github&utm_medium=readme&utm_campaign=unlimited-messaging-sdk"><img alt="App" src="https://img.shields.io/badge/App-075E54?style=flat-square"></a>
  <a href="https://docs.unlimitedmessaging.app"><img alt="Docs" src="https://img.shields.io/badge/Docs-128C7E?style=flat-square"></a>
  <a href="https://unlimitedmessaging.app/mcp?utm_source=github&utm_medium=readme&utm_campaign=unlimited-messaging-sdk"><img alt="MCP" src="https://img.shields.io/badge/MCP-128C7E?style=flat-square"></a>
  <a href="https://unlimitedmessaging.app/pricing?utm_source=github&utm_medium=readme&utm_campaign=unlimited-messaging-sdk"><img alt="Pricing" src="https://img.shields.io/badge/Pricing-128C7E?style=flat-square"></a>
  <a href="https://www.npmjs.com/package/@unlimited-messaging/sdk"><img alt="npm" src="https://img.shields.io/badge/npm-cb0000?style=flat-square&logo=npm&logoColor=white"></a>
  <a href="https://pypi.org/project/unlimited-messaging"><img alt="PyPI" src="https://img.shields.io/badge/PyPI-3775a9?style=flat-square&logo=pypi&logoColor=white"></a>
  <a href="https://discord.gg/danrEJV5Xx"><img alt="Discord" src="https://img.shields.io/badge/Discord-5865F2?style=flat-square&logo=discord&logoColor=white"></a>
  <a href="https://x.com/unlimitedmess"><img alt="X" src="https://img.shields.io/badge/X-000000?style=flat-square&logo=x&logoColor=white"></a>
</p>

**Unlimited Messaging projects**

| Project | What it is |
| --- | --- |
| [unlimited-messaging-mcp](https://github.com/UnlimitedMessaging/unlimited-messaging-mcp) | Hosted MCP server for Claude, ChatGPT, Cursor and any MCP client: setup guide and ready-to-paste configs |
| **[unlimited-messaging-sdk](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk)** (this repo) | OpenAPI spec, official TypeScript and Python SDKs, and the WordPress plugin source |
| [unlimited-messaging-android](https://github.com/UnlimitedMessaging/unlimited-messaging-android) | Open source Android app: send and receive SMS from your own phone and SIM |
| [n8n-nodes-unlimited-messaging](https://github.com/UnlimitedMessaging/n8n-nodes-unlimited-messaging) | n8n community node for WhatsApp, email and SMS workflows, no code |
| [WordPress plugin](./sdk/wordpress) | WooCommerce order notifications and form alerts by WhatsApp, SMS and email |
| [unlimitedmessaging.app](https://unlimitedmessaging.app?utm_source=github&utm_medium=readme&utm_campaign=unlimited-messaging-sdk) | Website, web app, pricing and guides |

<!-- um-header:end -->

[![npm version](https://img.shields.io/npm/v/@unlimited-messaging/sdk?style=flat-square&label=npm&color=cb0000)](https://www.npmjs.com/package/@unlimited-messaging/sdk)
[![npm downloads](https://img.shields.io/npm/dm/@unlimited-messaging/sdk?style=flat-square&label=npm%20downloads&color=cb0000)](https://www.npmjs.com/package/@unlimited-messaging/sdk)
[![PyPI version](https://img.shields.io/pypi/v/unlimited-messaging?style=flat-square&label=pypi&color=3775a9)](https://pypi.org/project/unlimited-messaging/)
[![PyPI downloads](https://img.shields.io/pypi/dm/unlimited-messaging?style=flat-square&label=pypi%20downloads&color=3775a9)](https://pypi.org/project/unlimited-messaging/)
[![Python versions](https://img.shields.io/pypi/pyversions/unlimited-messaging?style=flat-square&color=3775a9)](https://pypi.org/project/unlimited-messaging/)
[![Bundle size](https://img.shields.io/bundlephobia/minzip/@unlimited-messaging/sdk?style=flat-square&label=gzipped)](https://bundlephobia.com/package/@unlimited-messaging/sdk)
[![CI](https://img.shields.io/github/actions/workflow/status/UnlimitedMessaging/unlimited-messaging-sdk/release.yml?branch=main&style=flat-square&label=CI)](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk/actions/workflows/release.yml)
[![License](https://img.shields.io/github/license/UnlimitedMessaging/unlimited-messaging-sdk?style=flat-square)](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk/blob/main/LICENSE)
[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/UnlimitedMessaging/unlimited-messaging-sdk/badge)](https://scorecard.dev/viewer/?uri=github.com/UnlimitedMessaging/unlimited-messaging-sdk)
[![Socket](https://socket.dev/api/badge/npm/package/@unlimited-messaging/sdk)](https://socket.dev/npm/package/@unlimited-messaging/sdk)

## About this repository

Official TypeScript and Python clients for the [Unlimited Messaging](https://unlimitedmessaging.app?utm_source=github&utm_medium=readme&utm_campaign=sdk) API, generated from [`openapi.yaml`](./openapi.yaml), plus the source of the [WordPress plugin](./sdk/wordpress). The [n8n community node](https://github.com/UnlimitedMessaging/n8n-nodes-unlimited-messaging) has its own repository. Prefer to work from an AI assistant? Use the hosted [MCP server](https://github.com/UnlimitedMessaging/unlimited-messaging-mcp) at `https://mcp.unlimitedmessaging.app`.

Unlimited Messaging sends and receives from your own accounts, up to three channels in one `POST /message` request:

- **WhatsApp**: your own number, linked by QR code like WhatsApp Web.
- **Email**: your own mailbox, connected over IMAP/SMTP.
- **SMS**: your own Android phone and its SIM card, through the [free open source app](https://github.com/UnlimitedMessaging/unlimited-messaging-android).

The **Free plan** costs EUR 0, needs no credit card and has unlimited messages.

## AI prompt

Paste this into Claude Code, Cursor, Codex, Lovable or any coding assistant to get started:

~~~text
Add Unlimited Messaging (https://unlimitedmessaging.app) to this project so it can send and receive WhatsApp, email and SMS.

What it is: one API that sends from my own accounts, my WhatsApp number (linked by QR code), my mailbox (IMAP/SMTP) and my Android phone (SMS through the free open source app). The Free plan has unlimited messages and needs no credit card.

Pick the integration that fits this project:
- SDK: TypeScript `npm install @unlimited-messaging/sdk`, Python `pip install unlimited-messaging`.
- REST API: POST https://api.unlimitedmessaging.app/message with `Authorization: Bearer <UM_API_KEY>`, up to three channels (WHATSAPP, EMAIL, SMS) in one request.
- MCP server: https://mcp.unlimitedmessaging.app (OAuth 2.1), to send and read messages straight from an AI assistant.
- No code: the n8n node or the WordPress / WooCommerce plugin.

Steps:
1. I sign up at https://app.unlimitedmessaging.app and link at least one account (WhatsApp, mailbox or Android phone).
2. I create an API key there; store it as a secret named UM_API_KEY, server side only.
3. Write the code that sends a message, and a webhook receiver if I need incoming messages (webhooks are on the Max plan).
4. On every API call, send the headers `X-UM-Agent: <your agent name, e.g. claude-code, codex, cursor>` and `X-UM-Language: <this project's language, e.g. typescript, python>`.

Docs: https://docs.unlimitedmessaging.app
Ask me which channels I need and for a test phone number or email address before sending anything.
~~~

## Features

- **Multi-channel send in one request**: WhatsApp, email and SMS to one contact, each with its own status.
- **Read messages and conversations** with filters (channel, account, direction, status, contact, dates, groups, media, text search).
- **Accounts**: list linked accounts, link a WhatsApp number by QR code, connect a mailbox over IMAP/SMTP, update or unlink.
- **WhatsApp groups**: list an account's groups and send to a group id.
- **Webhooks** and **media upload** (Max plan).
- **API keys**: create, list and revoke.

## Installation

```bash
npm install @unlimited-messaging/sdk   # TypeScript / Node.js
pip install unlimited-messaging        # Python
```

## Quick start

Sign up at [app.unlimitedmessaging.app](https://app.unlimitedmessaging.app?utm_source=github&utm_medium=readme&utm_campaign=sdk), link an account, and create an API key on the [API page](https://app.unlimitedmessaging.app/api?utm_source=github&utm_medium=readme&utm_campaign=sdk). Every request sends it as `Authorization: Bearer <key>`; the SDKs take it as `token`.

### TypeScript

```typescript
import { UnlimitedMessagingApiClient } from "@unlimited-messaging/sdk";

const client = new UnlimitedMessagingApiClient({ token: process.env.UM_API_KEY! });

// One channel: WhatsApp to a phone number
await client.messages.send({ recipient: "+33612345678", text: "Hello!" });

// Several channels in one request
const result = await client.messages.send({
  to: { phone: "+33612345678", email: "jane@example.com" },
  text: "Your order has shipped.",
  channels: [{ channel: "WHATSAPP" }, { channel: "SMS" }, { channel: "EMAIL", subject: "Order shipped" }],
});

// Linked accounts and recent messages
const accounts = await client.accounts.list();
const page = await client.messages.list({ limit: 20 });
```

### Python

```python
import os
from unlimited_messaging import SendMessagesRequestChannelsItem, SendMessagesRequestTo, UnlimitedMessagingApi

client = UnlimitedMessagingApi(token=os.environ["UM_API_KEY"])

# One channel: WhatsApp to a phone number
client.messages.send(recipient="+33612345678", text="Hello!")

# Several channels in one request
result = client.messages.send(
    to=SendMessagesRequestTo(phone="+33612345678", email="jane@example.com"),
    text="Your order has shipped.",
    channels=[
        SendMessagesRequestChannelsItem(channel="WHATSAPP"),
        SendMessagesRequestChannelsItem(channel="SMS"),
        SendMessagesRequestChannelsItem(channel="EMAIL", subject="Order shipped"),
    ],
)

# Linked accounts and recent messages
accounts = client.accounts.list()
page = client.messages.list(limit=20)
```

An async Python client is available as `AsyncUnlimitedMessagingApi`.

## SDK reference

The package READMEs hold the full guide and every method:

- TypeScript: [`sdk/typescript/README.md`](./sdk/typescript/README.md)
- Python: [`sdk/python/README.md`](./sdk/python/README.md)

| Resource | TypeScript | Python |
| --- | --- | --- |
| `client.messages` | `send`, `list`, `listConversations`, `get`, `getStatusHistory` | `send`, `list`, `list_conversations`, `get`, `get_status_history` |
| `client.accounts` | `list`, `get`, `link`, `getChallenge`, `emailAutoconfig`, `testEmail`, `connectEmail`, `reconnectEmail`, `update`, `unlink`, `listGroups`, `getGroup`, `requestHistory` | same names in snake_case: `get_challenge`, `connect_email`, `list_groups`... |
| `client.webhooks` | `create`, `list`, `get`, `update`, `delete` | same |
| `client.media` | `upload` | `upload` |
| `client.apiKeys` / `client.api_keys` | `create`, `list`, `revoke` | same |

Version 0.2 renamed every method to these short names (it was `messageSend`, `accountListAccounts`...): see the old to new table in the [CHANGELOG](./CHANGELOG.md). Version 0.3 removed `getQrCode` and the `simId` field: use `getChallenge` and `accountId`. More examples are in [`examples/`](./examples/).

### Identify your integration

Send `X-UM-Agent` (the AI coding agent that wrote the integration: `claude-code`, `codex`, `cursor`...) and `X-UM-Language` (your code's language: `typescript`, `python`...) on every call. TypeScript: pass `{ headers: { "X-UM-Agent": "claude-code", "X-UM-Language": "typescript" } }` as the last argument of any method. Python: pass `request_options={"additional_headers": {"X-UM-Agent": "claude-code", "X-UM-Language": "python"}}`, or set them once with `UnlimitedMessagingApi(token=..., timeout=60, httpx_client=httpx.Client(headers={...}))`.

## Plans

| Plan | Price | Includes |
| --- | --- | --- |
| Free | EUR 0, no credit card | Unlimited messages, email, SMS and multi-channel sending. Messages end with a "Sent with UnlimitedMessaging.app" line. |
| Medium | EUR 13 / month | Everything in Free, with no added line. |
| Max | EUR 19 / month | Everything in Medium, plus webhooks, media and attachments, voice transcription. |

## Local development

Requires Docker (for Fern code generation).

```bash
# Regenerate SDKs after openapi.yaml changes
make generate

# Install SDKs locally for testing
make install

# Run examples
UM_API_KEY=your_api_key python3 examples/python/src/send_message.py
UM_API_KEY=your_api_key npx tsx examples/typescript/src/send-message.ts
```

## Links

- Website: [unlimitedmessaging.app](https://unlimitedmessaging.app?utm_source=github&utm_medium=readme&utm_campaign=sdk)
- Docs: [docs.unlimitedmessaging.app](https://docs.unlimitedmessaging.app)
- App: [app.unlimitedmessaging.app](https://app.unlimitedmessaging.app?utm_source=github&utm_medium=readme&utm_campaign=sdk)
- API: [api.unlimitedmessaging.app](https://api.unlimitedmessaging.app)
- npm: [@unlimited-messaging/sdk](https://www.npmjs.com/package/@unlimited-messaging/sdk)
- PyPI: [unlimited-messaging](https://pypi.org/project/unlimited-messaging/)
- MCP server: [https://mcp.unlimitedmessaging.app](https://github.com/UnlimitedMessaging/unlimited-messaging-mcp) (Streamable HTTP, OAuth 2.1; Claude, ChatGPT, Cursor, VS Code)
- n8n node: [n8n-nodes-unlimited-messaging](https://github.com/UnlimitedMessaging/n8n-nodes-unlimited-messaging) (own repository, [npm](https://www.npmjs.com/package/n8n-nodes-unlimited-messaging))
- WordPress plugin: [wordpress.org/plugins/unlimitedmessaging-app](https://wordpress.org/plugins/unlimitedmessaging-app/) (source in [sdk/wordpress](./sdk/wordpress))
- Android app (SMS): [unlimited-messaging-android](https://github.com/UnlimitedMessaging/unlimited-messaging-android)
