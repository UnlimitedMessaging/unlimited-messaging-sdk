import os
from unlimited_messaging import UnlimitedMessagingApi

client = UnlimitedMessagingApi(token=os.environ["UM_API_KEY"])

# Every linked account: WhatsApp numbers, mailboxes and Android phones (SMS)
accounts = client.accounts.account_list_accounts()

for account in accounts:
    print(f"{account.id}  {account.channel}  {account.status}  {account.phone or account.name or ''}")
