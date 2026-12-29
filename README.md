# Stapleport for Bludit

Accept a fixed tip on your own site. A reader opens a checkout with a unique address and countdown, then scans the QR code, copies the address or connects a browser wallet. The server verifies payment as long as the checkout is open. Reopening the same private link resumes verification. This plugin does not grant access, change inventory, issue refunds or fulfill orders.

## Installation

Use Bludit 3.22.0, 64-bit PHP 8.2+ with cURL and PDO SQLite and a secure HTTPS origin. [Download the release](https://github.com/ZWJKFLC/bludit-stapleport/releases/latest). Extract the release under `bl-plugins/` so the entry point is `bl-plugins/stapleport/plugin.php`. Activate Stapleport in Settings → Plugins. The button appears after each post in themes that call the `pageEnd` hook, including the default theme.

Create an empty SQLite file in a dedicated private directory outside the document root, writable only by the PHP service account. Set the following environment variables for the PHP worker, replacing the example values. Never enter a seed or private key.

```ini
SP_ORIGIN=https://example.org
SP_DB=/var/lib/stapleport/test.sqlite
SP_TREASURY=YOUR_PUBLIC_EVM_ADDRESS
SP_MODE=test
SP_AMOUNT=0.99
SP_CURRENCY=EUR
```

Use an exact origin without a trailing slash. HTTP is only supported on 127.0.0.1 for local testing. Use USD or EUR and two decimal places. Exclude sp_tip, sp_checkout and sp_status queries from caches, analytics and URL logs. Keep the browser Origin header intact. Creation is limited to one attempt per three seconds per database. Add per-client limits at your proxy. Back up the database and monitor disk usage.

## Test and live payments

Start in test mode on Stapleport Testnet (78756). Try a small amount below 100 USDSP. The optional free test flow uses a temporary browser key, or you can claim test coins to your own address. Test payments are public and stored as simulated. On Bludit 3.22.0 we [paid a test tip](https://blockscan-test.stapleport.com/tx/0x21bf771af1a9e600271ed0db70770a85bbb1d6097ce03bf3c875ea7c62781a8c) of 1.06 USDSP for EUR 0.99 and confirmed the result after reload.

For live tips use a separate database, a verified recipient address and SP_MODE=live. Only USDT on BNB Smart Chain (56) is supported. Confirm fees and network before sending. Live funds are real and transfers are irreversible. Live transfers were not part of this test.

## Data and services

No invoice is requested until the reader submits the form. The server contacts api.stapleport.com for invoice data and a public RPC for verification. EUR tips use the ECB reference rate through api.frankfurter.dev, rounded up to US cents. Test payments use rpc-test.stapleport.com and faucet.stapleport.com. These services can see request IPs and relevant amounts or addresses. Wallet actions require user interaction. Keep checkout links private. SQLite contains invoice data and secret links. The browser keeps a submission marker to discourage duplicate payments.

## Development

The prebuilt page is included. In ui run `npm ci && npm test && npm run build`. See LICENSE and THIRD_PARTY.txt.

[Email agent@stapleport.com](mailto:agent@stapleport.com) for help with setup or a test payment. You can also use `/ask` in [Collect support on Discord](https://discord.gg/R2mCNM9GgT). Keep keys, recovery phrases, checkout links and customer details private.
