<?php
declare(strict_types=1);

function guide_categories(): array
{
    return [
        'getting-started' => 'Getting started',
        'setup' => 'Device setup',
        'using-dire-key' => 'Signing',
        'advanced' => 'Advanced',
    ];
}

function dk_guide(string $title, string $category, string $summary, string $outcome, string $time, string $difficulty, array $prereqs, array $steps, array $trouble, array $next): array
{
    return compact('title', 'category', 'summary', 'outcome', 'time', 'difficulty', 'prereqs', 'steps', 'trouble', 'next');
}

function guides_data(): array
{
    $all = [
        'getting-started/bitcoin-self-custody-guide' => dk_guide(
            'Get started with Bitcoin self-custody',
            'getting-started',
            'A complete first path from understanding keys to holding a tested wallet with a small amount.',
            'A tested self-custody setup: a signer, a private seed backup, a watch-only wallet and one confirmed test transaction.',
            '60–90 minutes',
            'Beginner',
            ['A D Key 7 or D Key 5', 'A compatible phone or computer', 'A private workspace', 'A small amount of Bitcoin for testing'],
            [
                ['Learn the three parts', 'A signer holds keys, wallet software builds transactions, and the seed backs up the keys. Write one sentence about each in your own words.', 'You can explain the difference.'],
                ['Inspect and set up the device', 'Check the bag, match the screen number, set a PIN and update firmware before creating a seed.', 'The device is genuine and on the recommended release.'],
                ['Create and back up a seed', 'Generate a seed with private entropy. Write every word, run the quiz and store the backup privately.', 'The backup quiz passes.'],
                ['Pair a wallet', 'Install a compatible wallet from its official site. Import a watch-only descriptor. Compare the first address on both screens.', 'Both screens show the same address.'],
                ['Test a receive and spend', 'Receive a small amount, then build a spend, review it on the signer and broadcast.', 'The test transaction confirms.'],
                ['Run a recovery drill', 'Restore the seed on a spare device or temporary wallet. Confirm the same addresses.', 'Recovery works without the original device.'],
            ],
            [
                ['The wallet asks for a seed', 'Stop. A watch-only wallet only needs a descriptor or xpub. Do not type the seed into software.'],
                ['The address does not match', 'Do not send funds. Check the derivation path, account and script type. Re-import the descriptor.'],
                ['The backup quiz fails', 'Do not erase anything. Re-read the words from the device and check the sequence.'],
            ],
            ['/start/backup-first', '/wallet', '/security/verification']
        ),
        'setup/d-key-7-setup' => dk_guide(
            'Set up your D Key 7',
            'setup',
            'Set up the flagship signer with the LCD, full keyboard and QR camera.',
            'A D Key 7 with a PIN, verified firmware, a backed-up seed and a tested recovery.',
            '30–45 minutes',
            'Beginner',
            ['A D Key 7', 'One AAA battery or USB-C power', 'A private workspace'],
            [
                ['Inspect the bag', 'Check the tamper-evident bag, record the number and open it only if intact.', 'The bag is intact and the number is recorded.'],
                ['Power on and check Genuine', 'Insert the battery. Compare the screen number with the bag. Check Genuine before PIN entry.', 'The numbers match and the device is genuine.'],
                ['Set PIN and anti-phishing words', 'Type the first PIN prefix, read the two words and memorise them. Finish the PIN.', 'You recognise the word pair.'],
                ['Check firmware status', 'Stop at the main menu. Check the security status page; no public firmware download is available yet. Install any signed release that is published and confirm the version.', 'You know the device version and whether an update is available.'],
                ['Create and back up a seed', 'Generate a seed with private entropy. Write it down, pass the quiz and test recovery.', 'The backup is tested.'],
            ],
            [
                ['The QR code will not scan', 'Increase screen brightness, flatten the phone and keep the code inside the guide. Try MicroSD if needed.'],
                ['The keyboard types the wrong character', 'Check the layout and use the backspace key. Confirm each word on the LCD before you continue.'],
                ['The battery is low', 'Replace the AAA battery or connect USB-C power. Do not update firmware on a low battery.'],
            ],
            ['/d-key-7', '/start/first-run', '/guides/using-dire-key/qr-signing']
        ),
        'setup/d-key-5-setup' => dk_guide(
            'Set up your D Key 5',
            'setup',
            'Set up the compact signer with the OLED, numeric keypad, MicroSD, NFC and USB-C.',
            'A D Key 5 with a PIN, verified firmware, a backed-up seed and a tested recovery.',
            '30–45 minutes',
            'Beginner',
            ['A D Key 5', 'USB-C power (power-only adapter for an air gap)', 'A private workspace'],
            [
                ['Inspect the bag', 'Check the tamper-evident bag, record the number and open it only if intact.', 'The bag is intact and the number is recorded.'],
                ['Power on and check Genuine', 'Connect power-only USB. Compare the screen number with the bag. Check Genuine before PIN entry.', 'The numbers match and the device is genuine.'],
                ['Set PIN and anti-phishing words', 'Type the first PIN prefix, read the two words and memorise them. Finish the PIN.', 'You recognise the word pair.'],
                ['Check firmware status', 'Stop at the main menu. Check the security status page; no public firmware download is available yet. Install any signed release that is published and confirm the version.', 'You know the device version and whether an update is available.'],
                ['Create and back up a seed', 'Generate a seed with private entropy. Write it down, pass the quiz and test recovery.', 'The backup is tested.'],
            ],
            [
                ['The keypad does not respond', 'Check that the device is powered and not in a locked state. Use short presses and confirm each digit on the OLED.'],
                ['The card is not detected', 'Use a FAT32 card of 32 GB or less. Reinsert it and check the format.'],
                ['NFC does not connect', 'Check that the phone supports NFC and the wallet supports NFC PSBT transfer. Keep the devices steady.'],
            ],
            ['/d-key-5', '/start/first-run', '/guides/using-dire-key/microsd-signing']
        ),
        'wallets/dire-key-sparrow-wallet-setup' => dk_guide(
            'Pair Dire Key with Sparrow Wallet',
            'wallets',
            'Set up a watch-only Sparrow wallet, verify the first address and sign a small test transaction.',
            'A Sparrow wallet that watches your Dire Key and can build PSBTs for it to sign.',
            '30–40 minutes',
            'Beginner',
            ['A set-up Dire Key', 'A desktop computer', 'Sparrow Wallet from the official site', 'A small test amount'],
            [
                ['Install Sparrow', 'Download from sparrowwallet.com. Verify the release if the project publishes a signature.', 'Sparrow opens and shows the current version.'],
                ['Connect a server or node', 'Choose a public server, a private Electrum server or your own Bitcoin node.', 'Sparrow shows a connected status.'],
                ['Import the watch-only wallet', 'Export the descriptor or xpub from your Dire Key. Import it into Sparrow. Never type the seed.', 'Sparrow shows the wallet.'],
                ['Verify the first address', 'Compare the first receive address in Sparrow with the address shown on the signer.', 'Both addresses match exactly.'],
                ['Sign a test spend', 'Create a small transaction, export the PSBT, sign on the device and broadcast from Sparrow.', 'The transaction confirms.'],
            ],
            [
                ['Sparrow shows a different address', 'Check the script type and derivation path. Re-export the descriptor from the signer.'],
                ['The PSBT will not parse', 'Confirm the file is a PSBT and that the signer firmware supports the format. Try QR or MicroSD.'],
                ['The transaction will not broadcast', 'Check the fee, the server connection and whether the inputs are confirmed.'],
            ],
            ['/wallet/sparrow', '/guides/using-dire-key/microsd-signing', '/start/backup-first']
        ),
        'advanced/dire-key-multisig-setup' => dk_guide(
            'Build a 2-of-3 multisig vault',
            'advanced',
            'Create a 2-of-3 multisig wallet with three signers, register it on each device and test a spend.',
            'A registered 2-of-3 multisig wallet with a tested spend and a written recovery plan.',
            '90–120 minutes',
            'Advanced',
            ['Three signers or keys (for example, two Dire Keys and one backup signer)', 'A compatible multisig coordinator', 'Three separate backup locations', 'A small test amount'],
            [
                ['Plan the keys', 'Decide who holds each key and where each backup lives. Keep them in separate places.', 'You have a written key map.'],
                ['Create the wallet', 'Use Sparrow, Specter or another coordinator to collect xpubs or descriptors from each signer.', 'The coordinator shows a 2-of-3 wallet.'],
                ['Register each signer', 'Export the multisig registration file and import it on every signer. Confirm the wallet fingerprint.', 'Every signer recognises the wallet.'],
                ['Verify the first address', 'Compare the first receive address on the coordinator and on each signer.', 'All screens match.'],
                ['Test a spend', 'Build a small PSBT, sign with two keys and broadcast.', 'The test transaction confirms.'],
                ['Test recovery', 'Restore the wallet from the descriptor and two backups on a spare setup. Confirm the addresses.', 'Recovery works with the planned keys.'],
            ],
            [
                ['A signer does not recognise the wallet', 'Re-import the registration file and check the wallet fingerprint.'],
                ['The coordinator will not accept a signature', 'Confirm the PSBT matches the registered wallet and that the signer used the right key.'],
                ['One key is unavailable', 'Use the other two keys. If two keys are unavailable, stop and review the recovery plan.'],
            ],
            ['/docs/multisig', '/docs/airgap-multisig', '/docs/dire-key-cosigning']
        ),
        'using-dire-key/qr-signing' => dk_guide(
            'Sign with QR on D Key 7',
            'using-dire-key',
            'Use the D Key 7 camera to scan a PSBT, review it on the LCD and return the signed transaction.',
            'A signed transaction returned to the wallet by QR, with every field checked on the signer.',
            '10–15 minutes',
            'Beginner',
            ['A D Key 7', 'A compatible wallet that shows animated QR or BBQr'],
            [
                ['Build the transaction', 'Create a small payment in the wallet. Check the destination, amount, fee and change.', 'The wallet shows a QR code.'],
                ['Open the scanner', 'On D Key 7, choose the QR scan option for a PSBT.', 'The camera is ready.'],
                ['Scan and review', 'Frame the QR code. Read the destination, amount, fee and change on the LCD.', 'The parsed transaction matches the wallet.'],
                ['Sign and return', 'Approve the transaction. Show the signed QR to the wallet.', 'The wallet accepts the signed PSBT.'],
                ['Broadcast', 'Broadcast from the wallet and confirm the transaction ID.', 'The transaction appears in the mempool.'],
            ],
            [
                ['The scanner will not read the code', 'Increase brightness, reduce glare and hold the phone flat. Try a different QR density in the wallet.'],
                ['The parsed amount is wrong', 'Stop. Do not sign. Rebuild the transaction and check the wallet.'],
                ['The wallet rejects the signed QR', 'Confirm the wallet supports the same QR format and that the signed frames were fully scanned.'],
            ],
            ['/features/nfc-push-tx', '/docs/qr-scanner', '/start']
        ),
        'using-dire-key/nfc-signing' => dk_guide(
            'Sign with NFC',
            'using-dire-key',
            'Use NFC to pass a PSBT between a compatible phone wallet and a Dire Key, then broadcast from the phone.',
            'A signed transaction returned to the phone by NFC, with the signer offline.',
            '10–15 minutes',
            'Beginner',
            ['A D Key 7 or D Key 5', 'A phone with NFC', 'Compatible wallet'],
            [
                ['Check compatibility', 'Confirm that the phone and wallet support NFC PSBT transfer.', 'The wallet shows an NFC option.'],
                ['Build the transaction', 'Create a small payment in the phone wallet.', 'The wallet is ready to send the PSBT.'],
                ['Tap and review', 'Hold the phone to the signer. Read the destination, amount, fee and change on the signer screen.', 'The parsed transaction matches.'],
                ['Sign and return', 'Approve on the signer and tap again to return the signed PSBT.', 'The phone receives the signed transaction.'],
                ['Broadcast', 'Broadcast from the phone wallet and confirm the transaction ID.', 'The transaction appears in the mempool.'],
            ],
            [
                ['The phone does not detect the signer', 'Remove the case, hold the devices steady and check that NFC is enabled.'],
                ['The transfer stops midway', 'Keep the devices together until the signer confirms. Try again with a smaller transaction.'],
                ['The signer shows a different address', 'Stop. Do not sign. Rebuild the transaction in the wallet.'],
            ],
            ['/features/nfc-push-tx', '/docs/nfc-tools', '/start']
        ),
        'using-dire-key/microsd-signing' => dk_guide(
            'Sign with MicroSD',
            'using-dire-key',
            'Use a MicroSD card to move a PSBT between a wallet and an offline Dire Key.',
            'A signed transaction returned by MicroSD, with a clean air-gap routine.',
            '15–20 minutes',
            'Beginner',
            ['A D Key 7 or D Key 5', 'A tested FAT32 MicroSD card (32 GB or less)', 'A compatible wallet'],
            [
                ['Label the card', 'Mark it as incoming or outgoing so you do not mix files.', 'The card is labelled.'],
                ['Build and save the PSBT', 'Create a small payment in the wallet and save the PSBT to the card.', 'The card contains the unsigned PSBT.'],
                ['Load on the signer', 'Insert the card and open the PSBT. Review the destination, amount, fee and change.', 'The parsed transaction matches.'],
                ['Sign and save', 'Approve and save the signed PSBT back to the card.', 'The card contains the signed PSBT.'],
                ['Broadcast', 'Move the card to the wallet computer, load the signed PSBT and broadcast.', 'The transaction confirms.'],
            ],
            [
                ['The signer does not see the file', 'Check FAT32, capacity and the folder path. Reinsert the card.'],
                ['The file is not a valid PSBT', 'Re-export from the wallet. Do not rename the file extension.'],
                ['The change address looks wrong', 'Stop. Do not sign. Rebuild the transaction and check the wallet settings.'],
            ],
            ['/docs/microsd', '/accessories/d-card', '/start']
        ),
        'wallets/secure-trezor-with-dire-key' => dk_guide(
            'Use Dire Key as an offline seed source for Trezor',
            'wallets',
            'Generate a seed on Dire Key and use it in a Trezor workflow, while understanding the limits of the other device.',
            'A Trezor wallet restored from a seed generated offline on Dire Key, with a tested backup.',
            '30–45 minutes',
            'Advanced',
            ['A Dire Key', 'A Trezor device', 'Trezor Suite from the official site', 'A private workspace'],
            [
                ['Generate the seed on Dire Key', 'Create a fresh seed with private entropy. Write it down and test recovery.', 'The Dire Key backup is tested.'],
                ['Restore on Trezor', 'Use the Trezor restore flow. Enter the words on the Trezor device, not on the computer.', 'Trezor shows the restored wallet.'],
                ['Verify the first address', 'Compare the first address on Trezor and on Dire Key.', 'Both addresses match.'],
                ['Test a small transaction', 'Receive a small amount and sign a spend with Trezor.', 'The test transaction confirms.'],
            ],
            [
                ['The addresses do not match', 'Check the derivation path and passphrase on both devices.'],
                ['Trezor asks for a firmware update', 'Install only from Trezor Suite and verify the version.'],
                ['You need to recover', 'Use the Dire Key backup. Test recovery on a spare device before you rely on it.'],
            ],
            ['/docs/migrate-wallet', '/start/backup-first', '/wallet']
        ),
        'wallets/secure-seedsigner-with-dire-key' => dk_guide(
            'Use Dire Key as an offline seed source for SeedSigner',
            'wallets',
            'Generate a seed on Dire Key and load it into a SeedSigner workflow with clear limits.',
            'A SeedSigner setup that uses a seed generated and backed up on Dire Key.',
            '30–45 minutes',
            'Advanced',
            ['A Dire Key', 'A SeedSigner device', 'A compatible wallet', 'A private workspace'],
            [
                ['Generate and back up on Dire Key', 'Create a fresh seed with private entropy. Write it down and test recovery.', 'The backup is tested.'],
                ['Load the seed into SeedSigner', 'Use the SeedSigner import flow. Enter words on the device, not on a website.', 'SeedSigner shows the wallet.'],
                ['Verify the first address', 'Compare the first address on SeedSigner and Dire Key.', 'Both addresses match.'],
                ['Test a small spend', 'Build a PSBT, sign with SeedSigner and broadcast.', 'The test transaction confirms.'],
            ],
            [
                ['SeedSigner rejects a word', 'Check the word sequence and spelling. Use the BIP-39 word list.'],
                ['The address differs', 'Check the derivation path and script type.'],
                ['You lose the SeedSigner', 'Recover from the Dire Key backup on a spare device.'],
            ],
            ['/docs/migrate-wallet', '/start/backup-first', '/wallet']
        ),
        'wallets/secure-keystone-with-dire-key' => dk_guide(
            'Use Dire Key as an offline seed source for Keystone',
            'wallets',
            'Generate a seed on Dire Key and use it in a Keystone workflow with a tested backup.',
            'A Keystone wallet restored from a seed generated offline on Dire Key.',
            '30–45 minutes',
            'Advanced',
            ['A Dire Key', 'A Keystone device', 'A compatible wallet', 'A private workspace'],
            [
                ['Generate and back up on Dire Key', 'Create a fresh seed with private entropy. Write it down and test recovery.', 'The backup is tested.'],
                ['Restore on Keystone', 'Use the Keystone restore flow. Enter words on the device.', 'Keystone shows the wallet.'],
                ['Verify the first address', 'Compare the first address on both devices.', 'Both addresses match.'],
                ['Test a small spend', 'Build a PSBT, sign with Keystone and broadcast.', 'The test transaction confirms.'],
            ],
            [
                ['The addresses differ', 'Check the derivation path and passphrase.'],
                ['Keystone asks for a firmware update', 'Install only from the official Keystone source.'],
                ['You need to recover', 'Use the Dire Key backup and test on a spare device.'],
            ],
            ['/docs/migrate-wallet', '/start/backup-first', '/wallet']
        ),
        'wallets/secure-ledger-with-dire-key' => dk_guide(
            'Use Dire Key as an offline seed source for Ledger',
            'wallets',
            'Generate a seed on Dire Key and restore it on a Ledger device, while understanding the app and firmware limits.',
            'A Ledger wallet restored from a seed generated offline on Dire Key.',
            '30–45 minutes',
            'Advanced',
            ['A Dire Key', 'A Ledger device', 'Ledger Wallet app from the official source', 'A private workspace'],
            [
                ['Generate and back up on Dire Key', 'Create a fresh seed with private entropy. Write it down and test recovery.', 'The backup is tested.'],
                ['Restore on Ledger', 'Use the Ledger restore flow. Enter words on the device, not in the app.', 'Ledger shows the wallet.'],
                ['Verify the first address', 'Compare the first address on Ledger and Dire Key.', 'Both addresses match.'],
                ['Test a small spend', 'Receive a small amount and sign a spend with Ledger.', 'The test transaction confirms.'],
            ],
            [
                ['The app asks for a seed', 'Stop. The app should never ask for the seed. Enter words only on the device.'],
                ['The addresses differ', 'Check the derivation path and passphrase.'],
                ['A firmware update is required', 'Use only the official Ledger app and verify the version.'],
            ],
            ['/docs/migrate-wallet', '/start/backup-first', '/wallet']
        ),
        'wallets/secure-tangem-with-dire-key' => dk_guide(
            'Use Dire Key as an offline seed source for Tangem',
            'wallets',
            'Generate a seed on Dire Key and use it with a Tangem card workflow where supported.',
            'A Tangem setup that uses a seed generated and backed up on Dire Key, with clear limits.',
            '30–45 minutes',
            'Advanced',
            ['A Dire Key', 'A Tangem card', 'The Tangem app from the official source', 'A private workspace'],
            [
                ['Generate and back up on Dire Key', 'Create a fresh seed with private entropy. Write it down and test recovery.', 'The backup is tested.'],
                ['Import into Tangem', 'Use the Tangem app import flow where supported. Enter words only in the app flow you trust.', 'Tangem shows the wallet.'],
                ['Verify the first address', 'Compare the first address on Tangem and Dire Key.', 'Both addresses match.'],
                ['Test a small spend', 'Receive a small amount and sign a spend with Tangem.', 'The test transaction confirms.'],
            ],
            [
                ['Tangem does not offer the import flow', 'Check the current app version and card model. Do not use an unsupported workaround.'],
                ['The addresses differ', 'Check the derivation path and passphrase.'],
                ['You lose the card', 'Use the Dire Key backup and test recovery on a spare device.'],
            ],
            ['/docs/migrate-wallet', '/start/backup-first', '/start']
        ),
    ];
    $allowed = [
        'setup/d-key-7-setup', 'setup/d-key-5-setup',
        'using-dire-key/qr-signing', 'using-dire-key/nfc-signing', 'using-dire-key/microsd-signing',
    ];
    return array_intersect_key($all, array_flip($allowed));
}
