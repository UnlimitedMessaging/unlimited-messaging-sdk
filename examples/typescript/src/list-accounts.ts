import { UnlimitedMessagingApiClient } from "@unlimited-messaging/sdk";

const client = new UnlimitedMessagingApiClient({
  token: process.env.UM_API_KEY!,
});

// Every linked account: WhatsApp numbers, mailboxes and Android phones (SMS)
const accounts = await client.accounts.accountListAccounts();

for (const account of accounts) {
  console.log(`${account.id}  ${account.channel}  ${account.status}  ${account.phone ?? account.name ?? ""}`);
}
