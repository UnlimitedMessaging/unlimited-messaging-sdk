# @unlimited-messaging/sdk

[![npm version](https://img.shields.io/npm/v/@unlimited-messaging/sdk?style=flat-square&label=npm&color=cb0000)](https://www.npmjs.com/package/@unlimited-messaging/sdk)
[![npm downloads](https://img.shields.io/npm/dm/@unlimited-messaging/sdk?style=flat-square&label=npm%20downloads&color=cb0000)](https://www.npmjs.com/package/@unlimited-messaging/sdk)
[![npm total downloads](https://img.shields.io/npm/dt/@unlimited-messaging/sdk?style=flat-square&label=npm%20total&color=cb0000)](https://www.npmjs.com/package/@unlimited-messaging/sdk)
[![PyPI version](https://img.shields.io/pypi/v/unlimited-messaging?style=flat-square&label=pypi&color=3775a9)](https://pypi.org/project/unlimited-messaging/)
[![Python versions](https://img.shields.io/pypi/pyversions/unlimited-messaging?style=flat-square&color=3775a9)](https://pypi.org/project/unlimited-messaging/)
[![Bundle size](https://img.shields.io/bundlephobia/minzip/@unlimited-messaging/sdk?style=flat-square&label=gzipped)](https://bundlephobia.com/package/@unlimited-messaging/sdk)
[![CI](https://img.shields.io/github/actions/workflow/status/UnlimitedMessaging/unlimited-messaging-sdk/release.yml?branch=main&style=flat-square&label=CI)](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk/actions/workflows/release.yml)
[![License](https://img.shields.io/github/license/UnlimitedMessaging/unlimited-messaging-sdk?style=flat-square)](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk/blob/main/LICENSE)
[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/UnlimitedMessaging/unlimited-messaging-sdk/badge)](https://scorecard.dev/viewer/?uri=github.com/UnlimitedMessaging/unlimited-messaging-sdk)
[![Socket](https://socket.dev/api/badge/npm/package/@unlimited-messaging/sdk)](https://socket.dev/npm/package/@unlimited-messaging/sdk)

Official TypeScript / Node.js client for the [Unlimited Messaging](https://unlimitedmessaging.app?utm_source=npm&utm_medium=readme&utm_campaign=sdk_typescript) API: send and receive **WhatsApp, email and SMS** from your own accounts, in one request.

- **WhatsApp**: your own number, linked by QR code like WhatsApp Web.
- **Email**: your own mailbox, connected over IMAP/SMTP (Gmail, Outlook, iCloud, any provider).
- **SMS**: your own Android phone and its SIM card, through the [free open source app](https://github.com/UnlimitedMessaging/unlimited-messaging-android).

The **Free plan** costs EUR 0, needs no credit card and has unlimited messages.

- **Website:** [unlimitedmessaging.app](https://unlimitedmessaging.app?utm_source=npm&utm_medium=readme&utm_campaign=sdk_typescript)
- **Sign up / dashboard:** [app.unlimitedmessaging.app](https://app.unlimitedmessaging.app?utm_source=npm&utm_medium=readme&utm_campaign=sdk_typescript)
- **Docs:** [docs.unlimitedmessaging.app](https://docs.unlimitedmessaging.app)
- **API:** [api.unlimitedmessaging.app](https://api.unlimitedmessaging.app)
- **GitHub:** [UnlimitedMessaging/unlimited-messaging-sdk](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk)
- **Python SDK:** [unlimited-messaging on PyPI](https://pypi.org/project/unlimited-messaging/)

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

- **Multi-channel send in one request**: WhatsApp, email and SMS (up to three channels) to one contact, each with its own status.
- **Read messages and conversations**: sent and received messages with filters (channel, account, direction, status, contact, dates, groups, media, text search), and conversation threads.
- **Accounts**: list your linked accounts, link a WhatsApp number by QR code, connect a mailbox over IMAP/SMTP, update or unlink an account.
- **WhatsApp groups**: list the groups an account belongs to and send to a group id.
- **Webhooks** (Max plan): receive incoming messages, status updates, reactions and account events on your own URL.
- **Media upload** (Max plan): upload a file and send it as an attachment.
- **API keys**: create, list and revoke keys from code.
- Full TypeScript types for every request and response, retries and timeouts built in.

## Installation

```bash
npm install @unlimited-messaging/sdk
```

## Quick start

1. Sign up at [app.unlimitedmessaging.app](https://app.unlimitedmessaging.app?utm_source=npm&utm_medium=readme&utm_campaign=sdk_typescript) and link at least one account: your WhatsApp number, your mailbox or your Android phone.
2. Create an API key on the [API page](https://app.unlimitedmessaging.app/api?utm_source=npm&utm_medium=readme&utm_campaign=sdk_typescript) of the dashboard and keep it server side, e.g. in `UM_API_KEY`.

```typescript
import { UnlimitedMessagingApiClient } from "@unlimited-messaging/sdk";

const client = new UnlimitedMessagingApiClient({
  token: process.env.UM_API_KEY!,
});

// WhatsApp to a phone number (E.164)
const message = await client.messages.send({
  recipient: "+33612345678",
  text: "Hello from Unlimited Messaging!",
});

console.log(message.id, message.channel, message.status);
```

The client targets `https://api.unlimitedmessaging.app` by default; `baseUrl` points it somewhere else.

## Examples

### Send on several channels at once

Set `to` and `channels`: one message is created per channel, all sharing the returned `dispatchId`. A channel entry can override `text`, `html` and `subject`.

```typescript
const result = await client.messages.send({
  to: { phone: "+33612345678", email: "jane@example.com" },
  text: "Your order #1042 has shipped.",
  channels: [
    { channel: "WHATSAPP" },
    { channel: "SMS" },
    { channel: "EMAIL", subject: "Your order has shipped" },
  ],
});

console.log(result.dispatchId);
for (const m of result.messages) {
  console.log(m.channel, m.status);
}
```

### Send an email

The channel follows from the recipient: an email address sends an email from your connected mailbox. An email needs a `subject`.

```typescript
await client.messages.send({
  recipient: "jane@example.com",
  subject: "Your invoice",
  html: "<p>Hello Jane, your invoice is ready.</p>",
  fromName: "ACME Billing",
});
```

### Send an SMS

SMS goes out from your Android phone running the Unlimited Messaging app.

```typescript
await client.messages.send({
  to: { phone: "+33612345678" },
  text: "Your code is 4821",
  channels: [{ channel: "SMS" }],
});
```

### Choose the account

Without `accountId`, your only active account on that channel is used. With several, pass the one to send from (per channel too, as `channels[].accountId`).

```typescript
await client.messages.send({
  recipient: "+33612345678",
  text: "Sent from my second number",
  accountId: "your-account-id",
});
```

### List your accounts

```typescript
const accounts = await client.accounts.list();

for (const account of accounts) {
  console.log(account.id, account.channel, account.status, account.phone ?? account.name);
}
```

### Link a WhatsApp number

```typescript
const { accountId } = await client.accounts.link();

// Poll about every second and render `data` as a QR code, to scan in
// WhatsApp > Settings > Linked devices. It rotates about every 20 seconds.
const { challenge } = await client.accounts.getChallenge(accountId);
if (challenge?.kind === "qr") {
  console.log(challenge.data);
}

// Once scanned, the challenge becomes null and the account is ACTIVE.
const account = await client.accounts.get(accountId);
console.log(account.status);
```

### Connect a mailbox

```typescript
const settings = await client.accounts.emailAutoconfig({ email: "me@example.com" });

const mailbox = await client.accounts.connectEmail({
  address: "me@example.com",
  password: process.env.MAIL_APP_PASSWORD!, // Gmail, iCloud and Yahoo need an app password
  imap: settings.imap,
  smtp: settings.smtp,
});

console.log(mailbox.id, mailbox.status); // ACTIVE right away
```

### Read messages and conversations

```typescript
const page = await client.messages.list({
  channel: "WHATSAPP",
  direction: "IN",
  limit: 20,
});

console.log(`${page.total} messages`);
for (const msg of page.data) {
  console.log(msg.channel, msg.interlocutor, msg.status, msg.content);
}

// Conversations, most recent first
const conversations = await client.messages.listConversations({ limit: 20 });
for (const c of conversations.data) {
  console.log(c.conversationId, c.contactName ?? c.interlocutor, c.messageCount);
}

// One conversation, in order
const thread = await client.messages.list({
  conversationId: conversations.data[0].conversationId,
  sort: "asc",
});

// One message and its status history
const one = await client.messages.get("message-id");
const history = await client.messages.getStatusHistory("message-id");
```

### WhatsApp groups

```typescript
const groups = await client.accounts.listGroups("your-account-id");

await client.messages.send({
  recipient: groups.data[0].id,
  text: "Hello group!",
});
```

### Webhooks (Max plan)

```typescript
const endpoint = await client.webhooks.create({
  url: "https://example.com/webhooks/unlimited-messaging",
  eventTypes: ["message.received", "message.status"],
});

console.log(endpoint.secret); // shown once, store it
```

### Upload media and send it (Max plan)

```typescript
import fs from "node:fs";

const media = await client.media.upload(fs.createReadStream("invoice.pdf"));

await client.messages.send({
  recipient: "+33612345678",
  text: "Here is your invoice",
  attachments: [{ url: media.url, filename: "invoice.pdf" }],
});
```

### API keys

```typescript
const key = await client.apiKeys.create({ name: "production server" });
console.log(key.key); // shown once, store it

const keys = await client.apiKeys.list();
await client.apiKeys.revoke(key.id);
```

### Identify your integration

Send `X-UM-Agent` (the AI coding agent that wrote the integration: `claude-code`, `codex`, `cursor`...) and `X-UM-Language` (your code's language: `typescript`, `javascript`...) on every call. Every method takes a per-request `headers` option:

```typescript
const umHeaders = { headers: { "X-UM-Agent": "claude-code", "X-UM-Language": "typescript" } };

await client.messages.send({ recipient: "+33612345678", text: "Hello" }, umHeaders);
const accounts = await client.accounts.list(umHeaders);
```

### Errors, timeouts and retries

```typescript
import { UnlimitedMessagingApiError } from "@unlimited-messaging/sdk";

try {
  await client.messages.send(
    { recipient: "+33612345678", text: "Hello" },
    { timeoutInSeconds: 30, maxRetries: 2 },
  );
} catch (err) {
  if (err instanceof UnlimitedMessagingApiError) {
    console.error(err.statusCode, err.body);
  }
}
```

## API reference

| Resource | Methods |
| --- | --- |
| `client.messages` | `send`, `list`, `listConversations`, `get`, `getStatusHistory` |
| `client.accounts` | `list`, `get`, `link`, `getChallenge`, `emailAutoconfig`, `testEmail`, `connectEmail`, `reconnectEmail`, `update`, `unlink`, `listGroups`, `getGroup`, `requestHistory` |
| `client.webhooks` | `create`, `list`, `get`, `update`, `delete` |
| `client.media` | `upload` |
| `client.apiKeys` | `create`, `list`, `revoke` |

Upgrading from 0.1.x: version 0.2 renamed every method to the short names above (`messageSend` is now `send`, `accountListAccounts` is now `list`...) and removed the deprecated `client.siMsDeprecated`. The [CHANGELOG](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk/blob/main/CHANGELOG.md) has the full old to new table.

Upgrading from 0.2.x: version 0.3 removed `getQrCode` (use `getChallenge`) and the `simId` field (use `accountId`, or `messagingAccountId` when listing messages), which the API no longer supports.

Every parameter and response field is typed and documented in the package. Full spec: [openapi.yaml](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk/blob/main/openapi.yaml).

## Plans

| Plan | Price | Includes |
| --- | --- | --- |
| Free | EUR 0, no credit card | Unlimited messages, email, SMS and multi-channel sending. Messages end with a "Sent with UnlimitedMessaging.app" line. |
| Medium | EUR 13 / month | Everything in Free, with no added line. |
| Max | EUR 19 / month | Everything in Medium, plus webhooks, media and attachments, voice transcription. |

See [pricing](https://unlimitedmessaging.app/pricing?utm_source=npm&utm_medium=readme&utm_campaign=sdk_typescript).

## Other ways to use Unlimited Messaging

- [MCP server](https://mcp.unlimitedmessaging.app) (Streamable HTTP, OAuth 2.1): send and read messages from Claude, ChatGPT, Cursor or VS Code.
- [n8n node](https://github.com/UnlimitedMessaging/n8n-nodes-unlimited-messaging): WhatsApp, email and SMS in n8n workflows, no code.
- [WordPress / WooCommerce plugin](https://wordpress.org/plugins/unlimitedmessaging-app/): order notifications and form alerts.
- [Android app](https://github.com/UnlimitedMessaging/unlimited-messaging-android): send and receive SMS from your own phone.
