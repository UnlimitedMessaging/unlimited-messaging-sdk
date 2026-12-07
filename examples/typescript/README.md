# TypeScript examples

Code examples for the [`@unlimited-messaging/sdk`](https://www.npmjs.com/package/@unlimited-messaging/sdk) package: WhatsApp, email and SMS from your own accounts.

For full documentation, see [docs.unlimitedmessaging.app](https://docs.unlimitedmessaging.app).

## Run

Link at least one account (WhatsApp number, mailbox or Android phone) and create an API key at [app.unlimitedmessaging.app](https://app.unlimitedmessaging.app/api?utm_source=github&utm_medium=examples&utm_campaign=sdk_typescript). The Free plan has unlimited messages.

```bash
npm install
export UM_API_KEY=your_api_key

npm run list-accounts    # your linked accounts
npm run list-messages    # messages and conversations
TEST_PHONE=+33612345678 TEST_EMAIL=you@example.com npm run send-message
```

`send-message` really sends messages: set `TEST_PHONE` and `TEST_EMAIL` to your own number and address.
