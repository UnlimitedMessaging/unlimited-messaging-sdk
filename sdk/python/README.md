# unlimited-messaging

[![PyPI version](https://img.shields.io/pypi/v/unlimited-messaging?style=flat-square&label=pypi&color=3775a9)](https://pypi.org/project/unlimited-messaging/)
[![PyPI downloads](https://img.shields.io/pypi/dm/unlimited-messaging?style=flat-square&label=pypi%20downloads&color=3775a9)](https://pypi.org/project/unlimited-messaging/)
[![PyPI total downloads](https://img.shields.io/pepy/dt/unlimited-messaging?style=flat-square&label=pypi%20total&color=3775a9)](https://pepy.tech/project/unlimited-messaging)
[![Python versions](https://img.shields.io/pypi/pyversions/unlimited-messaging?style=flat-square&color=3775a9)](https://pypi.org/project/unlimited-messaging/)
[![npm version](https://img.shields.io/npm/v/@unlimited-messaging/sdk?style=flat-square&label=npm&color=cb0000)](https://www.npmjs.com/package/@unlimited-messaging/sdk)
[![CI](https://img.shields.io/github/actions/workflow/status/UnlimitedMessaging/unlimited-messaging-sdk/release.yml?branch=main&style=flat-square&label=CI)](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk/actions/workflows/release.yml)
[![License](https://img.shields.io/github/license/UnlimitedMessaging/unlimited-messaging-sdk?style=flat-square)](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk/blob/main/LICENSE)
[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/UnlimitedMessaging/unlimited-messaging-sdk/badge)](https://scorecard.dev/viewer/?uri=github.com/UnlimitedMessaging/unlimited-messaging-sdk)

Official Python client for the [Unlimited Messaging](https://unlimitedmessaging.app?utm_source=pypi&utm_medium=readme&utm_campaign=sdk_python) API: send and receive **WhatsApp, email and SMS** from your own accounts, in one request.

- **WhatsApp**: your own number, linked by QR code like WhatsApp Web.
- **Email**: your own mailbox, connected over IMAP/SMTP (Gmail, Outlook, iCloud, any provider).
- **SMS**: your own Android phone and its SIM card, through the [free open source app](https://github.com/UnlimitedMessaging/unlimited-messaging-android).

The **Free plan** costs EUR 0, needs no credit card and has unlimited messages.

- **Website:** [unlimitedmessaging.app](https://unlimitedmessaging.app?utm_source=pypi&utm_medium=readme&utm_campaign=sdk_python)
- **Sign up / dashboard:** [app.unlimitedmessaging.app](https://app.unlimitedmessaging.app?utm_source=pypi&utm_medium=readme&utm_campaign=sdk_python)
- **Docs:** [docs.unlimitedmessaging.app](https://docs.unlimitedmessaging.app)
- **API:** [api.unlimitedmessaging.app](https://api.unlimitedmessaging.app)
- **GitHub:** [UnlimitedMessaging/unlimited-messaging-sdk](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk)
- **TypeScript SDK:** [@unlimited-messaging/sdk on npm](https://www.npmjs.com/package/@unlimited-messaging/sdk)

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
- Sync and async clients, typed (Pydantic) responses, retries and timeouts built in.

## Installation

```bash
pip install unlimited-messaging
```

## Quick start

1. Sign up at [app.unlimitedmessaging.app](https://app.unlimitedmessaging.app?utm_source=pypi&utm_medium=readme&utm_campaign=sdk_python) and link at least one account: your WhatsApp number, your mailbox or your Android phone.
2. Create an API key on the [API page](https://app.unlimitedmessaging.app/api?utm_source=pypi&utm_medium=readme&utm_campaign=sdk_python) of the dashboard and keep it server side, e.g. in `UM_API_KEY`.

```python
import os
from unlimited_messaging import UnlimitedMessagingApi

client = UnlimitedMessagingApi(token=os.environ["UM_API_KEY"])

# WhatsApp to a phone number (E.164)
message = client.messages.send(
    recipient="+33612345678",
    text="Hello from Unlimited Messaging!",
)

print(message.id, message.channel, message.status)
```

The client targets `https://api.unlimitedmessaging.app` by default; `base_url` points it somewhere else.

## Examples

### Send on several channels at once

Set `to` and `channels`: one message is created per channel, all sharing the returned `dispatch_id`. A channel entry can override `text`, `html` and `subject`.

```python
from unlimited_messaging import SendMessagesRequestChannelsItem, SendMessagesRequestTo

result = client.messages.send(
    to=SendMessagesRequestTo(phone="+33612345678", email="jane@example.com"),
    text="Your order #1042 has shipped.",
    channels=[
        SendMessagesRequestChannelsItem(channel="WHATSAPP"),
        SendMessagesRequestChannelsItem(channel="SMS"),
        SendMessagesRequestChannelsItem(channel="EMAIL", subject="Your order has shipped"),
    ],
)

print(result.dispatch_id)
for m in result.messages:
    print(m.channel, m.status)
```

### Send an email

The channel follows from the recipient: an email address sends an email from your connected mailbox. An email needs a `subject`.

```python
client.messages.send(
    recipient="jane@example.com",
    subject="Your invoice",
    html="<p>Hello Jane, your invoice is ready.</p>",
    from_name="ACME Billing",
)
```

### Send an SMS

SMS goes out from your Android phone running the Unlimited Messaging app.

```python
client.messages.send(
    to=SendMessagesRequestTo(phone="+33612345678"),
    text="Your code is 4821",
    channels=[SendMessagesRequestChannelsItem(channel="SMS")],
)
```

### Choose the account

Without `account_id`, your only active account on that channel is used. With several, pass the one to send from (per channel too, as `SendMessagesRequestChannelsItem(account_id=...)`).

```python
client.messages.send(
    recipient="+33612345678",
    text="Sent from my second number",
    account_id="your-account-id",
)
```

### List your accounts

```python
accounts = client.accounts.list()

for account in accounts:
    print(account.id, account.channel, account.status, account.phone or account.name)
```

### Link a WhatsApp number

```python
linked = client.accounts.link()

# Poll about every second and render `data` as a QR code, to scan in
# WhatsApp > Settings > Linked devices. It rotates about every 20 seconds.
challenge = client.accounts.get_challenge(linked.account_id).challenge
if challenge is not None and challenge.kind == "qr":
    print(challenge.data)

# Once scanned, the challenge becomes None and the account is ACTIVE.
account = client.accounts.get(linked.account_id)
print(account.status)
```

### Connect a mailbox

```python
from unlimited_messaging import ConnectEmailAccountsRequestImap, ConnectEmailAccountsRequestSmtp

settings = client.accounts.email_autoconfig(email="me@example.com")

mailbox = client.accounts.connect_email(
    address="me@example.com",
    password=os.environ["MAIL_APP_PASSWORD"],  # Gmail, iCloud and Yahoo need an app password
    imap=ConnectEmailAccountsRequestImap(
        host=settings.imap.host, port=settings.imap.port, security=settings.imap.security
    ),
    smtp=ConnectEmailAccountsRequestSmtp(
        host=settings.smtp.host, port=settings.smtp.port, security=settings.smtp.security
    ),
)

print(mailbox.id, mailbox.status)  # ACTIVE right away
```

### Read messages and conversations

```python
page = client.messages.list(channel="WHATSAPP", direction="IN", limit=20)

print(f"{page.total} messages")
for msg in page.data:
    print(msg.channel, msg.interlocutor, msg.status, msg.content)

# Conversations, most recent first
conversations = client.messages.list_conversations(limit=20)
for c in conversations.data:
    print(c.conversation_id, c.contact_name or c.interlocutor, c.message_count)

# One conversation, in order
thread = client.messages.list(
    conversation_id=conversations.data[0].conversation_id,
    sort="asc",
)

# One message and its status history
one = client.messages.get("message-id")
history = client.messages.get_status_history("message-id")
```

### WhatsApp groups

```python
groups = client.accounts.list_groups("your-account-id")

client.messages.send(recipient=groups.data[0].id, text="Hello group!")
```

### Webhooks (Max plan)

```python
endpoint = client.webhooks.create(
    url="https://example.com/webhooks/unlimited-messaging",
    event_types=["message.received", "message.status"],
)

print(endpoint.secret)  # shown once, store it
```

### Upload media and send it (Max plan)

```python
from unlimited_messaging import SendMessagesRequestAttachmentsItem

with open("invoice.pdf", "rb") as f:
    media = client.media.upload(file=("invoice.pdf", f, "application/pdf"))

client.messages.send(
    recipient="+33612345678",
    text="Here is your invoice",
    attachments=[SendMessagesRequestAttachmentsItem(url=media.url, filename="invoice.pdf")],
)
```

### API keys

```python
key = client.api_keys.create(name="production server")
print(key.key)  # shown once, store it

keys = client.api_keys.list()
client.api_keys.revoke(key.id)
```

### Identify your integration

Send `X-UM-Agent` (the AI coding agent that wrote the integration: `claude-code`, `codex`, `cursor`...) and `X-UM-Language` (your code's language: `python`) on every call. Every method takes `request_options`:

```python
UM_HEADERS = {"X-UM-Agent": "claude-code", "X-UM-Language": "python"}

client.messages.send(
    recipient="+33612345678",
    text="Hello",
    request_options={"additional_headers": UM_HEADERS},
)
```

To set them once for every call, give the client your own `httpx` client carrying them:

```python
import httpx

client = UnlimitedMessagingApi(
    token=os.environ["UM_API_KEY"],
    timeout=60,
    httpx_client=httpx.Client(headers=UM_HEADERS),
)
```

### Errors, timeouts and retries

```python
from unlimited_messaging.core.api_error import ApiError

try:
    client.messages.send(
        recipient="+33612345678",
        text="Hello",
        request_options={"timeout_in_seconds": 30, "max_retries": 2},
    )
except ApiError as err:
    print(err.status_code, err.body)
```

### Async

```python
import asyncio
import os
from unlimited_messaging import AsyncUnlimitedMessagingApi

client = AsyncUnlimitedMessagingApi(token=os.environ["UM_API_KEY"])

async def main():
    message = await client.messages.send(
        recipient="+33612345678",
        text="Hello async!",
    )
    print(message.id, message.status)

asyncio.run(main())
```

## API reference

| Resource | Methods |
| --- | --- |
| `client.messages` | `send`, `list`, `list_conversations`, `get`, `get_status_history` |
| `client.accounts` | `list`, `get`, `link`, `get_challenge`, `email_autoconfig`, `test_email`, `connect_email`, `reconnect_email`, `update`, `unlink`, `list_groups`, `get_group`, `request_history` |
| `client.webhooks` | `create`, `list`, `get`, `update`, `delete` |
| `client.media` | `upload` |
| `client.api_keys` | `create`, `list`, `revoke` |

Upgrading from 0.1.x: version 0.2 renamed every method to the short names above (`message_send` is now `send`, `account_list_accounts` is now `list`...) and removed the deprecated `client.si_ms_deprecated`. The [CHANGELOG](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk/blob/main/CHANGELOG.md) has the full old to new table.

Upgrading from 0.2.x: version 0.3 removed `get_qr_code` (use `get_challenge`) and the `sim_id` argument (use `account_id`, or `messaging_account_id` when listing messages), which the API no longer supports.

Every parameter and response field is typed and documented in the package. Full spec: [openapi.yaml](https://github.com/UnlimitedMessaging/unlimited-messaging-sdk/blob/main/openapi.yaml).

## Plans

| Plan | Price | Includes |
| --- | --- | --- |
| Free | EUR 0, no credit card | Unlimited messages, email, SMS and multi-channel sending. Messages end with a "Sent with UnlimitedMessaging.app" line. |
| Medium | EUR 13 / month | Everything in Free, with no added line. |
| Max | EUR 19 / month | Everything in Medium, plus webhooks, media and attachments, voice transcription. |

See [pricing](https://unlimitedmessaging.app/pricing?utm_source=pypi&utm_medium=readme&utm_campaign=sdk_python).

## Other ways to use Unlimited Messaging

- [MCP server](https://mcp.unlimitedmessaging.app) (Streamable HTTP, OAuth 2.1): send and read messages from Claude, ChatGPT, Cursor or VS Code.
- [n8n node](https://github.com/UnlimitedMessaging/n8n-nodes-unlimited-messaging): WhatsApp, email and SMS in n8n workflows, no code.
- [WordPress / WooCommerce plugin](https://wordpress.org/plugins/unlimitedmessaging-app/): order notifications and form alerts.
- [Android app](https://github.com/UnlimitedMessaging/unlimited-messaging-android): send and receive SMS from your own phone.
