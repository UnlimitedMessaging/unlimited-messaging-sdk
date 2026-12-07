import os
import time
from unlimited_messaging import (
    MessageSendRequestChannelsItem,
    MessageSendRequestTo,
    UnlimitedMessagingApi,
)

client = UnlimitedMessagingApi(token=os.environ["UM_API_KEY"])

PHONE = os.environ.get("TEST_PHONE", "+33612345678")
EMAIL = os.environ.get("TEST_EMAIL", "jane@example.com")

# One channel: a phone number sends a WhatsApp message
message = client.messages.message_send(
    recipient=PHONE,
    text="Hello from the Unlimited Messaging SDK!",
)
print(f"Sent: id={message.id} channel={message.channel} status={message.status}")

# Several channels at once: one message per channel, sharing a dispatch id
result = client.messages.message_send(
    to=MessageSendRequestTo(phone=PHONE, email=EMAIL),
    text="Your order #1042 has shipped.",
    channels=[
        MessageSendRequestChannelsItem(channel="WHATSAPP"),
        MessageSendRequestChannelsItem(channel="EMAIL", subject="Your order has shipped"),
    ],
)
print(f"Dispatch {result.dispatch_id}")
for m in result.messages:
    print(f"  {m.channel}: {m.status}")

# Send from a specific account (needed when you have several on one channel)
whatsapp_accounts = [
    a
    for a in client.accounts.account_list_accounts()
    if a.channel == "WHATSAPP_WHATSMEOW" and a.status == "ACTIVE"
]
if whatsapp_accounts:
    sent = client.messages.message_send(
        recipient=PHONE,
        text="Hello from a specific account!",
        account_id=whatsapp_accounts[0].id,
    )
    print(f"Sent from account {sent.messaging_account_id}")

    # Check the status a few seconds later
    time.sleep(5)
    print(f"Status now: {client.messages.message_find_one(sent.id).status}")
