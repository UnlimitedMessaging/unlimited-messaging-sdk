# Changelog

All notable changes to this project will be documented in this file.

## [0.3.4] - 2026-12-26

**The value that names a linked WhatsApp account is now `WHATSAPP_LINKED`.** It is what `channel` holds on an account, and `accountChannel` (`account_channel` in Python) on a message or a conversation. `EMAIL` and `SMS` do not change, and neither does the `WHATSAPP` you pass to `messages.send`.

* API keys created from 2026-12-28 read `WHATSAPP_LINKED`.
* API keys created before that date keep reading the former value, so code already running does not change. No end date is set.
* If your code compares this field, treat any value that starts with `WHATSAPP` as a WhatsApp account: it works with every key.
* The types of this version only list `WHATSAPP_LINKED`: a TypeScript or mypy comparison with a former value is now reported as an error.

## [0.3.3] - 2026-12-24

Nothing to change in your code. No method, parameter or field was removed or renamed.

* Webhooks: an API key limited to some permissions can only subscribe an endpoint to what it may read. It needs `MESSAGES:READ` for the `message.*` events and `ACCOUNTS:READ` for the others.
* Webhooks: an account holds 20 endpoints at most. `webhooks.create` now raises `ConflictError` on a `409` instead of the generic API error.
* API keys: a key that expires only creates keys that expire with it at the latest.

## [0.3.2] - 2026-12-23

* Clearer description of the connection method parameter when linking a WhatsApp account. Nothing to change in your code.

## [0.3.1] - 2026-12-22

**Breaking: the deprecated SIM names are gone.** They were announced for removal on 2026-12-16 and the API no longer supports them, in any SDK version. Replace them as follows.

| Removed (TypeScript) | Removed (Python) | Use instead |
| --- | --- | --- |
| `accounts.getQrCode` | `accounts.get_qr_code` | `accounts.getChallenge` / `accounts.get_challenge` |
| `simId` in `messages.send` | `sim_id` in `messages.send` | `accountId` / `account_id` |
| `simId` in `messages.list` | `sim_id` in `messages.list` | `messagingAccountId` / `messaging_account_id` |

If you call the REST API directly: `GET /account/{accountId}/qrcode` and every `/sim` route are removed too, use the `/account` routes.

Also in this version:

* Webhooks: the message payload has a new optional field, `mediaUpgradeUrl`, a direct link to the plan that stores media when an attachment was not stored because of the plan.
* `accounts.listDisconnected` can return a new disconnect cause, `email_connection_lost`: the mail server stopped answering.

## [0.2.8] - 2026-12-21

SDK update.

## [0.2.7] - 2026-12-20

* Replaced generic `OTHER:READ` and `OTHER:WRITE` scopes across all endpoints with granular resource-specific scopes: `MESSAGES:READ`, `MESSAGES:WRITE`, `ACCOUNTS:READ`, `ACCOUNTS:WRITE`, `WEBHOOKS:READ`, `WEBHOOKS:WRITE`, `API_KEYS:READ`, and `API_KEYS:WRITE`.
* Added `scopes` parameter to `POST /api-keys` request body to limit API key permissions.
* Added `scopes` field to the response schemas of `POST /api-keys` and `GET /api-keys`.

## [0.2.6] - 2026-12-17

* Added `GET /account/disconnected` endpoint to list accounts that dropped on their own.
* Added `POST /account/{accountId}/reconnect` endpoint to bring a disconnected account back online.
* Added `POST /account/{accountId}/pairing-code` endpoint to link a WhatsApp number using an 8-character pairing code instead of a QR code.

## [0.2.5] - 2026-12-11

* Updated `GET /account/link` parameter `syncHistory` description to specify that it requires the Max plan (returning `403 PLAN_REQUIRED` otherwise) and that messages older than the retention period are not imported.
* Updated `POST /account/{accountId}/history` description to specify that it requires the Max plan (`403 PLAN_REQUIRED`).
* Updated account schema property `syncHistory` description to note that enabling it requires the Max plan (`403 PLAN_REQUIRED`).
* Updated webhook documentation for status events to include the new `banned_identifier` reason code.
* Updated webhook documentation for history to clarify that history is a Max plan feature, messages older than retention are not imported, and added details about re-linking via the dashboard with `syncHistory` enabled.

## [0.2.4] - 2026-12-07

SDK update.

## [0.2.3] - 2026-12-07

SDK update.

## [0.2.2] - 2026-12-07

* Updated media upload flow to use `attachments` in `POST /message` instead of `mediaUrl`.
* Added support for sending messages via SMS in addition to WhatsApp and email.

## [0.2.1] - 2026-12-07

**Breaking: short method names.** Every SDK method now has a short name, the same in TypeScript and Python (snake_case in Python): `client.messages.send(...)` instead of `client.messages.messageSend(...)`, `client.accounts.list()` instead of `client.accounts.accountListAccounts()`. The API itself, the parameters and the responses do not change: only the method and type names in the SDKs do.

To upgrade, rename the calls with the table below.

| TypeScript before | TypeScript now | Python before | Python now |
| --- | --- | --- | --- |
| `messages.messageSend` | `messages.send` | `messages.message_send` | `messages.send` |
| `messages.messageFindAll` | `messages.list` | `messages.message_find_all` | `messages.list` |
| `messages.messageFindConversations` | `messages.listConversations` | `messages.message_find_conversations` | `messages.list_conversations` |
| `messages.messageFindOne` | `messages.get` | `messages.message_find_one` | `messages.get` |
| `messages.messageGetStatusHistory` | `messages.getStatusHistory` | `messages.message_get_status_history` | `messages.get_status_history` |
| `accounts.accountListAccounts` | `accounts.list` | `accounts.account_list_accounts` | `accounts.list` |
| `accounts.accountGetAccount` | `accounts.get` | `accounts.account_get_account` | `accounts.get` |
| `accounts.accountLinkAccount` | `accounts.link` | `accounts.account_link_account` | `accounts.link` |
| `accounts.accountGetChallenge` | `accounts.getChallenge` | `accounts.account_get_challenge` | `accounts.get_challenge` |
| `accounts.accountEmailAutoconfig` | `accounts.emailAutoconfig` | `accounts.account_email_autoconfig` | `accounts.email_autoconfig` |
| `accounts.accountTestEmail` | `accounts.testEmail` | `accounts.account_test_email` | `accounts.test_email` |
| `accounts.accountConnectEmail` | `accounts.connectEmail` | `accounts.account_connect_email` | `accounts.connect_email` |
| `accounts.accountReconnectEmail` | `accounts.reconnectEmail` | `accounts.account_reconnect_email` | `accounts.reconnect_email` |
| `accounts.accountUpdateAccount` | `accounts.update` | `accounts.account_update_account` | `accounts.update` |
| `accounts.accountUnlinkAccount` | `accounts.unlink` | `accounts.account_unlink_account` | `accounts.unlink` |
| `accounts.accountListGroups` | `accounts.listGroups` | `accounts.account_list_groups` | `accounts.list_groups` |
| `accounts.accountGetGroup` | `accounts.getGroup` | `accounts.account_get_group` | `accounts.get_group` |
| `accounts.accountRequestHistory` | `accounts.requestHistory` | `accounts.account_request_history` | `accounts.request_history` |
| `accounts.accountGetQrCode` | `accounts.getQrCode` | `accounts.account_get_qr_code` | `accounts.get_qr_code` |
| `webhooks.webhookEndpointCreate` | `webhooks.create` | `webhooks.webhook_endpoint_create` | `webhooks.create` |
| `webhooks.webhookEndpointList` | `webhooks.list` | `webhooks.webhook_endpoint_list` | `webhooks.list` |
| `webhooks.webhookEndpointFindOne` | `webhooks.get` | `webhooks.webhook_endpoint_find_one` | `webhooks.get` |
| `webhooks.webhookEndpointUpdate` | `webhooks.update` | `webhooks.webhook_endpoint_update` | `webhooks.update` |
| `webhooks.webhookEndpointDelete` | `webhooks.delete` | `webhooks.webhook_endpoint_delete` | `webhooks.delete` |
| `apiKeys.apiKeyCreate` | `apiKeys.create` | `api_keys.api_key_create` | `api_keys.create` |
| `apiKeys.apiKeyList` | `apiKeys.list` | `api_keys.api_key_list` | `api_keys.list` |
| `apiKeys.apiKeyRevoke` | `apiKeys.revoke` | `api_keys.api_key_revoke` | `api_keys.revoke` |
| `media.upload` | `media.upload` (unchanged) | `media.upload` | `media.upload` (unchanged) |

Also in this release:

- **Type names follow the method names**: `{Method}{Resource}Request...` / `...Response...`. For example `MessageSendRequestTo` is now `SendMessagesRequestTo`, `MessageSendRequestChannelsItem` is now `SendMessagesRequestChannelsItem`, `AccountConnectEmailRequestImap` is now `ConnectEmailAccountsRequestImap`, `AccountListAccountsResponseItem` is now `ListAccountsResponseItem`, `MessageFindAllResponse` is now `ListMessagesResponse` and `WebhookEndpointCreateResponse` is now `CreateWebhooksResponse`. In TypeScript the request types under the `UnlimitedMessagingApi` namespace are renamed the same way (`MessageSendRequest` is now `SendMessagesRequest`).
- **Removed `client.siMsDeprecated` / `client.si_ms_deprecated`**, the old `/sim` routes, which the API removes on 2026-12-16. Use `client.accounts` instead.
- **TypeScript: the package can be imported from native ES modules** (`import { UnlimitedMessagingApiClient } from "@unlimited-messaging/sdk"` in a `"type": "module"` project); it used to fail with `ERR_PACKAGE_PATH_NOT_EXPORTED` outside a bundler or `tsx`.
- **Identify your integration (optional)**: the API now reads `X-UM-Agent` (the AI coding agent that wrote the integration, e.g. `claude-code`) and `X-UM-Language` (your code's language). Pass them per call with `{ headers: {...} }` in TypeScript or `request_options={"additional_headers": {...}}` in Python; see the package READMEs.

## [0.1.44] - 2026-12-07

SDK update.

## [0.1.43] - 2026-12-03

* Added `syncExternalMessages` request and response field to account configuration schemas, determining whether external messages are stored and announced via webhooks.
* Added `syncLargeGroups` request and response field to account configuration schemas, controlling whether traffic for groups with 6 or more members is processed.
* Updated documentation for `Message_get_status_history` (`GET /messages/{id}/status-history`) to clarify how message status steps and out-of-order acknowledgements are handled.

## [0.1.42] - 2026-12-01

null

## [0.1.41] - 2026-12-01

*   **Changed Parameters**
    *   `POST /message`:
        *   Added optional request body parameter `fromName` (string, max 100 characters): Email only: the sender name the recipient sees next to the address, as in `"BREEM Team" <contact@breem.app>`. Defaults to the account's `senderName`; without either the email shows the bare address. Ignored on other channels.
    *   `POST /account`:
        *   Added optional request body parameter `senderName` (string, max 100 characters): The sender name recipients see next to the address, as in `"BREEM Team" <contact@breem.app>`. Defaults to `name` when one is given, else none (the bare address). Can be changed later with `PATCH /account/{accountId}`.
    *   `PATCH /account/{accountId}`:
        *   Added optional request body parameter `senderName` (string, max 100 characters, or `null`): Email accounts only: the sender name recipients see next to the address, as in `"BREEM Team" <contact@breem.app>`. `null` sends from the bare address.

*   **New or Removed Response Fields**
    *   `GET /message`, `GET /interlocutor/{interlocutorId}/message`, `GET /account/{accountId}/message`, `GET /message/{messageId}`:
        *   The description for the `from` field was updated to: "The display name the sender of a received message chose (WhatsApp profile name, the name in an email's From). For an email sent with `fromName`, that name. Null for other sent messages, on SMS, and for messages received before November 2026. Not an identifier: use interlocutor for that."
    *   `GET /account/{accountId}`, `GET /account`, `GET /account/link`, `POST /account`, `PATCH /account/{accountId}`:
        *   Added `senderName` (string or `null`) to the Account object in responses: Email accounts: the sender name recipients see next to the address, as in `"BREEM Team" <contact@breem.app>`. A message can override it with `fromName`. Null sends from the bare address, and on other channels.

## [0.1.40] - 2026-11-30

*   **Removed Parameters:**
    *   `POST /message`: The `fromName` parameter has been removed from the request body.
    *   `POST /account/link`: The `senderName` parameter has been removed from the request body.
    *   `PATCH /account/{accountId}`: The `senderName` parameter has been removed from the request body.

*   **Removed Response Fields:**
    *   `GET /account`, `GET /account/{accountId}`, `POST /account/link`, `PATCH /account/{accountId}`: The `senderName` field has been removed from the `Account` object in responses.

*   **Changed Field Descriptions:**
    *   The `from` field description in message objects (returned by `GET /message/{messageId}`, `GET /message`, `POST /webhook`, `GET /account/{accountId}/messages`) no longer mentions "For an email sent with `fromName`, that name.". It now states: "The display name the sender of a received message chose (WhatsApp profile name, the name in an email's From). Null for a sent message, on SMS, and for messages received before November 2026. Not an identifier: use interlocutor for that."

*   **Changed Method Summary:**
    *   `PATCH /account/{accountId}`: The summary has been updated from "Update an account: name, external reference, sender name, send pacing." to "Update an account: name, external reference, send pacing."

## [0.1.39] - 2026-11-30

*   **New Parameters**
    *   `POST /messages`:
        *   Added `fromName` (string, max 100 characters): Email only, the sender name the recipient sees next to the address. Defaults to the account's `senderName` if not provided.
    *   `POST /account`:
        *   Added `senderName` (string, max 100 characters): Email accounts, the sender name recipients see next to the address. Defaults to the account's `name` if provided, otherwise the bare address.
    *   `PATCH /account/{accountId}`:
        *   Added `senderName` (string or null, max 100 characters): Email accounts, updates the sender name recipients see next to the address. `null` sends from the bare address.
*   **New Response Fields**
    *   For `Account` objects returned by `GET /account/{accountId}`, `POST /account`, `GET /accounts`, and `PATCH /account/{accountId}`:
        *   Added `senderName` (string or null): Email accounts, the sender name recipients see next to the address. It can be overridden by `fromName` for individual messages. Null means messages send from the bare address.
*   **Changed Response Fields**
    *   The `from` field in `Message` objects (returned by `GET /message/{messageId}`, `GET /messages`, `/events`, and `/webhook` events) now clarifies: "For an email sent with `fromName`, that name. Null for other sent messages, on SMS, and for messages received before November 2026."
*   **Changed Endpoints**
    *   `PATCH /account/{accountId}` summary updated to include "sender name".

## [0.1.38] - 2026-11-29

SDK update.

## [0.1.37] - 2026-11-28

*   **New request parameters:**
    *   `POST /webhooks`: Added `channels` (array of `WHATSAPP`, `SMS`, `EMAIL`) to the request body, allowing event subscriptions to be scoped by channel.
    *   `PATCH /webhooks/{id}`: Added `channels` (array of `WHATSAPP`, `SMS`, `EMAIL`, or `null`) to the request body, allowing dynamic updates to channel scope.

*   **New response fields:**
    *   `POST /webhooks` (200 OK): Added `channels` (array of `WHATSAPP`, `SMS`, `EMAIL`) to the `WebhookEndpoint` object.
    *   `GET /webhooks` (200 OK): Added `channels` (array of `WHATSAPP`, `SMS`, `EMAIL`) to the `WebhookEndpoint` object within the response array.
    *   `GET /webhooks/{id}` (200 OK): Added `channels` (array of `WHATSAPP`, `SMS`, `EMAIL`) to the `WebhookEndpoint` object.
    *   `PATCH /webhooks/{id}` (200 OK): Added `channels` (array of `WHATSAPP`, `SMS`, `EMAIL`) to the `WebhookEndpoint` object.

## [0.1.36] - 2026-11-28

SDK update.

## [0.1.35] - 2026-11-27

*   **Changed Endpoints**
    *   `POST /webhooks`: Creating a webhook now requires the Max plan; previously, it also supported the Medium plan.
*   **Changed Response Fields**
    *   `event.delivery.data.message.attempt`: The description has been updated to clarify that this count is specific to attempts failing for the same reason, resetting if the reason changes.
    *   `event.delivery.data.message.maxAttempts`: The description has been updated to clarify that this count is specific to attempts failing under the same reason, potentially varying based on the failure type (e.g., higher for account issues than for channel busy).

## [0.1.34] - 2026-11-25

*   **New Endpoints**
    *   `GET /message/conversations` endpoint added, allowing listing of message conversations with filtering and pagination.

*   **Changed Parameters for `GET /message`**
    *   `GET /message` now supports additional filtering capabilities:
        *   Filters can now be applied by `channel`, `direction`, `conversationId`, `interlocutor`, `after` (ISO 8601 date), `before` (ISO 8601 date), `isGroup`, and `hasMedia`.
        *   The `sort` parameter is added to order messages chronologically (`asc`) or by most recent first (`desc`, default).
        *   The description for the `direction` parameter has been clarified for 'IN' (received) and 'OUT' (sent) messages.
        *   The `search` parameter description has been updated to specify case-insensitive text search across content, subject, interlocutor, and sender name.

*   **New Response Fields**
    *   **For `GET /message` and `GET /message/{id}`:**
        *   A new `senderName` field has been added to the message object, providing the display name of the sender for received messages (e.g., WhatsApp profile name, email From name).
    *   **For `GET /message/conversations` (new endpoint):**
        *   The response includes detailed conversation objects, each containing:
            *   `conversationId`: The unique ID for the conversation.
            *   `interlocutor`: The other party in the conversation.
            *   `contactName`: The latest display name of the contact in 1:1 chats.
            *   `isGroup`: Indicates if the conversation is a group chat.
            *   `messagingAccountId`: The associated messaging account.
            *   `channel`: The messaging channel (WHATSAPP, SMS, EMAIL).
            *   `accountChannel`: The specific account channel type.
            *   `messageCount` and `receivedCount`: Total and received message counts.
            *   `firstMessageAt` and `lastMessageAt`: Timestamps for the conversation's first and last messages.
            *   `lastMessage`: An object with details of the latest message (`id`, `content`, `subject`, `direction`, `mediaType`).
            *   Pagination metadata: `total`, `page`, `limit`, `totalPages`.

## [0.1.33] - 2026-11-24

*   **New Endpoints**
    *   Added a new webhook event: `POST /message.retrying`. This event is triggered when an attempt to send a message fails and another one is scheduled.

*   **Changed Parameters**
    *   The `events` parameter in webhook configuration endpoints (e.g., `POST /webhooks`, `PUT /webhooks/{webhookId}`, `GET /channels/{channelId}/webhooks`) now accepts `message.retrying` as a valid event type.

*   **New Response Fields**
    *   For the new `message.retrying` webhook event, the `data` payload includes:
        *   `message.id`: The unique identifier of the message.
        *   `message.externalId`: The external ID of the message (nullable until an attempt reaches the channel).
        *   `message.status`: The current status of the message, e.g., `PENDING`.
        *   `message.error`: A description of why the attempt failed.
        *   `message.attempt`: The number of the failed attempt.
        *   `message.maxAttempts`: The total number of attempts the message will get.
        *   `message.nextAttemptAt`: The timestamp when the next attempt is scheduled.
        *   `message.at`: The timestamp when the current attempt failed.
        *   `channel.type`: The type of the channel (e.g., `WHATSAPP`).
        *   `channel.account.id`: The ID of the account used for sending.
        *   `channel.account.name`: The name of the account used for sending (nullable).
        *   `channel.conversation.id`: The ID of the conversation (nullable).
        *   `channel.conversation.isGroup`: A boolean indicating if the conversation is a group chat.
        *   `channel.conversation.address`: The address of the recipient.
        *   `channel.conversation.participants`: An array of participant addresses in the conversation.

## [0.1.32] - 2026-11-20

*   **New Webhook Event**
    *   `message.transcribed` webhook event is now available, fired when the transcription of an audio message (voice note or audio file) is ready for accounts on the Max plan. The webhook payload includes `message.id`, `externalId`, `mediaType`, `transcript`, and `transcriptLanguage`.

*   **Changed Parameters**
    *   `PATCH /account/{accountId}`:
        *   New request body parameter `audioTranscription` (string, enum `NONE`, `RECEIVED`, `SENT`, `ALL`) to configure which audios for this account are transcribed (Max plan).
        *   New request body parameter `forwardTranscripts` (boolean) to control whether transcripts of received audios are also sent to the account holder's "message yourself" chat (Max plan).

*   **New Response Fields**
    *   All message objects (e.g., responses from `GET /account/{accountId}/message/{messageId}`, `GET /account/{accountId}/messages`, and various webhook message payloads) now include a new field:
        *   `transcriptLanguage` (string, nullable): ISO 639-1 code of the language the transcript is in, detected automatically. Null without a transcript or if too short to determine.
    *   Account objects (e.g., responses from `GET /account/{accountId}`, `PUT /account/{accountId}`) now include two new fields:
        *   `audioTranscription` (string, enum `NONE`, `RECEIVED`, `SENT`, `ALL`): Indicates which audios of this account are transcribed (Max plan).
        *   `forwardTranscripts` (boolean): Indicates whether received audio transcripts are also sent to the account holder from this account to its own number (Max plan).

*   **Changed Response Field Descriptions**
    *   The `transcript` field's description in message objects has been updated to clarify that it now holds the transcription of audios on the Max plan, is written in the background, and is carried by the new `message.transcribed` webhook event.

## [0.1.31] - 2026-11-20

*   **Changed parameters**
    *   The `status` query parameter for `GET /v1/messages/{messageId}` now accepts `CANCELLED`.
    *   The `status` field in the request body for `PUT /v1/messages/{messageId}` now accepts `CANCELLED`.

*   **New or removed response fields**
    *   The `status` field in responses for `GET /v1/messages`, `POST /v1/messages`, and `PUT /v1/messages/{messageId}` can now include `CANCELLED`.
    *   The `status` field in webhook event payloads (for `POST /v1/webhooks`) can now include `CANCELLED`.
    *   The `currentStatus` and `previousStatus` fields within the `StatusUpdate` schema now support `CANCELLED`.

## [0.1.30] - 2026-11-17

*   **Changed parameters**
    *   Request bodies for `PUT /webhooks/{webhookId}` and `PATCH /webhooks/{webhookId}` now support `autoDisabledAt` and `failingSince` fields. Both are of type `string` (date-time format) or `null`.

*   **New response fields**
    *   Webhook objects returned by `GET /webhooks` and `GET /webhooks/{webhookId}` now include:
        *   `autoDisabledAt`: A date-time string or null, indicating when the webhook was automatically disabled.
        *   `failingSince`: A date-time string or null, indicating the timestamp from which the webhook deliveries started consistently failing.

*   **Changed response fields**
    *   The `watermarked` field's description on Message objects (returned across `GET /message/{messageId}`, `GET /messages`, `GET /conversations/{conversationId}/messages`, and `POST /messages/batch` responses) has been updated to clarify that when `true`, the watermark is already part of the `content` (and `contentHtml`) fields, as sent.

## [0.1.29] - 2026-11-15

*   **New Response Fields:**
    *   The `Message` object now includes `sentViaUm` (boolean), indicating if Unlimited Messaging sent the message.
    *   The `Message` object now includes `replyToMessageId` (string or null), providing the ID of the message being quoted if stored by Unlimited Messaging.
    *   The `Message` object now includes `replyToContent` (string or null), providing the text content of the message being quoted.
    *   The `Message` object now includes `reactions` (array of objects), listing all reactions on the message, ordered oldest first. Each reaction object contains:
        *   `emoji` (string)
        *   `sender` (string or null): The address of the reactor.
        *   `senderId` (string): The channel's internal ID for the reactor.
        *   `senderName` (string or null): The display name of the reactor.
        *   `fromMe` (boolean): True if the account holder reacted.
        *   `sentAt` (string, date-time): When the reaction occurred per the channel.
    *   The `replyTo` object (nested within `Message`) now includes `content` (string or null), representing the quoted message's text.

## [0.1.28] - 2026-11-09

null

## [0.1.27] - 2026-11-09

*   **Removed response fields:**
    *   For `POST /account/email/connect`, the `409 EMAIL_ALREADY_CONNECTED` error response, including its associated `context.accountId` field, has been removed. Existing mailboxes are now handled by creating a new account or reusing an existing one.
    *   For `POST /account/email/test`, the `409 EMAIL_ALREADY_CONNECTED` error response has been removed.

## [0.1.26] - 2026-11-09

*   **New Endpoints:**
    *   `GET /account/email/autoconfig`: Suggests IMAP and SMTP settings for an email address, including whether OAuth is required.
    *   `POST /account/email/test`: Allows testing mailbox credentials (address, password, IMAP/SMTP server settings) without saving them.
    *   `POST /account/email`: Connects a mailbox as a new EMAIL account using provided credentials and server settings. This account is immediately `ACTIVE` upon success.
    *   `PUT /account/{accountId}/email`: Updates the credentials (password, username, server settings) for an existing EMAIL account.

*   **Changed Endpoints:**
    *   `GET /account/link`:
        *   Description updated to provide more detailed instructions for polling `GET /account/{accountId}/challenge` for QR code data, rendering it, and the user scanning it in WhatsApp.
        *   Clarified that the `mode` parameter (`stable` and `beta`) now uses the same underlying connection.
        *   Explicitly mentions that an `account.status_changed` webhook is sent when the account becomes `ACTIVE` after scanning.

*   **Changed Tag Descriptions:**
    *   The `Accounts` tag description has been significantly expanded to include detailed guides for linking WhatsApp numbers and connecting mailboxes, including code examples and explanations of app passwords and error codes. It also mentions integration with the MCP server for both channels.
    *   The `Messages` tag description now specifies that messages can be sent and retrieved by "WhatsApp, email or SMS".

## [0.1.25] - 2026-11-06

SDK update.

## [0.1.24] - 2026-11-03

- New response fields:
  - `latitude` (number), `longitude` (number), and `locationName` (string) have been added to the `WhatsAppMessageIncomingMedia`, `WhatsAppMessageIncomingVideo`, `WhatsAppMessageIncomingAudio`, and `WhatsAppMessageIncomingImage` objects.

## [0.1.23] - 2026-10-31

*   **Changed Parameters**
    *   An existing query parameter (which defaults to `stable` and is of `type: string`) now includes a description clarifying the connection method: "stable" and "beta" link the account the same way, and both values are kept for backwards compatibility.

## [0.1.22] - 2026-10-19

*   **Changed Parameters**
    *   The `eventTypes` parameter for webhook configuration (e.g., in `PATCH /webhooks/{id}`, `POST /webhooks`, etc.) now accepts a new enum value: `message.sent`.

*   **New Webhook Event Type (New Response Fields)**
    *   A new webhook event type, `message.sent`, has been added. This event is triggered when a message sent through the API successfully reaches the channel.
        *   The `WebhookEventMessageSent` payload includes:
            *   `type`: Set to `"message.sent"`.
            *   `eventId`: A unique identifier for the event.
            *   `occurredAt`: The timestamp when the event occurred.
            *   `data`:
                *   `message`: An object containing details about the sent message.
                    *   `id`: The UnlimitedMessaging ID of the message.
                    *   `externalId`: WhatsApp's external ID for the message (nullable).
                    *   `direction`: Indicates message direction (e.g., `"OUT"`).
                    *   `fromMe`: `true` if the message was sent by the account.
                    *   `content`: The message text content (nullable).
                    *   `sentAt`: WhatsApp's timestamp for when the message was sent.
                    *   `receivedAt`: UnlimitedMessaging's timestamp for when the message was recorded.
                    *   `sender`: The sender's identifier (nullable).
                    *   `senderId`: The sender's ID.
                    *   `senderName`: The sender's name (nullable).
                    *   `participant`: The participant in a group context (nullable).
                    *   `replyTo`: An object with `externalId` and `participant` if it's a reply (nullable).
                    *   `mediaUrl`, `mediaType`, `mimeType`, `mediaFilename`, `mediaSize`, `durationSec`, `mediaError`: Fields for media messages.
                    *   `transcript`: Reserved for text extracted from media (nullable).
                    *   `subject`, `html`, `attachments`: Fields specific to email messages.
                *   `channel`: An object describing the channel and conversation.
                    *   `type`: The channel type (e.g., `"WHATSAPP"`, `"SMS"`, `"EMAIL"`).
                    *   `account`: An object with the `id` and `name` (nullable) of the account.
                    *   `conversation`: An object with the `id` (nullable), `isGroup` (boolean), `address` (nullable), and `participants` (array of strings for groups) of the conversation.

## [0.1.21] - 2026-10-03

*   **Changed parameters:**
    *   **`POST /message`**
        *   The `recipient` parameter's description has been updated to include email addresses and mention the new `to` and `channels` parameters for multi-channel sending.
        *   The `text` parameter's maximum length has been increased from 1,600 to 100,000 characters.
        *   The `mediaUrl` parameter is now deprecated. Use `attachments` instead.
        *   The `mediaType` parameter is now deprecated. Use `attachments` instead (the type is derived from the MIME type).
        *   The `mimeType` parameter is now deprecated. Use `attachments[].mimeType` instead.
        *   The `filename` parameter is now deprecated. Use `attachments[].filename` instead.

*   **New parameters:**
    *   **`POST /message`**
        *   `html` (string): Allows sending rich text content (max 500,000 characters).
        *   `subject` (string): Specifies the email subject (max 998 characters).
        *   `attachments` (array of objects): Specifies files to attach, replacing the deprecated `mediaUrl`, `mediaType`, `mimeType`, and `filename` parameters. Each attachment requires a `url` and can include `filename`, `mimeType`, and `contentId`. Maximum 20 attachments.
        *   `to` (object): Specifies recipients for multi-channel sends, including `phone` (string) and `email` (string, email format).
        *   `channels` (array of objects): Defines channel-specific properties for multi-channel sends. Each item requires a `channel` (WHATSAPP or EMAIL) and can override `accountId`, `text`, `html`, and `subject` for that channel. Supports 1 to 2 channels.

*   **New response fields:**
    *   **For messages (`GET /message/{id}`, `GET /message/{id}/history`, and `POST /message` success response):**
        *   `subject` (string or null): The email subject. Null on channels without one.
        *   `contentHtml` (string or null): The rich body, as sent or received.
        *   `dispatchId` (string or null): Ties together messages from a single send request. Null for inbound messages.
        *   `attachments` (array of objects): Detailed information about attached files, including `url`, `filename`, `mimeType`, `size`, and `contentId`.
    *   **For `POST /message` success response:**
        *   `messages` (array of Message objects): Lists every message created by the request, one per channel, in the order of `channels`.
    *   **For messaging accounts (`GET /accounts` and `GET /accounts/{id}`):**
        *   `owner` (enum: `USER`, `SYSTEM`): Indicates whether the account was connected by the user or provided by UnlimitedMessaging.
    *   **For inbound messages (`InboundMessage` and `WebhookInboundMessage` schemas):**
        *   `subject` (string): The email subject.
        *   `html` (string): The rich body of the message.
        *   `attachments` (array of objects): Detailed information about attached files, including `url`, `filename`, `mimeType`, `size`, and `contentId`.

*   **Changed response fields:**
    *   **For messages (`GET /message/{id}`, `GET /message/{id}/history`, and `POST /message` success response):**
        *   The `watermarked` field's description now includes emails in the free plan.
        *   The `mediaUrl` field is now deprecated. Use `attachments` instead.
        *   The `mediaType` field is now deprecated. Use `attachments` instead.
        *   The `mimeType` field is now deprecated. Use `attachments[].mimeType` instead.
        *   The `mediaFilename` field is now deprecated. Use `attachments[].filename` instead.
    *   **For messaging accounts (`GET /accounts` and `GET /accounts/{id}`):**
        *   The `isSystem` field is now deprecated. Use `owner` instead.

## [0.1.20] - 2026-09-27

*   **Changed Parameters**
    *   The `kind` field in `MessageEditedEvent` is now nullable.
*   **New Response Fields**
    *   Added a new `error` field to `MessageEditedEvent`. This field is nullable and indicates decryption failures for edited messages.
        *   When an edit cannot be opened, `error` will be `original_secret_missing` (for a message the account received before it was linked) or `decryption_failed` (otherwise), and `newContent` and `kind` will be null.

## [0.1.19] - 2026-09-27

*   **New Endpoints**
    *   `POST /account/{accountId}/history`: Fetch older messages of a conversation.
    *   `GET /account/{accountId}/groups`: List groups an account belongs to.
    *   `GET /account/{accountId}/groups/{groupId}`: Get a specific group with its members.

*   **Changed Parameters**
    *   `POST /message` request body:
        *   New `priority` parameter to send transactional messages before normal messages.
        *   New `compress` parameter to control image compression for stored media.
    *   `GET /account/link` query parameters:
        *   New `new` parameter to always start a fresh linking attempt.
        *   New `syncHistory` parameter to receive the account's message history after linking.
        *   New `externalRef` parameter to set your own reference for the account during linking.
    *   `PATCH /account/{accountId}` request body:
        *   `name` parameter is now optional.
        *   New `externalRef` parameter to set or clear your own reference for the account.
        *   New `syncHistory` parameter to enable/disable receiving message history from now on.
        *   New `mediaUrlRequiresAuth` parameter to require authentication for fetching stored media.
        *   New `sendIntervalSeconds` parameter to configure the pause between sends for the account.
    *   `POST /webhooks` request body:
        *   New `accountIds` parameter to scope the webhook to specific accounts.
        *   `eventTypes` parameter now accepts new values: `message.self_sent`, `message.status`, `message.reaction`, `message.edited`, `account.status_changed`, `message.history`, `group.updated`, `message.deleted`.
    *   `PATCH /webhooks/{id}` request body:
        *   New `accountIds` parameter to update the scope of the webhook to specific accounts.
        *   `eventTypes` parameter now accepts new values: `message.self_sent`, `message.status`, `message.reaction`, `message.edited`, `account.status_changed`, `message.history`, `group.updated`, `message.deleted`.

*   **New Response Fields**
    *   Message objects (e.g., in `GET /message/{messageId}` response and within Account objects):
        *   `transcript`: Text extracted from the media (OCR, PDF text, voice note transcription).
        *   `sentAt`: The channel's timestamp for when the message was sent.
        *   `deletedAt`: The timestamp for when the message was deleted for everyone.
    *   Account objects (e.g., in `GET /account/{accountId}` response):
        *   `externalRef`: Your own reference for the account.
        *   `mediaUrlRequiresAuth`: Indicates whether fetching stored media requires authentication.
        *   `syncHistory`: Indicates whether the account's message history is stored and announced.
        *   `sendIntervalSeconds`: The configured pause between two sends for the account.
    *   WebhookEndpoint objects (e.g., in `POST /webhooks`, `GET /webhooks`, `GET /webhooks/{id}`, `PATCH /webhooks/{id}` responses):
        *   `accountIds`: A list of account IDs the webhook is configured to monitor.

*   **Changed Parameters (Descriptions)**
    *   The description for the `watermarked` field has been clarified in message schemas to explain when the "Sent with UnlimitedMessaging.app" line is appended.
    *   The description for `POST /message` has been updated to clarify watermarking policy.
    *   The description for `GET /account/link` has been updated to explain behavior with `externalRef` and `new=true`.
    *   The description for `PATCH /account/{accountId}` has been updated to reflect new updateable fields.
    *   The descriptions for `POST /webhooks`, `GET /webhooks`, and `PATCH /webhooks/{id}` have been updated to reflect the new `accountIds` parameter and expanded event types.

*   **Renamed Methods**
    *   `PATCH /account/{accountId}` operation summary changed from "Rename an account." to "Update an account: name, external reference, send pacing.".

*   **New Webhook Event Schemas and Documentation**
    *   New webhook event schemas have been added for `message.received`, `message.self_sent`, `message.status`, `message.reaction`, `message.edited`, `message.deleted`, `message.history`, `account.status_changed`, and `group.updated`.
    *   Comprehensive documentation for webhooks has been added, covering delivery, signature verification, retries, ordering, and detailed explanations of each event type, including identifiers, media handling, and history synchronization.

## [0.1.18] - 2026-09-25

*   **New Endpoints**
    *   `POST /media`: Uploads a media file and returns a temporary URL.
*   **Changed Parameters**
    *   `POST /message`
        *   Request body field `text` is no longer required.
        *   New request body fields:
            *   `mediaUrl`: A temporary URL for a previously uploaded media file.
            *   `mediaType`: The type of media (`image`, `document`, or `audio`).
            *   `mimeType`: The MIME type of the media file.
            *   `filename`: The original filename of the media file.
            *   `productData`: An object for sending product messages, including fields like `productId`, `title`, `currencyCode`, `priceAmount1000`, `businessOwnerJid`, `description`, `retailerId`, `url`, `imageUrl`, `body`, and `footer`.
*   **New or Removed Response Fields**
    *   `GET /message`, `POST /message`, `GET /message/{id}`
        *   The `content` field can now be `null` in addition to being a string.
        *   New response fields:
            *   `mediaUrl`: The URL of the media file if the message contains one.
            *   `mediaType`: The type of media (`image`, `document`, or `audio`).
            *   `mimeType`: The MIME type of the media file.
            *   `mediaFilename`: The filename of the media file.
            *   `productData`: An object containing product information if the message is a product message.

## [0.1.16] - 2026-09-18

null

## [0.1.15] - 2026-09-17

*   **New response fields:**
    *   `fromMe`: A boolean indicating `true` when the account holder sent this message (direction OUT), `false` when they received it (direction IN). Redundant with `direction`, but spares the client from having to know which enum value means "we sent it" - the same convention as WhatsApp's own `fromMe`.
    *   `replyToExternalId`: The `externalId` of the message this one quotes as a reply, or `null` if it isn't a reply.
    *   `replyToParticipant`: For a reply to a group message, the phone number of whoever posted the message being replied to - not necessarily the same as `interlocutor`. `null` outside that case.
*   **Changed fields:**
    *   `interlocutor`: The description for this field has been updated to clarify its meaning. It now specifies that its value depends on `direction` and `isGroup`. For 1:1 chats, it's the other party's phone number (both directions). For group chats with `direction IN`, it's the participant who posted the message. For group chats with `direction OUT`, it's the group's own bare ID. It also notes that `replyToParticipant` should be used for who a reply specifically targets.

## [0.1.14] - 2026-09-17

*   **Changed Parameters**
    *   The `recipient` parameter for the `Message_send` operation now accepts WhatsApp group IDs (numeric, with or without `@g.us` suffix) in addition to E.164 phone numbers for direct group messaging.

## [0.1.13] - 2026-09-17

*   **Changed Parameters**
    *   `GET /messages`:
        *   New query parameter `simId` (string, optional).
    *   `POST /messages`:
        *   Request body parameter `recipient` is now optional.
        *   New request body parameter `simId` (string or null).
        *   New request body parameter `replyToMessageId` (string).

*   **New Response Fields**
    *   `GET /messages`:
        *   The `Message` object in the 200 response now includes `conversationId` (string or null) and `isGroup` (boolean).
    *   `POST /messages`:
        *   The `Message` object in the 201 response now includes `conversationId` (string or null) and `isGroup` (boolean).
    *   `GET /messages/{id}`:
        *   The `Message` object in the 200 response now includes `conversationId` (string or null) and `isGroup` (boolean).

*   **New Response Status Codes**
    *   `POST /messages`:
        *   A new `409 Conflict` response code has been added, indicating "A resource with the same identifier already exists."

## [0.1.12] - 2026-09-16

SDK update.

## [0.1.11] - 2026-09-04

*   **GET /messages**
    *   The `page` query parameter is now optional.
    *   The `limit` query parameter is now optional.
*   **POST /messages**
    *   The `recipient` field in the request body no longer enforces a specific phone number pattern (`^\+\d{7,15}$`), allowing for more flexible recipient formats.
    *   The request body no longer restricts additional properties, allowing for more flexible message payloads.
*   **POST /media**
    *   The request body no longer restricts additional properties, allowing for more flexible media upload payloads.
*   **POST /templates**
    *   The request body no longer restricts additional properties, allowing for more flexible template creation payloads.

## [0.1.10] - 2026-08-29

SDK update.

## [0.1.9] - 2026-08-21

-   **Changed parameters**
    -   The `recipient` parameter now requires a mandatory `+` prefix and must contain between 7 and 15 digits (e.g., `+1234567890`). Previously, the `+` prefix was optional and the digit length was between 6 and 15.

## [0.1.8] - 2026-07-23

SDK update.

## [0.1.7] - 2026-07-17

SDK update.

## [0.1.4] - 2026-07-16

*   **New Endpoints**
    *   `GET /sim/link`: Start a WhatsApp linking session.
    *   `GET /sim/{simId}/qrcode`: Get the current QR code for a SIM.
    *   `GET /sim/{simId}`: Get a SIM by ID.
    *   `PATCH /sim/{simId}`: Rename a SIM.
    *   `DELETE /sim/{simId}`: Deactivate a SIM.
    *   `POST /api-keys`: Create an API key.
    *   `GET /api-keys`: List API keys.
    *   `DELETE /api-keys/{id}`: Revoke an API key.

*   **Changed Parameters**
    *   `GET /message`:
        *   Added `channel` query parameter (enum: `WHATSAPP`, `SMS`, `EMAIL`) to filter messages.
        *   Added `direction` query parameter (enum: `IN`, `OUT`) to filter messages.
        *   The `status` query parameter now includes `UNDELIVERABLE` as a possible value.
    *   `POST /message`:
        *   The `recipient` request body field now validates for E.164 phone number format (`^\+?\d{6,15}$`).
        *   The `simId` request body field now explicitly allows `null`, enabling automatic SIM resolution if omitted.

*   **New Response Fields**
    *   Message objects (returned by `GET /message`, `POST /message`, `GET /message/{id}`) now include:
        *   `error`: `string | null` - Provides additional error details.
        *   `channel`: `string` (enum: `WHATSAPP`, `SMS`, `EMAIL`) - Indicates the communication channel used.
        *   The `status` field for messages now includes `UNDELIVERABLE` as a possible value.
    *   SIM objects (returned by `GET /sim`, `GET /sim/{simId}`, `PATCH /sim/{simId}`) now include:
        *   `type`: `string` (enum: `SYSTEM`, `USER`) - Specifies if the SIM is a system-managed or user-linked SIM.
        *   `status`: `string` (enum: `ACTIVE`, `INACTIVE`, `LINKING`, `DUPLICATE_PHONE`, `BLOCKED`) - The current operational status of the SIM.
        *   `blockedUntil`: `string | null` (date-time) - Timestamp indicating when a SIM's block will expire, if applicable.
        *   The `phone` and `name` fields for SIM objects now explicitly allow `null`.
    *   New API Key objects (returned by `POST /api-keys`, `GET /api-keys`) now include:
        *   `id`: `string` - Unique identifier for the API key.
        *   `name`: `string` - User-defined name for the API key.
        *   `prefix`: `string` - The visible prefix of the API key.
        *   `expiresAt`: `string | null` (date-time) - Expiration date of the key, if set.
        *   `lastUsedAt`: `string | null` (date-time) - Timestamp of the last time the key was used.
        *   `revokedAt`: `string | null` (date-time) - Timestamp if the key has been revoked.
        *   `createdAt`: `string` (date-time) - Creation timestamp of the API key.
        *   `updatedAt`: `string` (date-time) - Last update timestamp of the API key.
        *   `key`: `string` - The full API key (only returned when creating a new key via `POST /api-keys`).

## [0.1.3] - 2026-07-02

SDK update.

## [0.1.2] - 2026-06-15

### Added

- TypeScript and Python SDK generated from OpenAPI spec
- `message.send` — send a WhatsApp message
- `message.findAll` — list messages with pagination and filters
- `message.findOne` — get a single message by ID
- `sim.getLinkedSims` — list linked SIMs
- Async support for Python (`AsyncUnlimitedMessagingApi`)
