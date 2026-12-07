import { UnlimitedMessagingApiClient } from "@unlimited-messaging/sdk";

const client = new UnlimitedMessagingApiClient({
  token: process.env.UM_API_KEY!,
});

const PHONE = process.env.TEST_PHONE ?? "+33612345678";
const EMAIL = process.env.TEST_EMAIL ?? "jane@example.com";

// One channel: a phone number sends a WhatsApp message
const message = await client.messages.messageSend({
  recipient: PHONE,
  text: "Hello from the Unlimited Messaging SDK!",
});
console.log(`Sent: id=${message.id} channel=${message.channel} status=${message.status}`);

// Several channels at once: one message per channel, sharing a dispatch id
const result = await client.messages.messageSend({
  to: { phone: PHONE, email: EMAIL },
  text: "Your order #1042 has shipped.",
  channels: [{ channel: "WHATSAPP" }, { channel: "EMAIL", subject: "Your order has shipped" }],
});
console.log(`Dispatch ${result.dispatchId}`);
for (const m of result.messages) {
  console.log(`  ${m.channel}: ${m.status}`);
}

// Send from a specific account (needed when you have several on one channel)
const accounts = await client.accounts.accountListAccounts();
const whatsapp = accounts.find((a) => a.channel === "WHATSAPP_WHATSMEOW" && a.status === "ACTIVE");

if (whatsapp) {
  const sent = await client.messages.messageSend({
    recipient: PHONE,
    text: "Hello from a specific account!",
    accountId: whatsapp.id,
  });
  console.log(`Sent from account ${sent.messagingAccountId}`);

  // Check the status a few seconds later
  await new Promise((resolve) => setTimeout(resolve, 5000));
  const latest = await client.messages.messageFindOne(sent.id);
  console.log(`Status now: ${latest.status}`);
}
