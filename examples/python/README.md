# Python examples

Code examples for the [`unlimited-messaging`](https://pypi.org/project/unlimited-messaging/) package: WhatsApp, email and SMS from your own accounts.

For full documentation, see [docs.unlimitedmessaging.app](https://docs.unlimitedmessaging.app).

## Run

Link at least one account (WhatsApp number, mailbox or Android phone) and create an API key at [app.unlimitedmessaging.app](https://app.unlimitedmessaging.app/api?utm_source=github&utm_medium=examples&utm_campaign=sdk_python). The Free plan has unlimited messages.

```bash
pip install -r requirements.txt
export UM_API_KEY=your_api_key

python3 src/list_accounts.py    # your linked accounts
python3 src/list_messages.py    # messages and conversations
TEST_PHONE=+33612345678 TEST_EMAIL=you@example.com python3 src/send_message.py
```

`send_message.py` really sends messages: set `TEST_PHONE` and `TEST_EMAIL` to your own number and address.
