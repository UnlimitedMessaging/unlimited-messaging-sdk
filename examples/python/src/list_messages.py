import os
from unlimited_messaging import UnlimitedMessagingApi

client = UnlimitedMessagingApi(token=os.environ["UM_API_KEY"])

# Latest messages, every channel
result = client.messages.message_find_all(page=1, limit=20)
print(f"{result.total} messages (page {result.page}/{result.total_pages})")

for msg in result.data:
    print(f"[{msg.channel} {msg.direction}] {msg.interlocutor}: {msg.status}: {msg.content}")

# Only failed messages
failed = client.messages.message_find_all(status="FAILED", limit=100)
print(f"{failed.total} failed messages")

# Conversations, most recent first, then the first one in order
conversations = client.messages.message_find_conversations(limit=10)
for c in conversations.data:
    print(f"{c.channel}  {c.contact_name or c.interlocutor}  ({c.message_count} messages)")

if conversations.data:
    thread = client.messages.message_find_all(
        conversation_id=conversations.data[0].conversation_id,
        sort="asc",
    )
    for msg in thread.data:
        print(f"  {msg.direction}: {msg.content}")
