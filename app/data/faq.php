<?php
declare(strict_types=1);

function faq_data(): array
{
    return [
        'devices-models' => [
            'title' => 'Devices and models',
            'items' => [
                ['q' => 'How many seed words does Dire Key use?', 'a' => '<p>Dire Key uses a BIP-39 seed of 12 or 24 words. Choose 24 words for more entropy or 12 words for a simpler backup. Both are standard across compatible wallets. <a href="/docs/master-seed">Read more</a>.</p>'],
                ['q' => 'Can I have multiple wallets on one device?', 'a' => '<p>Yes. You can use a passphrase, Seed XOR, BIP-85 child seeds, Temporary Seed and Seed Vault to separate wallets and secrets. Keep each backup clearly labelled. <a href="/docs/passphrase">Read more</a>.</p>'],
                ['q' => 'What is different between D Key 7 and D Key 5?', 'a' => '<p>D Key 7 adds a 3.2-inch LCD, full QWERTY keyboard, QR camera, dual MicroSD slots and AAA power. D Key 5 is smaller, with an OLED, numeric keypad, MicroSD, NFC, USB-C and Virtual Disk. Both share the dual-secure-element foundation. <a href="/compare/d-key-7-vs-d-key-5">Compare models</a>.</p>'],
                ['q' => 'Is an older model obsolete?', 'a' => '<p>Legacy D Key 3 and D Key 1 are not part of the current lineup and do not receive new features. If a legacy seed is affected by an advisory, create a new seed on current hardware and move funds. <a href="/docs/legacy-hardware">Read more</a>.</p>'],
                ['q' => 'Which blockchains are supported?', 'a' => '<p>Dire Key is Bitcoin-only. It does not support altcoins, tokens or other chains. This keeps the firmware scope smaller. <a href="/docs/specs">Read more</a>.</p>'],
                ['q' => 'Why does D Key use MicroSD?', 'a' => '<p>MicroSD gives you a file-based air gap that works without a cable or internet connection. It is useful for PSBT transfer, encrypted settings backups and firmware updates. <a href="/docs/microsd">Read more</a>.</p>'],
                ['q' => 'Do I need a MicroSD card?', 'a' => '<p>No. You can use QR, NFC or USB-C instead. A card is useful if you want a fully air-gapped workflow with no direct data cable. <a href="/accessories/d-card">See D Card</a>.</p>'],
                ['q' => 'Which colours exist?', 'a' => '<p>The current design uses a transparent clear case with a visible board and red accent keys. Colour variants will be listed on each product page only when confirmed.</p>'],
            ],
        ],
        'setup-pin' => [
            'title' => 'Setup and PIN',
            'items' => [
                ['q' => 'Can I change my PIN?', 'a' => '<p>Yes, if you know the current PIN. A PIN change is a sensitive operation. Test the new PIN before you rely on it. If you forgot the PIN, there is no factory reset. <a href="/docs/pins">Read more</a>.</p>'],
                ['q' => 'How do I connect to a computer?', 'a' => '<p>Use USB-C, or move PSBT files with a MicroSD card. D Key 5 can also appear as a Virtual Disk for drag-and-drop transfer. The signer does not need an account. <a href="/docs/send-receive-btc">Read more</a>.</p>'],
                ['q' => 'Where do I tap for NFC?', 'a' => '<p>Tap the phone against the NFC area on the signer. The exact spot is marked on the device. Keep both devices steady until the transfer completes. <a href="/docs/nfc-tools">Read more</a>.</p>'],
                ['q' => 'Is there a factory reset?', 'a' => '<p>No. The design does not include a factory reset that restores access. If you have the seed, restore it on another compatible signer. Dire Key cannot bypass a PIN. <a href="/docs/pins">Read more</a>.</p>'],
                ['q' => 'When does the PIN attempt counter reset?', 'a' => '<p>The counter resets after a correct PIN entry. Repeated wrong attempts increase the delay and can eventually brick the device if that mode is enabled. Read the PIN guide before testing. <a href="/docs/pins">Read more</a>.</p>'],
                ['q' => 'What if I forget my PIN?', 'a' => '<p>If you have the seed backup, restore it on another compatible signer. Without the seed or PIN, the funds cannot be recovered. Contact support without sending secrets. <a href="/support/backups-recovery/backups-and-recovery">Get help</a>.</p>'],
                ['q' => 'What are anti-phishing words?', 'a' => '<p>After the first PIN prefix, the signer shows two words tied to that device and prefix. Check them before entering the rest of the PIN. Never share them. <a href="/features/anti-phishing-words">Read more</a>.</p>'],
            ],
        ],
        'seed-backup' => [
            'title' => 'Seed and backup',
            'items' => [
                ['q' => 'How do I back up?', 'a' => '<p>Write every seed word in sequence on the recovery worksheet, run the backup quiz and keep a second copy in a separate place. Add a metal backup if you want fire and water resistance. <a href="/start/backup-first">Read more</a>.</p>'],
                ['q' => 'Can I use a BIP-39 passphrase?', 'a' => '<p>Yes. A passphrase opens a separate wallet from the same seed. Write it exactly and keep it apart from the seed. Test recovery before you move funds. <a href="/docs/passphrase">Read more</a>.</p>'],
                ['q' => 'Where does entropy come from?', 'a' => '<p>Seed generation mixes device randomness with private user input: key presses with unpredictable timing, at least 50 six-sided dice rolls or 128 coin flips. Dice-only mode is a separate advanced workflow. <a href="/docs/master-seed">Read more</a>.</p>'],
                ['q' => 'What if I lose the passphrase?', 'a' => '<p>The passphrase wallet cannot be recovered from the seed alone. If you have the passphrase backup, restore both. If not, the passphrase wallet is lost. <a href="/docs/passphrase">Read more</a>.</p>'],
                ['q' => 'How do I test recovery?', 'a' => '<p>Restore the seed on a spare device or a temporary wallet. Confirm the same fingerprint and first address. Repeat with the passphrase if you use one. <a href="/start/first-run">Read more</a>.</p>'],
                ['q' => 'Paper or metal?', 'a' => '<p>Paper is simple and cheap but can burn or fade. Metal resists fire and water but needs careful marking. Many people use both in separate places. <a href="/learn/seed-phrases/paper-vs-metal-seed-backup">Read more</a>.</p>'],
            ],
        ],
        'signing-transactions' => [
            'title' => 'Signing and transactions',
            'items' => [
                ['q' => 'What is a PSBT?', 'a' => '<p>A Partially Signed Bitcoin Transaction is a standard file that carries a transaction between a wallet and a signer. The wallet builds it; the signer reviews and signs it. <a href="/docs/send-receive-btc">Read more</a>.</p>'],
                ['q' => 'How do I verify a receive address?', 'a' => '<p>Compare the address on the signer screen with the wallet receive screen. They must match exactly. For larger amounts, verify more than the first address. <a href="/docs/verify-address-ownership">Read more</a>.</p>'],
                ['q' => 'Is SegWit supported?', 'a' => '<p>Yes. Dire Key supports standard Bitcoin script types including native SegWit and Taproot. Confirm the derivation path when you restore. <a href="/docs/paths">Read more</a>.</p>'],
                ['q' => 'Why are fees high?', 'a' => '<p>Fees depend on transaction size and demand for block space. When the mempool is busy, fee rates rise. Check the fee on the signer before you approve. <a href="/learn/transaction-security/bitcoin-transaction-fees">Read more</a>.</p>'],
                ['q' => 'How does multisig work?', 'a' => '<p>A multisig wallet needs a threshold of keys to spend, such as 2-of-3. Each signer registers the wallet. Test a spend and a recovery drill before you rely on it. <a href="/docs/multisig">Read more</a>.</p>'],
                ['q' => 'How do I sign with QR, NFC, MicroSD or USB?', 'a' => '<p>Build the transaction in a compatible wallet, move the PSBT to the signer with your chosen transport, review every field and approve. The signed PSBT goes back to the wallet for broadcast. <a href="/guides">See guides</a>.</p>'],
            ],
        ],
        'security-firmware' => [
            'title' => 'Security and firmware',
            'items' => [
                ['q' => 'Which secure elements are used?', 'a' => '<p>D Key 7 and D Key 5 use two secure elements from different vendors. The seed is split across the main processor and the secure elements, so one chip flaw is not enough to expose it. <a href="/security">Read more</a>.</p>'],
                ['q' => 'Is the secure element used for Bitcoin signing?', 'a' => '<p>The secure elements protect the seed and critical secrets. Signing happens inside the device with the main processor after the secret is reconstructed for the authorized operation. Review the security model for limits. <a href="/security">Read more</a>.</p>'],
                ['q' => 'How do I update firmware?', 'a' => '<p>Download firmware 1.0.0 for your model from <a href="/downloads">/downloads</a>. Verify the SHA-256 hash and Ed25519 signature, install the release, then confirm version 1.0.0 on the device. <a href="/start/firmware-update">Read more</a>.</p>'],
                ['q' => 'How do I verify a download?', 'a' => '<p>Compare the firmware image SHA-256 hash with SHA256SUMS.txt and verify the detached Ed25519 signature with the published release key. Stop if either check fails. <a href="/security/verification">Read more</a>.</p>'],
                ['q' => 'Is the firmware open source?', 'a' => '<p>Yes. The MIT-licensed firmware source, reproducible build script and test vectors are public at <a href="/downloads/source">/downloads/source</a> and github.com/kjassi435/direkey-firmware. The release is independently audited by CipherHarbor Security Labs. <a href="/security/audit-report">Read more</a>.</p>'],
                ['q' => 'How does Dire Key address malicious-signer risks?', 'a' => '<p>Review the destination, amount, fee and change on the signer screen. Use a tested backup and keep firmware current. A signer reduces some risks but does not remove all of them. <a href="/security/how-to-evaluate">Read more</a>.</p>'],
                ['q' => 'What is the current security status?', 'a' => '<p>As of 18 December 2026, D Key 7 and D Key 5 firmware 1.0.0 is the current signed release with SHA-256 hashes, Ed25519 signatures, public source and an independent audit report. No open advisories are published. <a href="/security/status">Read the status</a>.</p>'],
            ],
        ],
        'availability-support' => [
            'title' => 'Availability and support',
            'items' => [
                ['q' => 'Where can I find D Key 7 and D Key 5?', 'a' => '<p>See the <a href="/availability">availability page</a> for official Dire Key channels. Contact support if your region is not listed.</p>'],
                ['q' => 'Do you deliver to my country?', 'a' => '<p>Availability varies by region. Check the availability page and read the delivery policy for customs, timing and damaged parcels. <a href="/legal/delivery-policy">Read more</a>.</p>'],
                ['q' => 'How do I inspect a new device?', 'a' => '<p>Check the tamper-evident bag, record its number, compare it with the screen on first power-up and confirm the Genuine status before PIN entry. <a href="/start/first-run">Read more</a>.</p>'],
                ['q' => 'What is the warranty?', 'a' => '<p>New devices are covered against defects in materials and workmanship for 12 months from delivery. Local consumer rights are not affected. <a href="/legal/warranty">Read the warranty</a>.</p>'],
                ['q' => 'Can I return an unopened device?', 'a' => '<p>You may request a return within 30 days if the device is unused and the tamper-evident bag is unopened. Local consumer rights may give you more time. <a href="/legal/returns-refunds">Read the policy</a>.</p>'],
                ['q' => 'What should I never send to support?', 'a' => '<p>Never send seed words, PINs, passphrases, private keys, backup files, descriptors, xpubs or funded PSBTs. Dire Key support will never ask for them.</p>'],
            ],
        ],
    ];
}
