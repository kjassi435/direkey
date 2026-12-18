<?php
declare(strict_types=1);

function feature_data(): array
{
    return [
        'nfc-push-tx' => [
            'title' => 'NFC Push TX',
            'kicker' => 'Feature · Signing workflow',
            'summary' => 'Broadcast a signed Bitcoin transaction from a phone without giving the signer an internet connection.',
            'problem' => 'A signer should not need Wi-Fi, Bluetooth or a live connection to the internet. But once a transaction is signed, it still has to reach the Bitcoin network. NFC Push TX closes that gap with a short tap.',
            'steps' => [
                ['title' => 'Build the transaction', 'text' => 'Create the payment in compatible wallet on your phone. The wallet holds the watch-only view and chooses the inputs, outputs and fee.'],
                ['title' => 'Send the PSBT to the signer', 'text' => 'Tap the phone to the signer or use the wallet flow to pass the unsigned PSBT over NFC.'],
                ['title' => 'Review on the signer screen', 'text' => 'Check the destination, amount, fee and change address on the signer. Do not sign if anything is unclear.'],
                ['title' => 'Sign and return', 'text' => 'Approve the transaction on the signer. The signed transaction goes back to the phone over NFC.'],
                ['title' => 'Broadcast from the phone', 'text' => 'The wallet sends the signed transaction to the Bitcoin network. The signer never joins the network.'],
            ],
            'models' => 'D Key 7 and D Key 5, with compatible wallet and a phone that supports NFC.',
            'requirements' => ['A compatible phone with NFC', 'A compatible wallet that supports NFC PSBT transfer', 'A current Dire Key firmware release'],
            'limits' => 'NFC does not make the signer internet-connected. It only moves data over a short distance. The phone still sees the transaction and the network. Review every field on the signer screen, and do not use NFC in a crowded place if you cannot control the tap.',
            'docs' => '/docs/nfc-tools',
            'faqs' => [
                ['q' => 'Does NFC give the signer internet access?', 'a' => '<p>No. NFC is a short-range data link. The signer stays offline. The phone broadcasts the signed transaction.</p>'],
                ['q' => 'Which models support NFC Push TX?', 'a' => '<p>D Key 7 and D Key 5 support NFC with a compatible wallet. Check the device documentation for supported combinations.</p>'],
                ['q' => 'Can I use NFC Push TX with any phone?', 'a' => '<p>No. The phone must support NFC and a compatible wallet that can pass PSBTs over NFC.</p>'],
            ],
        ],
        'anti-phishing-words' => [
            'title' => 'Anti-phishing words',
            'kicker' => 'Feature · PIN protection',
            'summary' => 'Two words on the signer screen help you check that the device and PIN prompt are genuine before you finish typing your PIN.',
            'problem' => 'A fake device or a modified screen can imitate a PIN prompt. A shared secret that changes with the PIN prefix makes that imitation harder. The words are unique to the device and the first part of the PIN.',
            'steps' => [
                ['title' => 'Enter the first PIN prefix', 'text' => 'Type the first part of your PIN. The signer shows two words before you enter the rest.'],
                ['title' => 'Compare the words', 'text' => 'Check the two words against the pair you memorised for this device and this prefix.'],
                ['title' => 'Stop if they differ', 'text' => 'If the words are wrong, do not enter the rest of the PIN. Disconnect power and treat the device as untrusted.'],
                ['title' => 'Finish the PIN', 'text' => 'Only after the words match, enter the remaining PIN digits.'],
            ],
            'models' => 'D Key 7 and D Key 5.',
            'requirements' => ['A PIN long enough to split into two parts', 'A private place to read the words', 'A memorised word pair for each PIN prefix you use'],
            'limits' => 'The words are sensitive. Never share them in a photo, chat, support ticket or video. They help detect a fake prompt, but they do not protect a seed that is photographed or stored in a public place. Memorise the words and verify them every time.',
            'docs' => '/docs/pins',
            'faqs' => [
                ['q' => 'What if I forget the anti-phishing words?', 'a' => '<p>You can still use the device, but you lose one check against a fake PIN prompt. Review your setup and consider moving to a new seed if you are unsure about the device.</p>'],
                ['q' => 'Are the words the same on every device?', 'a' => '<p>No. The pair depends on the device and the PIN prefix. Two devices with the same PIN prefix will show different words.</p>'],
                ['q' => 'Should I write the words down?', 'a' => '<p>Do not store them with your seed or PIN. Memorise them. If you must record them, keep them separate and private.</p>'],
            ],
        ],
        'co-signing' => [
            'title' => 'Policy-enforced co-signing',
            'kicker' => 'Feature · Spending policies',
            'summary' => 'Turn a second seed and a spending policy into a rule-enforcing co-signer for a multisig wallet.',
            'problem' => 'A single signer approves whatever the transaction requests. Co-Signing adds a second, independent key and a policy that checks each spend before it can be completed.',
            'steps' => [
                ['title' => 'Create two seeds', 'text' => 'Use a primary seed and a separate co-signer seed. Back up both and keep them apart.'],
                ['title' => 'Define the policy', 'text' => 'Set spending limits, allowed destinations, time windows and optional second-factor rules on the co-signer device.'],
                ['title' => 'Register the wallet', 'text' => 'Create the multisig wallet in compatible setup and register the policy on each device.'],
                ['title' => 'Test a small spend', 'text' => 'Send a small transaction inside the policy and a second one outside it. Confirm that the co-signer blocks the second.'],
                ['title' => 'Keep the recovery plan', 'text' => 'Store both seeds, the policy file and the wallet descriptor. Test recovery before you hold meaningful funds.'],
            ],
            'models' => 'D Key 7 and D Key 5, with compatible multisig compatible wallet.',
            'requirements' => ['Two seeds with separate backups', 'A compatible multisig wallet', 'A written recovery plan'],
            'limits' => 'Policy setup is advanced. A lost co-signer seed or a forgotten policy can lock you out. A policy limits what a compromised primary signer can do, but it does not protect against a compromised co-signer or a bad recovery plan. Test every rule with small amounts.',
            'docs' => '/docs/dire-key-cosigning',
            'faqs' => [
                ['q' => 'Is Co-Signing the same as multisig?', 'a' => '<p>It uses multisig, but adds a policy layer. The co-signer checks the transaction against rules before it signs.</p>'],
                ['q' => 'Can I change a policy later?', 'a' => '<p>Yes, with the required keys and a new registration. Changing a policy is a sensitive operation. Test the new setup before you rely on it.</p>'],
                ['q' => 'What happens if I lose the co-signer seed?', 'a' => '<p>You may not be able to complete spends that need the co-signer. Keep both seeds backed up in separate places and test recovery.</p>'],
            ],
        ],
        'trick-pins' => [
            'title' => 'Trick PINs',
            'kicker' => 'Feature · Coercion response',
            'summary' => 'Optional PIN behaviors that change what happens when someone forces you to unlock the device.',
            'problem' => 'A PIN can be demanded in person. Trick PINs let you define alternate PINs that open a decoy wallet, start a delay or disable the device. They are optional and they can permanently destroy access.',
            'steps' => [
                ['title' => 'Learn the four modes', 'text' => 'Duress PIN opens a separate wallet. Countdown to Brick starts a delay before disabling the device. Brick Me PIN disables it at once. Login Countdown adds a delay before login.'],
                ['title' => 'Test on a spare device or a test seed', 'text' => 'Do not test destructive modes on your main device. Use a spare device or a seed you can lose.'],
                ['title' => 'Set a duress wallet', 'text' => 'If you use a Duress PIN, put a small plausible balance in the duress wallet. An empty decoy is less convincing.'],
                ['title' => 'Write down the consequences', 'text' => 'Record which PIN does what, separately from the seed. Make sure you can live with the result.'],
            ],
            'models' => 'D Key 7 and D Key 5.',
            'requirements' => ['A current firmware release', 'A test device or test seed for destructive modes', 'A clear plan for what each PIN should do'],
            'limits' => 'Trick PINs are optional and can permanently destroy access to the device. They do not protect against a person who knows your seed or finds your backup. They are not a substitute for a tested backup. Test the full flow before you rely on it.',
            'docs' => '/docs/pins',
            'faqs' => [
                ['q' => 'What is a Duress PIN?', 'a' => '<p>It is an alternate PIN that opens a separate wallet derived from your seed. The main wallet stays hidden.</p>'],
                ['q' => 'Can a Trick PIN be undone?', 'a' => '<p>Some modes are reversible with the right PIN and settings. Brick modes are designed to destroy access. Treat every destructive mode as permanent.</p>'],
                ['q' => 'Should I set Trick PINs on day one?', 'a' => '<p>No. Learn the basic setup, make a tested backup and run a recovery drill first. Add coercion tools only when you understand the trade-offs.</p>'],
            ],
        ],
    ];
}

function start_data(): array
{
    return [
        'hub_steps' => [
            ['title' => 'First run', 'text' => 'Inspect the bag, set your PIN, check the firmware status and create a seed with your own entropy.', 'href' => '/start/first-run'],
            ['title' => 'Choose D Key 7 or D Key 5', 'text' => 'Pick the screen, input and signing paths that fit how you will use the device.', 'href' => '/start/choose-model'],
            ['title' => 'Back up first', 'text' => 'Write the seed clearly, add a metal or encrypted backup and test recovery before the stack.', 'href' => '/start/backup-first'],
            ['title' => 'Update and verify firmware', 'text' => 'Check the security status page. No public firmware download exists yet; when a signed release is published, verify the hash and signature, then confirm the version on the device.', 'href' => '/start/firmware-update'],
        ],
        'first-run' => [
            'title' => 'First run',
            'summary' => 'Take an unopened Dire Key hardware device to a tested backup and recovery drill. Stop at the main menu and check the firmware status before you create, import or restore a seed.',
            'outcome' => 'A device with a PIN you chose, the on-device firmware version checked against the security status page, a seed with a tested backup and a completed recovery drill.',
            'warning' => 'Do not create, import or restore a seed until you have checked the bag, set your PIN and checked the security status page (installing any signed release that is published). If the bag number and the screen number do not match, stop and contact support. Never type a seed into this website or any support form.',
            'steps' => [
                ['title' => 'Inspect the bag and device', 'text' => 'Check the tamper-evident bag for cuts, resealing or missing pieces. Note the bag number. Open it only after you are satisfied.', 'outcome' => 'The bag is intact and the number is recorded.'],
                ['title' => 'Power on and check the bag number', 'text' => 'Insert a battery or connect power-only USB. Compare the number on the screen with the bag and tear-off tab. Check the Genuine status before you enter a PIN.', 'outcome' => 'The numbers match and the device shows Genuine.'],
                ['title' => 'Set a PIN and learn the anti-phishing words', 'text' => 'Choose a PIN you can remember. Split it into two parts. After the first part, read the two words and memorise them. Never share them.', 'outcome' => 'You can enter the PIN and recognise the word pair.'],
                ['title' => 'Check firmware status before creating a seed', 'text' => 'Stop at the main menu. Open the security status page. No public firmware download is available yet. If a signed release is published, follow the firmware update guide and verify the hash and signature before you install. Confirm the version shown on the device against the status page.', 'outcome' => 'You know the current firmware version and whether a signed update is available.'],
                ['title' => 'Create a seed with your own entropy', 'text' => 'Start seed generation. Add private user entropy with unpredictable key presses, dice rolls or coin flips. Do not use a seed from a website or a photo.', 'outcome' => 'The device shows a new 24-word seed.'],
                ['title' => 'Write and verify the backup', 'text' => 'Write every word clearly in sequence. Run the device backup quiz. Store the seed apart from the passphrase and the device.', 'outcome' => 'The backup quiz passes and the words are readable.'],
                ['title' => 'Run a recovery drill', 'text' => 'Restore the seed on a spare device. Confirm the same addresses appear. Do not skip this step.', 'outcome' => 'The restored device matches the original.'],
            ],
            'faqs' => [
                ['q' => 'Can I skip the firmware check?', 'a' => '<p>No. Check the security status page before you create, import or restore a seed, and install any signed release that is published. An update later does not repair a seed created with a weakened random generator.</p>'],
                ['q' => 'Do I need a computer?', 'a' => '<p>No. Setup and recovery work on the device itself. The signer can stay offline.</p>'],
            ],
        ],
        'choose-model' => [
            'title' => 'Choose D Key 7 or D Key 5',
            'summary' => 'Same security foundation, different size and input. Pick the signing paths and screen you will actually use.',
            'outcome' => 'A clear choice between D Key 7 and D Key 5, with the trade-offs in front of you.',
            'warning' => 'Do not choose on screen size alone. Think about how you will move PSBTs, type passphrases and review transactions every time you sign.',
            'steps' => [
                ['title' => 'List your signing paths', 'text' => 'Will you use QR from a phone, MicroSD in an air gap, NFC, USB or Virtual Disk? D Key 7 adds QR and a second MicroSD slot.', 'outcome' => 'You know which transports you need.'],
                ['title' => 'Think about text input', 'text' => 'Long passphrases and policy rules are easier on a full keyboard. PINs and short labels work on a numeric keypad.', 'outcome' => 'You know how much typing you will do.'],
                ['title' => 'Check the screen', 'text' => 'A 3.2-inch LCD shows more transaction detail at once. The OLED on D Key 5 is smaller but bright and clear.', 'outcome' => 'You know which screen fits your review style.'],
                ['title' => 'Compare the advanced tools', 'text' => 'Both models share Trick PINs, passphrases, multisig, Seed XOR, BIP-85, Seed Vault and Temporary Seed. Secure Notes, Passwords and Key Teleport are D Key 7 only.', 'outcome' => 'You know whether the D Key 7 extras matter to you.'],
            ],
            'faqs' => [
                ['q' => 'Which model is better for travel?', 'a' => '<p>D Key 5 is smaller and pocketable. D Key 7 is larger but adds QR and a full keyboard. Choose based on how you sign while travelling.</p>'],
                ['q' => 'Do both models support multisig?', 'a' => '<p>Yes. Both support multisig and co-signing. D Key 7 has a larger screen and keyboard, which can make setup easier.</p>'],
                ['q' => 'Can I move from one model to the other?', 'a' => '<p>Yes. Restore the same seed on the other model, or use the migration guide if you are changing seeds. Test recovery first.</p>'],
            ],
        ],
        'backup-first' => [
            'title' => 'Back up first',
            'summary' => 'A backup is only useful if it is accurate, private and recoverable. Write the seed, separate the passphrase, add a durable copy and test recovery.',
            'outcome' => 'A readable seed backup, a separate passphrase backup if used, a durable copy and a completed recovery drill.',
            'warning' => 'Never store the seed and passphrase together. A MicroSD backup is not a replacement for seed words. Do not photograph the seed or save it in cloud notes. If you lose the passphrase, the passphrase wallet cannot be recovered from the seed alone.',
            'steps' => [
                ['title' => 'Write the seed clearly', 'text' => 'Use the recovery worksheet. Write every word in sequence, with the word numbers. Check each word twice.', 'outcome' => 'The written seed matches the device backup quiz.'],
                ['title' => 'Back up the passphrase separately', 'text' => 'If you use a BIP-39 passphrase, write it exactly, including case and spaces. Store it apart from the seed.', 'outcome' => 'The passphrase has its own private backup.'],
                ['title' => 'Add a durable copy', 'text' => 'Use D Plate or another metal backup for the seed. Keep the copy in a different place from the paper backup.', 'outcome' => 'Two copies exist in separate locations.'],
                ['title' => 'Make an encrypted settings backup', 'text' => 'Use D Card to save encrypted settings. Remember that this backup does not replace the seed words.', 'outcome' => 'The encrypted backup is stored separately.'],
                ['title' => 'Run a recovery drill', 'text' => 'Restore the seed on a spare device or temporary wallet. Confirm the same addresses. Repeat with the passphrase if you use one.', 'outcome' => 'Recovery works without the original device.'],
            ],
            'faqs' => [
                ['q' => 'Is paper enough?', 'a' => '<p>Paper is a good start if it is stored safely. It can burn, get wet or fade. A metal backup adds durability, but it still needs privacy and a recovery test.</p>'],
                ['q' => 'Should I use a passphrase?', 'a' => '<p>A passphrase adds a separate wallet and a separate backup burden. Use one only if you will back it up exactly and test recovery.</p>'],
                ['q' => 'What should I postpone?', 'a' => '<p>Postpone Trick PINs, Seed XOR and multisig until the basic seed, backup and recovery drill are solid.</p>'],
            ],
        ],
        'firmware-update' => [
            'title' => 'Update and verify firmware',
            'summary' => 'When a signed firmware release is available, verify it before you install and confirm the version on the device. No public firmware download exists yet.',
            'outcome' => 'When a signed release is published: a device running that verified release, with the hash and signature checked before install. Today, a checked status page and the confirmed on-device version.',
            'warning' => 'An update does not repair an existing weakened seed. If a release note says a seed must be migrated, updating the firmware is not enough. Follow the migration guide. Never install a build from a random mirror.',
            'steps' => [
                ['title' => 'Check the current status', 'text' => 'Open the security status page. No public firmware download is available yet. When a release is published, confirm the recommended version for your model and read any open advisory.', 'outcome' => 'You know whether a release is available and which version to install.'],
                ['title' => 'Get the official release files', 'text' => 'No firmware files are published for download yet. When they are, get the manifest, signature and hash list only from the official link on the security status page.', 'outcome' => 'You have the release files and the signature from the official source.'],
                ['title' => 'Verify SHA-256 and signature', 'text' => 'Compare the hash with the published value. Verify the signature with the Dire Key release key. Stop if either check fails.', 'outcome' => 'The hash and signature are valid.'],
                ['title' => 'Copy to MicroSD or connect USB', 'text' => 'Place the verified file on a card you control, or connect the signer by USB. Follow the on-device upgrade menu.', 'outcome' => 'The signer sees the release file.'],
                ['title' => 'Install and confirm the version', 'text' => 'Run the upgrade. Do not disconnect power. After reboot, open the version screen and confirm the new version.', 'outcome' => 'The device shows the recommended version.'],
            ],
            'faqs' => [
                ['q' => 'What if verification fails?', 'a' => '<p>Stop. Discard the file and get it again from the official link on the security status page when a release is published. If it still fails, email support@direkey.world. Do not install it.</p>'],
                ['q' => 'Can I downgrade?', 'a' => '<p>Downgrades may be blocked or may carry risk. Do not downgrade unless a Dire Key advisory tells you to. Read the release notes first.</p>'],
                ['q' => 'Does updating fix a weak seed?', 'a' => '<p>No. If a seed was generated with a weakened random source, updating the firmware does not repair it. You must migrate to a new seed.</p>'],
            ],
        ],
    ];
}
