<?php
declare(strict_types=1);

function docs_groups(): array
{
    return [
        'Getting started' => ['quick', 'd-key-7-quick', 'beginner', 'ultra-quick', 'middle-ground', 'paranoid', 'pins', 'master-seed', 'ready-to-sign', 'send-receive-btc'],
        'General' => ['upgrade', 'settings', 'address-explorer', 'verify-address-ownership', 'qr-scanner', 'backups', 'nfc-tools', 'secure_notes', 'multisig', 'airgap-multisig'],
        'Seed management' => ['passphrase', 'temporary-seeds', 'seedxor', 'codex32', 'bip85', 'physical-notes'],
        'Advanced' => ['advanced', 'paths', 'clone-dire-key', 'migrate-wallet', 'message-signing', 'bip322', 'bip85-passwords', 'verifying-dice-roll-math', 'microsd-2fa', 'key-teleport'],
        'Spending policies' => ['dire-key-cosigning', 'hsm', 'hsm/users', 'hsm/rules', 'hsm/local-codes', 'hsm/security', 'hsm/protocol'],
        'References' => ['specs', 'hardware', 'menu-tree', 'microsd', 'glossary', 'version-history', 'trouble', 'd-key-5', 'd-key-7', 'legacy-hardware', 'advanced-topics'],
        'Feature guides' => ['feature-guides'],
    ];
}

function dk_doc(string $title, string $group, string $summary, array $points, array $steps, string $warning, array $related = [], string $applies = 'D Key 7, D Key 5'): array
{
    return compact('title', 'group', 'summary', 'points', 'steps', 'warning', 'related', 'applies');
}

function docs_data_a(): array
{
    return [
        'quick' => dk_doc('Quickstart', 'Getting started', 'Go from an unopened box to a tested wallet in one pass. Stop at the main menu to update firmware before you create or restore a seed.', [
            'Inspect the bag, match the bag number with the screen and check the Genuine status before PIN entry.',
            'Update to the recommended release before seed generation. Verify the hash and signature first.',
            'Create a seed with your own entropy, write it down, run the backup quiz and test recovery.',
        ], [
            ['Power on and inspect', 'Insert a battery or connect power-only USB. Check the bag number and the Genuine status.'],
            ['Set a PIN', 'Choose a PIN you can remember. Memorise the two anti-phishing words shown after the first prefix.'],
            ['Update firmware', 'Stop at the main menu. Download signed firmware 1.0.0 from /downloads, verify the SHA-256 hash and Ed25519 signature, install it and confirm version 1.0.0.'],
            ['Create and back up a seed', 'Generate a new seed with private user entropy. Write every word, run the quiz and test recovery before you add funds.'],
        ], 'Do not create, import or restore a seed before you update firmware. If the bag number and screen number do not match, stop and contact support.', ['beginner', 'master-seed', 'upgrade']),
        'd-key-7-quick' => dk_doc('D Key 7 quickstart', 'Getting started', 'Set up D Key 7 with the LCD, full keyboard and QR camera. This page covers the model-specific steps.', [
            'Use the full keyboard for long passphrases and labels. Check each character on the LCD before you confirm.',
            'The QR camera reads PSBTs from a compatible wallet. Review the parsed amount, destination and fee on the LCD.',
            'D Key 7 runs from one AAA battery or USB-C power. Use a battery for a fully air-gapped setup.',
        ], [
            ['Inspect and power on', 'Check the bag, match the number on the LCD and confirm Genuine before PIN entry.'],
            ['Set PIN and words', 'Type the first PIN prefix, read the two words and memorise them. Finish the PIN.'],
            ['Install signed firmware and create seed', 'Download signed firmware 1.0.0 from /downloads, verify the SHA-256 hash and Ed25519 signature, install it and confirm version 1.0.0, then generate a seed with private entropy.'],
            ['Pair a wallet', 'Export the watch-only descriptor. Test a small receive and spend with QR or MicroSD.'],
        ], 'The QR camera does not connect the signer to the internet. It only reads frames from a screen or paper. Review every field on the LCD before signing.', ['quick', 'qr-scanner', 'd-key-7'], 'D Key 7'),
        'beginner' => dk_doc('Beginner guide', 'Getting started', 'A plain-language path through the first week with a Dire Key. Learn the words, the risks and the next safe step.', [
            'A signer holds keys and signs. The connected wallet builds transactions and broadcasts them.',
            'A seed is the backup of your keys. A passphrase is a separate secret that opens a separate wallet.',
            'A test amount is how you prove the whole flow before you trust it with savings.',
        ], [
            ['Learn the three parts', 'Understand the signer, the wallet and the seed before you touch funds.'],
            ['Complete the first run', 'Inspect, set a PIN, update firmware, create a seed and write the backup.'],
            ['Pair a wallet', 'Choose one compatible wallet and import a watch-only descriptor.'],
            ['Test and repeat', 'Send a small amount, sign a spend and restore the seed on a spare device.'],
        ], 'Never share your seed, PIN or passphrase with anyone. No support agent, website or wallet needs them.', ['quick', 'master-seed', 'quick']),
        'ultra-quick' => dk_doc('Ultra-quick setup', 'Getting started', 'A short checklist for experienced users who already know the workflow. It skips explanations, not safety checks.', [
            'Verify the bag, the screen number and the Genuine status before PIN entry.',
            'Install only a verified release. Confirm the version on the device after reboot.',
            'Create a fresh seed with private entropy. Write it down and test recovery before funds move.',
        ], [
            ['Inspect and set PIN', 'Check the bag, match the number and set a two-part PIN. Memorise the anti-phishing words.'],
            ['Update firmware', 'Verify the hash and signature, install the release and confirm the version.'],
            ['Create and back up', 'Generate a seed, write it down, pass the quiz and run a recovery drill.'],
            ['Pair and test', 'Import a watch-only descriptor, receive a small amount and sign a test spend.'],
        ], 'This page is short on purpose. Do not skip the recovery drill. A backup you have not tested is only a hope.', ['quick', 'backup-first', 'ready-to-sign']),
        'middle-ground' => dk_doc('Middle-ground setup', 'Getting started', 'A balanced setup for everyday use: strong backup, one compatible wallet and a small test amount before you scale.', [
            'Use a 24-word seed, a clear written backup and a second durable copy in a separate place.',
            'Pair one desktop or mobile wallet. Add a second wallet only after the first flow works.',
            'Keep the signer offline. Use QR, MicroSD, NFC or USB only when you are signing.',
        ], [
            ['Run the first-run checklist', 'Complete inspection, PIN, firmware, seed and backup.'],
            ['Add a durable copy', 'Move the seed to a metal plate or a second private location. Keep the passphrase separate.'],
            ['Pair one wallet', 'Use Sparrow, Nunchuk or another tested wallet. Verify the first address on both screens.'],
            ['Test and document', 'Send a small amount, sign a spend and write down the recovery steps for your future self.'],
        ], 'Do not add multisig, Trick PINs or a passphrase until the basic backup and recovery drill are solid.', ['beginner', 'backups', 'passphrase']),
        'paranoid' => dk_doc('Paranoid setup', 'Getting started', 'A higher-effort setup for larger balances: separate locations, a passphrase, a recovery drill and a written threat model.', [
            'Assume a phone or computer can be compromised. Keep keys and passphrases off every networked device.',
            'Use separate backups in separate places. Test recovery from each copy.',
            'A threat model names who might attack you and what they could reach. Write it down.',
        ], [
            ['Write the threat model', 'List the people, devices and places that could expose your seed or passphrase.'],
            ['Create a fresh seed and passphrase', 'Generate on the device, write the seed, write the passphrase separately and test both.'],
            ['Split locations', 'Keep the device, seed backup, passphrase backup and metal copy apart.'],
            ['Run a full recovery drill', 'Restore on a spare device. Confirm addresses and balances. Repeat with the passphrase wallet.'],
        ], 'A passphrase can permanently lock you out if you lose it or mistype it. Test the exact passphrase before you move funds.', ['passphrase', 'backups', 'seedxor']),
        'pins' => dk_doc('PINs and Trick PINs', 'Getting started', 'Set a strong PIN, learn the anti-phishing words and decide whether optional coercion tools fit your threat model.', [
            'A PIN is split into two parts. The first part shows two anti-phishing words; the second unlocks the device.',
            'Trick PINs are optional. They can open a decoy wallet, start a delay or permanently disable the device.',
            'Test destructive modes on a spare device or a test seed, never on your main device.',
        ], [
            ['Choose a PIN', 'Pick a PIN you can remember and enter it in two parts. Do not reuse a bank or phone PIN.'],
            ['Memorise the words', 'Read the two words after the first prefix. Keep them private and check them every time.'],
            ['Review Trick PIN modes', 'Learn Duress PIN, Countdown to Brick, Brick Me PIN and Login Countdown before you set any of them.'],
            ['Test on a spare device', 'Run the full flow on a test device or test seed. Record what each PIN does, apart from the seed.'],
        ], 'Trick PINs can permanently destroy access. They are not a substitute for a tested backup. If you forget your PIN, there is no factory reset.', ['anti-phishing-words', 'trick-pins', 'backups']),
        'master-seed' => dk_doc('Master seed', 'Getting started', 'Create a BIP-39 seed on the device with your own entropy. Learn what the words mean and how to back them up.', [
            'The seed is the master secret for your wallet. Anyone who has it can control the funds.',
            'User entropy is required: key presses with unpredictable timing, dice rolls or coin flips.',
            'A 24-word seed has more entropy than a 12-word seed. Choose based on your backup plan.',
        ], [
            ['Start seed generation', 'Open the seed menu and choose a new 12- or 24-word seed.'],
            ['Add private entropy', 'Use unpredictable key presses, dice rolls or coin flips. Do not use a seed from a website or photo.'],
            ['Write the words', 'Write every word in sequence. Check each word twice and run the backup quiz.'],
            ['Test recovery', 'Restore the seed on a spare device or temporary wallet and confirm the same addresses.'],
        ], 'Never type a seed into a website, chat, email or support form. Do not photograph it or save it in cloud notes.', ['backups', 'passphrase', 'verifying-dice-roll-math']),
        'ready-to-sign' => dk_doc('Ready to sign', 'Getting started', 'Confirm the device, wallet and backup are ready before you sign a real transaction.', [
            'The wallet must show the same first address as the signer.',
            'The signer must show the destination, amount, fee and change address before you approve.',
            'A small test spend proves the flow. Do not skip it.',
        ], [
            ['Check the firmware', 'Confirm the recommended version and the Genuine status.'],
            ['Check the wallet', 'Confirm the watch-only wallet matches the signer fingerprint and first address.'],
            ['Build a small spend', 'Create a transaction in the wallet. Keep the amount small.'],
            ['Review and sign', 'Compare every field on the signer. Sign only if all fields match.'],
        ], 'Stop if the address, amount, fee or change output does not match what you expect. A malicious wallet can build a transaction you did not intend.', ['send-receive-btc', 'verify-address-ownership', 'quick']),
        'send-receive-btc' => dk_doc('Send and receive Bitcoin', 'Getting started', 'Use a watch-only wallet to receive, verify, build, sign and broadcast a Bitcoin transaction.', [
            'Receive: show an address, verify it on the signer, then share it.',
            'Send: build a PSBT in the wallet, move it to the signer, review every field and sign.',
            'Broadcast: the wallet sends the signed transaction to the network. The signer stays offline.',
        ], [
            ['Receive', 'Open the wallet receive screen. Compare the address on the signer. Share only after both match.'],
            ['Build a spend', 'Enter the destination and amount. Choose the fee and check the change address.'],
            ['Move the PSBT', 'Use QR, MicroSD, NFC or USB. Keep incoming and outgoing files separate if you use cards.'],
            ['Review and broadcast', 'Check the destination, amount, fee and change on the signer. Sign, return the PSBT and broadcast.'],
        ], 'Do not sign if the signer shows a different destination or change address. A clipboard or wallet compromise can swap an address.', ['ready-to-sign', 'multisig', 'qr-scanner']),
        'upgrade' => dk_doc('Firmware upgrade', 'General', 'Install a verified release, confirm the version and understand when an update is not enough.', [
            'Get firmware 1.0.0 only from the official /downloads page. Compare the SHA-256 hash with SHA256SUMS.txt and verify the Ed25519 signature with the release public key before you install.',
            'Copy the file to a MicroSD card you control or connect by USB. Do not disconnect power during install.',
            'An update does not repair a weakened seed. Follow the migration guide when a release note says so.',
        ], [
            ['Check status', 'Read the current status page for your model and track.'],
            ['Get the files and verify', 'Get the firmware image, manifest, signature, SHA256SUMS.txt and release public key from /downloads. Verify both the SHA-256 hash and the Ed25519 signature before you install.'],
            ['Install', 'Use the on-device upgrade menu. Keep power connected.'],
            ['Confirm version', 'After reboot, open the version screen and compare it with the status page.'],
        ], 'Never install a build from a random mirror. If verification fails, stop and get the file again from the official page.', ['verification', 'migrate', 'version-history']),
        'settings' => dk_doc('Settings', 'General', 'Understand the settings that affect security, display, backups and device behavior.', [
            'Security settings include PIN, anti-phishing words, Trick PINs and login delays.',
            'Backup settings control encrypted settings backups and recovery worksheets.',
            'Display and input settings change how the device looks and feels, not how keys are derived.',
        ], [
            ['Open settings', 'Use the main menu. Read each option before you change it.'],
            ['Review security options', 'Check PIN, Trick PINs and login delay. Change one setting at a time.'],
            ['Save an encrypted backup', 'Use a tested MicroSD card. Keep the backup apart from the seed.'],
            ['Record the change', 'Write down what changed and test the affected flow.'],
        ], 'Changing a security setting can lock you out or destroy access. Test on a spare device when the change is destructive.', ['pins', 'backups', 'menu-tree']),
        'address-explorer' => dk_doc('Address explorer', 'General', 'Show receive and change addresses on the signer so you can verify them against a compatible wallet.', [
            'The address explorer derives addresses from the seed on the device.',
            'Use it to compare the first receive address and a few change addresses with your wallet.',
            'A mismatch means stop. Do not share or use the address until you understand why.',
        ], [
            ['Open the explorer', 'Choose the wallet and account you want to check.'],
            ['Pick a receive address', 'Compare the address on the signer with the wallet receive screen.'],
            ['Check change addresses', 'Review the change branch used by your wallet.'],
            ['Record the fingerprint', 'Write down the public fingerprint and first address for future checks.'],
        ], 'The address explorer shows public addresses, not keys. Do not share a screen recording of your wallet balances or addresses if you value privacy.', ['verify-address-ownership', 'send-receive-btc', 'fingerprint-record-sheet']),
        'verify-address-ownership' => dk_doc('Verify address ownership', 'General', 'Prove that an address belongs to your signer before you receive funds or sign a spend.', [
            'A watch-only wallet can show an address that does not belong to your signer if it was imported incorrectly.',
            'Compare the address on the signer screen with the wallet. They must match exactly.',
            'For large receives, verify more than the first address and check the change path.',
        ], [
            ['Open the wallet receive screen', 'Choose the account and address index you plan to use.'],
            ['Show the address on the signer', 'Use the address explorer or the signing flow.'],
            ['Compare character by character', 'Check the beginning and end, then read the full address.'],
            ['Sign a small test spend', 'A receive address check is good. A successful spend proves control.'],
        ], 'Do not rely on a QR code alone. QR codes can be replaced. Compare the decoded address on both screens.', ['address-explorer', 'send-receive-btc', 'ready-to-sign']),
        'qr-scanner' => dk_doc('QR scanner', 'General', 'Use the D Key 7 camera to read PSBTs and addresses from a compatible wallet screen or paper.', [
            'The scanner reads animated QR or BBQr frames. Keep the screen flat and the frame inside the guide.',
            'The camera does not connect the signer to the internet. It only reads data.',
            'Review the parsed transaction on the LCD before you sign.',
        ], [
            ['Open the scanner', 'Choose the QR scan option for the task: PSBT, address or descriptor.'],
            ['Frame the code', 'Hold the signer steady. Adjust brightness if the code does not read.'],
            ['Check the parsed data', 'Confirm the amount, destination, fee and change on the LCD.'],
            ['Sign and return', 'Approve, then show the signed QR back to the wallet.'],
        ], 'Do not scan a QR code from a public screen or a stranger. A QR code can point to a different transaction than the one you expect.', ['d-key-7-quick', 'send-receive-btc', 'nfc-tools'], 'D Key 7'),
        'backups' => dk_doc('Backups', 'General', 'Make a seed backup that is accurate, private and recoverable. Add a durable copy and test it.', [
            'Write the seed in sequence. Check each word twice and run the backup quiz.',
            'Keep the passphrase separate from the seed. Never keep them together.',
            'A MicroSD backup is encrypted settings, not a replacement for seed words.',
        ], [
            ['Write the seed', 'Use the recovery worksheet. Write every word and number clearly.'],
            ['Add a durable copy', 'Use D Plate or another metal backup. Keep it in a separate place.'],
            ['Save encrypted settings', 'Use a tested D Card. Label it and keep it apart from the seed.'],
            ['Test recovery', 'Restore on a spare device or temporary wallet. Confirm the same addresses.'],
        ], 'A backup you have not tested is not a backup. Do not photograph the seed or save it in cloud notes.', ['master-seed', 'passphrase', 'recovery']),
        'nfc-tools' => dk_doc('NFC tools', 'General', 'Use NFC for short-range PSBT transfer and device-to-device workflows with compatible setup.', [
            'NFC moves data over a short distance. It does not connect the signer to the internet.',
            'Use NFC Push TX with a compatible phone wallet to broadcast a signed transaction.',
            'Keep the phone and signer steady during the tap. Confirm the result on both screens.',
        ], [
            ['Check compatibility', 'Confirm that your phone and wallet support NFC PSBT transfer.'],
            ['Open the NFC flow', 'Start the send or receive flow on the signer and the wallet.'],
            ['Tap and review', 'Hold the devices together. Review the transaction on the signer before signing.'],
            ['Broadcast from the phone', 'Return the signed transaction and let the wallet broadcast it.'],
        ], 'NFC does not make the signer internet-connected. Do not tap in a crowded place if you cannot control the devices.', ['nfc-push-tx', 'send-receive-btc', 'quick']),
        'secure_notes' => dk_doc('Secure Notes and Passwords', 'General', 'Keep encrypted notes and critical passwords in settings protected by the master seed key.', [
            'Notes and passwords are encrypted with a key derived from the master seed.',
            'They are only as safe as the seed and the device. A compromised seed exposes them.',
            'Use this for recovery codes and critical text, not for casual password management on a daily computer.',
        ], [
            ['Open the notes menu', 'Choose Secure Notes or Passwords on D Key 7.'],
            ['Add an entry', 'Type a short label and the secret. Check the text on the LCD before saving.'],
            ['Save and verify', 'Reopen the entry and confirm it matches.'],
            ['Back up settings', 'Save an encrypted settings backup to a tested D Card.'],
        ], 'If you lose the seed, you lose access to the notes. If someone gets the seed and device, they may read them. Keep the seed private.', ['backups', 'key-teleport', 'settings'], 'D Key 7'),
        'multisig' => dk_doc('Multisig', 'General', 'Create a wallet that needs more than one key to spend. Learn the setup, registration and recovery steps.', [
            'A multisig wallet defines a threshold, such as 2-of-3. Each key belongs to a separate signer or backup.',
            'Every signer must register the wallet. A missing registration can block signing later.',
            'Test a small spend and a recovery drill before you rely on the wallet.',
        ], [
            ['Choose the threshold', 'Pick a setup such as 2-of-3. Decide who holds each key and where backups live.'],
            ['Create the wallet', 'Use compatible setup to collect xpubs or descriptors from each signer.'],
            ['Register on each device', 'Import the multisig registration file on every signer.'],
            ['Test spend and recovery', 'Sign a small spend with the required keys. Then test recovery with the backup plan.'],
        ], 'A lost key or a missing registration can lock you out. Do not use multisig until you have tested the full recovery plan.', ['airgap-multisig', 'dire-key-cosigning', 'bsms']),
        'airgap-multisig' => dk_doc('Air-gapped multisig', 'General', 'Coordinate a multisig wallet across air-gapped signers with MicroSD or QR files.', [
            'Each signer stays offline. Files move by MicroSD or QR.',
            'Keep a clear file naming scheme so you do not sign the wrong PSBT.',
            'Register the wallet on every signer before you build a spend.',
        ], [
            ['Create the wallet on a coordinator', 'Use Sparrow, Specter or another compatible coordinator.'],
            ['Export registration files', 'Save one file per signer with a clear label.'],
            ['Register each signer', 'Import the file on each device and confirm the wallet fingerprint.'],
            ['Collect signatures', 'Pass the PSBT to each required signer. Verify the transaction on every screen.'],
        ], 'A file with the wrong label can lead to a signature on the wrong wallet. Check the wallet fingerprint on every signer before you sign.', ['multisig', 'microsd', 'qr-scanner']),
        'passphrase' => dk_doc('BIP-39 passphrase', 'Seed management', 'Add a separate secret to your seed to open a separate wallet. Back it up exactly and test recovery.', [
            'A passphrase creates a separate wallet from the same seed. It is not a password on the device.',
            'Case, spaces and symbols matter. A single difference opens a different wallet.',
            'Keep the passphrase backup separate from the seed backup.',
        ], [
            ['Decide whether you need one', 'Use a passphrase only if you will back it up exactly and test recovery.'],
            ['Choose a strong passphrase', 'Use a unique phrase you can type accurately on the device.'],
            ['Write it separately', 'Use the passphrase sheet. Keep it apart from the seed.'],
            ['Test the wallet', 'Restore the seed plus passphrase on a spare device. Confirm the same fingerprint and address.'],
        ], 'If you lose the passphrase, the passphrase wallet cannot be recovered from the seed alone. Do not store the passphrase with the seed.', ['master-seed', 'backups', 'bip85']),
        'temporary-seeds' => dk_doc('Temporary Seed and Seed Vault', 'Seed management', 'Use a temporary secret for a single session or keep multiple secrets in encrypted settings for recall.', [
            'A Temporary Seed is separate from the master seed and is not kept across reboots.',
            'Seed Vault keeps multiple temporary secrets in encrypted settings protected by the master seed.',
            'Use it for recovery phrases from other devices or short-lived secrets, not as a replacement for your main backup.',
        ], [
            ['Open the seed menu', 'Choose Temporary Seed or Seed Vault.'],
            ['Add a secret', 'Type or import the secret. Check it on the screen before saving.'],
            ['Label it clearly', 'Use a label that tells you what the secret is for without revealing it.'],
            ['Test recall', 'Reboot and confirm you can recall the secret. Then remove what you no longer need.'],
        ], 'A secret kept in Seed Vault is only as safe as the master seed and device. If you lose the master seed, you lose the vault.', ['secure_notes', 'backups', 'passphrase']),
        'seedxor' => dk_doc('Seed XOR', 'Seed management', 'Split a seed into two or more shares. Each share alone reveals nothing; combine them to restore the seed.', [
            'Seed XOR splits a BIP-39 seed into shares that must be combined to recover the wallet.',
            'Each share looks like a valid seed. Store shares in separate places.',
            'Test recovery with the exact set of shares before you rely on it.',
        ], [
            ['Start with a seed', 'Use a seed you already backed up and tested.'],
            ['Choose the share count', 'Decide how many shares you need and where each will live.'],
            ['Write each share', 'Record every share on its own backup. Label the share number and set.'],
            ['Test recovery', 'Combine the shares on a spare device and confirm the original addresses.'],
        ], 'If you lose a required share, you lose the wallet. Do not mix shares from different sets. Test recovery before you move funds.', ['backups', 'codex32', 'paranoid']),
        'codex32' => dk_doc('Codex32 and Shamir backup', 'Seed management', 'Use checksummed shares or Shamir backup to split a secret across multiple backups.', [
            'Codex32 is a checksummed share format. Shamir splits a secret into shares with a threshold.',
            'Both add complexity. A mistake in one character can make recovery impossible.',
            'Test recovery with the exact shares and threshold before you rely on them.',
        ], [
            ['Choose the scheme', 'Decide whether you need a threshold scheme or a checksummed share format.'],
            ['Generate the shares', 'Follow the on-device flow. Write each share carefully.'],
            ['Verify the checksum', 'Use the device or a trusted tool to check each share.'],
            ['Test recovery', 'Restore on a spare device with the required shares and confirm the addresses.'],
        ], 'Do not invent your own split scheme. Use the device flow and test recovery. A lost or mistyped share can lock you out.', ['seedxor', 'backups', 'paranoid']),
        'bip85' => dk_doc('BIP-85 child seeds', 'Seed management', 'Derive separate child seeds for other wallets from one master backup.', [
            'BIP-85 derives a child seed from your master seed and an index.',
            'A child seed can be used in another wallet without exposing the master seed.',
            'The master seed still controls every child. Back it up and test recovery.',
        ], [
            ['Open BIP-85', 'Choose the child seed type and index.'],
            ['Write the child seed', 'Record the child words and the index. Label the wallet it belongs to.'],
            ['Restore in the target wallet', 'Import the child seed into the other wallet and confirm the address.'],
            ['Test recovery', 'Derive the same child again on a spare device and compare the address.'],
        ], 'Anyone who has the master seed can derive every child. A child seed does not reduce the need to protect the master.', ['passphrase', 'bip85-passwords', 'backups']),
    ];
}
