<?php
declare(strict_types=1);

function support_categories(): array
{
    return [
        'getting-started' => [
            'title' => 'Getting started',
            'icon' => 'spark',
            'summary' => 'First run, unboxing, PIN setup and recovery.',
            'details' => ['getting-started/start-with-dire-key'],
            'faqs' => [
                ['q' => 'Where do I start?', 'a' => '<p>Follow the <a href="/start/first-run">first-run checklist</a>. Update firmware before you create or restore a seed.</p>'],
                ['q' => 'Do I need an account?', 'a' => '<p>No. Core setup and signing do not need a Dire Key account.</p>'],
            ],
            'related' => ['/start', '/guides'],
        ],
        'models' => [
            'title' => 'Help by model',
            'icon' => 'key',
            'summary' => 'Model-specific help for D Key 7 and D Key 5, including differences and limits.',
            'details' => ['models/help-by-model'],
            'faqs' => [
                ['q' => 'Which model do I have?', 'a' => '<p>D Key 7 has a 3.2-inch LCD, full keyboard and QR camera. D Key 5 has an OLED and numeric keypad.</p>'],
                ['q' => 'Can I move my seed to the other model?', 'a' => '<p>Yes, if the seed is healthy. Follow the <a href="/security/migrate">migration guide</a> and test recovery first.</p>'],
            ],
            'related' => ['/d-key-7', '/d-key-5', '/compare/d-key-7-vs-d-key-5'],
        ],
        'backups-recovery' => [
            'title' => 'Backups and recovery',
            'icon' => 'seed',
            'summary' => 'Seed backup, passphrase recovery, microSD backups and recovery drills.',
            'details' => ['backups-recovery/backups-and-recovery'],
            'faqs' => [
                ['q' => 'I lost my seed. Can you recover it?', 'a' => '<p>No. Dire Key cannot recover a seed or bypass a PIN. If you have another backup, use the recovery guide.</p>'],
                ['q' => 'Is a microSD backup enough?', 'a' => '<p>No. A microSD backup holds encrypted settings, not the seed. Keep a separate seed backup and test it.</p>'],
            ],
            'related' => ['/start/backup-first', '/docs/backups', '/security/status'],
        ],
        'signing' => [
            'title' => 'Signing transactions',
            'icon' => 'check',
            'summary' => 'PSBTs, QR, NFC, MicroSD, USB, fees and change addresses.',
            'details' => ['signing/sign-bitcoin-transactions'],
            'faqs' => [
                ['q' => 'Why does my PSBT fail to parse?', 'a' => '<p>The file may be corrupted, for the wrong wallet or in a format the signer does not support. Re-export it and try another transport.</p>'],
                ['q' => 'The fee looks too high. What should I do?', 'a' => '<p>Stop. Do not sign. Rebuild the transaction in the wallet and compare the fee on the signer.</p>'],
            ],
            'related' => ['/guides/using-dire-key/qr-signing', '/guides/using-dire-key/microsd-signing', '/docs/send-receive-btc'],
        ],
        'firmware' => [
            'title' => 'Firmware help',
            'icon' => 'download',
            'summary' => 'Updates, verification, failed installs and version checks.',
            'details' => ['firmware/firmware-help'],
            'faqs' => [
                ['q' => 'The hash does not match. What now?', 'a' => '<p>Stop. Discard the file and get it again from the official link on the security status page when a release is published. Do not install a file that fails verification.</p>'],
                ['q' => 'Can I downgrade?', 'a' => '<p>Do not downgrade unless a Dire Key advisory tells you to. Read the release notes first.</p>'],
            ],
            'related' => ['/security/verification', '/security/status'],
        ],
        'delivery' => [
            'title' => 'Availability and delivery',
            'icon' => 'globe',
            'summary' => 'Regional availability, delivery times, packaging and warranty questions.',
            'details' => ['delivery/availability-and-support'],
            'faqs' => [
                ['q' => 'Where can I find D Key 7 and D Key 5?', 'a' => '<p>See the <a href="/availability">availability page</a> for official channels. Contact support if your region is not listed.</p>'],
                ['q' => 'My package arrived damaged. What should I do?', 'a' => '<p>Do not use the device. Send photos of the packaging and the bag to support. Do not open a damaged tamper-evident bag.</p>'],
            ],
            'related' => ['/availability', '/legal/delivery-policy', '/legal/returns-refunds'],
        ],
        'troubleshooting' => [
            'title' => 'Troubleshooting',
            'icon' => 'support',
            'summary' => 'Power, PIN, card and device problems. Never send secrets.',
            'details' => ['troubleshooting/troubleshoot-dire-key'],
            'faqs' => [
                ['q' => 'My device will not turn on.', 'a' => '<p>Check the battery or power source. For D Key 5, use a USB-C cable and a known working power adapter.</p>'],
                ['q' => 'I forgot my PIN.', 'a' => '<p>There is no factory reset. If you have the seed backup, restore it on another compatible signer. Dire Key cannot bypass the PIN.</p>'],
            ],
            'related' => ['/faq', '/docs/trouble', '/contact'],
        ],
    ];
}

function support_details(): array
{
    $never = 'Seed words, PIN, passphrase, private keys, backup files, descriptors, xpubs and funded PSBTs. Dire Key support will never ask for them.';
    return [
        'getting-started/start-with-dire-key' => [
            'title' => 'Start with Dire Key',
            'category' => 'getting-started',
            'applies' => 'D Key 7, D Key 5',
            'verified' => '17 Dec 2026',
            'summary' => 'A safe path from an unopened box to a tested device. Check the firmware status before you create or restore a seed.',
            'symptoms' => ['You have a new device and want the shortest safe path.', 'You are unsure whether to update firmware before creating a seed.', 'You want to verify your backup before you rely on it.'],
            'steps' => [
                ['Inspect the bag', 'Check for cuts, resealing or missing pieces. Record the bag number.'],
                ['Power on and match', 'Compare the screen number with the bag. Check Genuine before PIN entry.'],
                ['Set PIN and words', 'Enter the first PIN prefix, read the two words and memorise them. Finish the PIN.'],
                ['Check firmware status', 'Open the security status page. No public firmware download is available yet; if a signed release is published, install it and confirm the version.'],
                ['Create and back up', 'Generate a seed with private entropy. Write it down and test recovery.'],
            ],
            'if_fails' => 'If the bag number and screen number do not match, stop and contact support. Do not create a seed. If the device will not power on, check the battery or power source.',
            'send' => 'Model, firmware version, what you expected, what happened and any error text on the screen.',
            'never' => $never,
            'related' => ['/start/first-run', '/start/backup-first', '/guides'],
            'faqs' => [
                ['q' => 'Can I skip the firmware check?', 'a' => '<p>No. Check the security status page before seed generation, and install any signed release that is published. A later update does not repair a weakened seed.</p>'],
            ],
        ],
        'models/help-by-model' => [
            'title' => 'Model differences and limits',
            'category' => 'models',
            'applies' => 'D Key 7, D Key 5',
            'verified' => '17 Dec 2026',
            'summary' => 'Pick the right guide for your model and know which features differ.',
            'symptoms' => ['You are not sure which model you have.', 'A menu or feature is missing.', 'You want to move a seed between models.'],
            'steps' => [
                ['Identify the model', 'D Key 7 has a 3.2-inch LCD, full keyboard and QR camera. D Key 5 has an OLED and numeric keypad.'],
                ['Check the feature', 'Secure Notes, Passwords, Key Teleport and QR are D Key 7 only. Core signing, backups and seed tools are on both.'],
                ['Check firmware', 'Confirm the version on the device and compare it with the status page.'],
                ['Use the model guide', 'Open the D Key 7 or D Key 5 quickstart for the exact steps.'],
            ],
            'if_fails' => 'If a feature is missing, confirm the model and firmware version. A firmware update may be required. Do not install a build for another model.',
            'send' => 'Model, firmware version, the menu path you are using and what you expected to see.',
            'never' => $never,
            'related' => ['/d-key-7', '/d-key-5', '/docs/d-key-7', '/docs/d-key-5'],
            'faqs' => [
                ['q' => 'Can I use a D Key 5 guide on D Key 7?', 'a' => '<p>The core steps are similar, but menus, input and QR/NFC differ. Use the model-specific guide.</p>'],
                ['q' => 'Can I move my seed between models?', 'a' => '<p>Yes, if the seed is healthy. Follow the migration guide and test recovery before you move funds.</p>'],
            ],
        ],
        'backups-recovery/backups-and-recovery' => [
            'title' => 'Write, test and restore a seed backup',
            'category' => 'backups-recovery',
            'applies' => 'D Key 7, D Key 5',
            'verified' => '17 Dec 2026',
            'summary' => 'Write, verify and restore a seed. Understand passphrase recovery and microSD backups.',
            'symptoms' => ['You need to restore a wallet.', 'You are unsure whether a microSD backup is enough.', 'You forgot a passphrase or changed a word by mistake.'],
            'steps' => [
                ['Find the seed backup', 'Use the written seed, not a photo or memory. Check the word sequence.'],
                ['Restore on a compatible device', 'Choose the correct seed length, script type and derivation path.'],
                ['Add the passphrase if used', 'Enter the passphrase exactly. Case, spaces and symbols matter.'],
                ['Confirm the first address', 'Compare the restored address with the original wallet record.'],
                ['Check the balance', 'Wait for the wallet to sync. If the balance is zero, check the path and passphrase before you panic.'],
            ],
            'if_fails' => 'If the restored address differs, check the derivation path, script type and passphrase. Do not create a new wallet or move funds until you understand the difference.',
            'send' => 'Model, firmware version, seed length (never the words), script type, path, and the first few characters of the expected address.',
            'never' => $never,
            'related' => ['/docs/backups', '/docs/passphrase', '/start/backup-first'],
            'faqs' => [
                ['q' => 'Can support recover my seed?', 'a' => '<p>No. Dire Key cannot recover a seed or bypass a PIN. Use your backup or contact support for troubleshooting without secrets.</p>'],
                ['q' => 'Is a microSD backup enough?', 'a' => '<p>No. It holds encrypted settings. Keep a separate seed backup and test it.</p>'],
            ],
        ],
        'signing/sign-bitcoin-transactions' => [
            'title' => 'Sign Bitcoin transactions',
            'category' => 'signing',
            'applies' => 'D Key 7, D Key 5',
            'verified' => '17 Dec 2026',
            'summary' => 'Build, move, review and sign a PSBT. Check the destination, amount, fee and change every time.',
            'symptoms' => ['The signer does not parse a PSBT.', 'The transaction will not broadcast.', 'The fee or change address looks wrong.'],
            'steps' => [
                ['Check the wallet', 'Confirm the watch-only wallet matches the signer fingerprint and first address.'],
                ['Build a small PSBT', 'Enter the destination and amount. Choose a fee rate that fits current conditions.'],
                ['Move the PSBT', 'Use QR, MicroSD, NFC or USB. Keep files labelled.'],
                ['Review on the signer', 'Compare destination, amount, fee and change. Sign only if all fields match.'],
                ['Broadcast and confirm', 'Return the signed PSBT to the wallet, broadcast and note the transaction ID.'],
            ],
            'if_fails' => 'If the PSBT does not parse, re-export it and try another transport. If the fee is unexpectedly high, do not sign. Rebuild the transaction.',
            'send' => 'Model, firmware version, wallet and version, transport, the error text and the transaction size (never the seed or full funded PSBT).',
            'never' => $never,
            'related' => ['/docs/send-receive-btc', '/guides/using-dire-key/qr-signing', '/guides/using-dire-key/microsd-signing'],
            'faqs' => [
                ['q' => 'Why is my change address different?', 'a' => '<p>Wallets use a new change address for each transaction. Confirm it belongs to your wallet by checking the signer and the wallet descriptor.</p>'],
                ['q' => 'Can I cancel a broadcast transaction?', 'a' => '<p>Not reliably. If the transaction is unconfirmed and the wallet supports RBF, you may be able to replace it with a higher fee.</p>'],
            ],
        ],
        'firmware/firmware-help' => [
            'title' => 'Fix firmware update problems',
            'category' => 'firmware',
            'applies' => 'D Key 7, D Key 5',
            'verified' => '17 Dec 2026',
            'summary' => 'Check the current release, verify the download and recover from a failed update. No public firmware download is available yet; these steps apply when a signed release is published.',
            'symptoms' => ['The hash or signature does not match.', 'The device does not see the release file.', 'The update stops or the version does not change.'],
            'steps' => [
                ['Check the status page', 'Confirm the recommended version for your model and track.'],
                ['Download from the official page', 'When a signed release is published, get the manifest, signature and SHA256SUMS.txt from the security status page. Delete any other copy.'],
                ['Verify hash and signature', 'Compare the SHA-256 and verify the signature with the release key.'],
                ['Install with stable power', 'Use a fresh battery or USB-C power. Do not disconnect during install.'],
                ['Confirm the version', 'After reboot, open the version screen and compare it with the status page.'],
            ],
            'if_fails' => 'If verification fails, stop and download again. If the device does not see the file, check FAT32 and the folder path. If the update still fails, contact support with the exact error.',
            'send' => 'Model, current firmware version, target version, the exact error and whether the hash and signature passed.',
            'never' => $never,
            'related' => ['/security/verification', '/security/status'],
            'faqs' => [
                ['q' => 'Should I update if there is no advisory?', 'a' => '<p>Use the current recommended release. Updates include fixes and support for current workflows. Verify every download.</p>'],
                ['q' => 'Can I update without a computer?', 'a' => '<p>You need a way to copy the release to a MicroSD card or connect USB. The signer itself stays offline.</p>'],
            ],
        ],
        'delivery/availability-and-support' => [
            'title' => 'Availability and delivery support',
            'category' => 'delivery',
            'applies' => 'D Key 7, D Key 5, D-series accessories',
            'verified' => '17 Dec 2026',
            'summary' => 'Check official channels, regional availability, packaging and what to do if a delivery arrives damaged.',
            'symptoms' => ['You want to know where to find Dire Key products.', 'Your region is not listed.', 'A package or tamper-evident bag arrived damaged.'],
            'steps' => [
                ['Check the availability page', 'Review official channels and regional notes.'],
                ['Contact support for your region', 'Send your country and the product you are looking for. Do not send card or bank details.'],
                ['Inspect the package', 'Check the tamper-evident bag before you open it. Record the bag number.'],
                ['Report damage before use', 'If the bag is cut, resealed or missing, stop and contact support with photos.'],
            ],
            'if_fails' => 'If your region is not listed, contact support. If a device arrived damaged, do not power it on or use it. Wait for instructions.',
            'send' => 'Country, product, bag condition and photos of the packaging. Do not send card or bank details.',
            'never' => $never . ' Also never send card numbers, bank details or identity documents through support.',
            'related' => ['/availability', '/legal/delivery-policy', '/legal/returns-refunds', '/legal/warranty'],
            'faqs' => [
                ['q' => 'Do you deliver worldwide?', 'a' => '<p>Availability varies by region. Check the availability page and contact support for your country.</p>'],
                ['q' => 'What if the bag is damaged?', 'a' => '<p>Do not use the device. Send photos to support and wait for instructions.</p>'],
            ],
        ],
        'troubleshooting/troubleshoot-dire-key' => [
            'title' => 'Troubleshoot Dire Key',
            'category' => 'troubleshooting',
            'applies' => 'D Key 7, D Key 5',
            'verified' => '17 Dec 2026',
            'summary' => 'Work through power, PIN, screen, card, NFC and wallet problems without sharing secrets.',
            'symptoms' => ['The device will not power on.', 'The screen is blank or frozen.', 'A card, QR code or NFC tap does not work.', 'The PIN is forgotten.'],
            'steps' => [
                ['Check power', 'D Key 7: try a fresh AAA battery or USB-C. D Key 5: try a known working USB-C power source.'],
                ['Check the screen and buttons', 'Remove any case obstruction. Press keys firmly. Do not open the case.'],
                ['Check the transport', 'For MicroSD, use FAT32 and 32 GB or less. For QR, reduce glare. For NFC, remove the phone case.'],
                ['Check the firmware and wallet', 'Confirm the version and re-export the descriptor or PSBT.'],
                ['Contact support', 'Send the symptom, model, firmware and wallet version. Never send secrets.'],
            ],
            'if_fails' => 'If the device does not power on with known working power, stop and contact support. Do not open or repair the device yourself. If you forgot the PIN, restore the seed on another compatible signer.',
            'send' => 'Model, firmware version, power source, what you tried, what happened and the exact error text.',
            'never' => $never,
            'related' => ['/faq', '/docs/trouble', '/contact'],
            'faqs' => [
                ['q' => 'Is there a factory reset?', 'a' => '<p>No. The design has no factory reset that restores access. If you have the seed, restore it on another compatible signer.</p>'],
                ['q' => 'Can I open the case to fix it?', 'a' => '<p>No. Opening the device can damage it and break the tamper evidence. Contact support.</p>'],
            ],
        ],
    ];
}
