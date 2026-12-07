import { UnlimitedMessagingApiClient } from "@unlimited-messaging/sdk";

const client = new UnlimitedMessagingApiClient({
  token: process.env.UM_API_KEY!,
});

// Latest messages, every channel
const result = await client.messages.messageFindAll({ page: 1, limit: 20 });
console.log(`${result.total} messages (page ${result.page}/${result.totalPages})`);

for (const msg of result.data) {
  console.log(`[${msg.channel} ${msg.direction}] ${msg.interlocutor}: ${msg.status}: ${msg.content}`);
}

// Only failed messages
const failed = await client.messages.messageFindAll({ status: "FAILED", limit: 100 });
console.log(`${failed.total} failed messages`);

// Conversations, most recent first, then the first one in order
const conversations = await client.messages.messageFindConversations({ limit: 10 });
for (const c of conversations.data) {
  console.log(`${c.channel}  ${c.contactName ?? c.interlocutor}  (${c.messageCount} messages)`);
}

const first = conversations.data[0];
if (first) {
  const thread = await client.messages.messageFindAll({ conversationId: first.conversationId, sort: "asc" });
  for (const msg of thread.data) {
    console.log(`  ${msg.direction}: ${msg.content}`);
  }
}
