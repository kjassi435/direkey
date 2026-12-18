<?php
declare(strict_types=1);

function docs_data_b(): array
{
    return [
        'physical-notes' => dk_doc('Physical notes and recovery cards', 'Seed management', 'Use paper worksheets and durable backups together. Keep the process simple enough to repeat under stress.', [
            'Write the seed on paper first, then move it to a durable backup if you choose one.',
            'Use the recovery worksheet for the seed and a separate sheet for the passphrase.',
            'Record public fingerprints and bag numbers, never secrets, in shared logs.',
        ], [
            ['Write the backup', 'Write your seed on paper or metal and test recovery before you fund the wallet.'],
            ['Write the seed', 'Record every word in sequence and check it twice.'],
            ['Move to a durable copy', 'Use D Plate or another metal backup if you want fire and water resistance.'],
            ['Test recovery', 'Restore from the durable copy and confirm the addresses.'],
        ], 'Paper and metal backups can both be stolen or found. Privacy and location matter as much as durability.', ['backups', 'recovery', 'd-plate']),
        'advanced' => dk_doc('Advanced tools menu', 'Advanced', 'Find the advanced tools for seed management, signing, descriptors and device maintenance.', [
            'Advanced tools can change keys, settings or device access. Read the warning before you continue.',
            'Use a test device or test seed for destructive tools.',
            'Record what you change so future you can recover.',
        ], [
            ['Open the advanced menu', 'Review the list before you choose a tool.'],
            ['Read the warning', 'Confirm what the tool changes and whether it can be undone.'],
            ['Run on a test seed', 'Test destructive or unfamiliar tools on a spare device.'],
            ['Verify the result', 'Reboot and confirm the expected state.'],
        ], 'Advanced tools can permanently destroy access. Do not explore them on your main device without a tested backup.', ['settings', 'pins', 'paths']),
        'paths' => dk_doc('Derivation paths', 'Advanced', 'Understand how a seed derives accounts and addresses through BIP-44, BIP-49, BIP-84 and BIP-86 paths.', [
            'A derivation path tells the wallet which branch of keys to use.',
            'Native SegWit uses BIP-84; Taproot uses BIP-86. A mismatch can make funds look missing.',
            'Record the path and fingerprint for each wallet you create.',
        ], [
            ['Choose the script type', 'Use the path that matches the wallet and address type you want.'],
            ['Confirm the first address', 'Compare the address on the signer and wallet.'],
            ['Record the path', 'Write down the path, fingerprint and script type.'],
            ['Test recovery', 'Restore the seed with the same path and confirm the addresses.'],
        ], 'Using the wrong path can make a funded walletear empty. Do not create a new wallet until you know which path the old one used.', ['address-explorer', 'verify-address-ownership', 'migrate-wallet']),
        'clone-dire-key' => dk_doc('Clone or migrate to another Dire Key', 'Advanced', 'Move a seed or settings from one Dire Key to another with a clear source and destination.', [
            'A clone copies the seed. A migration may create a new seed. Know which one you are doing.',
            'If a seed is weakened, cloning it does not fix it. Create a new seed instead.',
            'Keep the old device and backup until the new one is tested.',
        ], [
            ['Decide clone or migrate', 'Clone only when the existing seed is healthy. Otherwise create a new seed.'],
            ['Prepare the destination', 'Update firmware and confirm the new device is genuine.'],
            ['Transfer or restore', 'Use the device transfer flow or restore the seed. Confirm the fingerprint.'],
            ['Test and retire', 'Send a small test amount. Retire the old device only after the move confirms.'],
        ], 'Do not clone a seed that an advisory says is affected. A new device with the same weak seed is still weak.', ['migrate', 'key-teleport', 'backups']),
        'migrate-wallet' => dk_doc('Migrate from another wallet', 'Advanced', 'Move from another hardware wallet to a Dire Key without losing funds.', [
            'You can import an existing seed or create a fresh seed and move funds. A fresh seed is safer if the old device is suspect.',
            'If you import, use the correct derivation path and passphrase.',
            'Test the restored wallet before you move the full balance.',
        ], [
            ['Choose import or fresh seed', 'Import only if you trust the old seed and device. Otherwise create a new seed.'],
            ['Restore or pair', 'Import the seed with the correct path, or pair the new signer as watch-only.'],
            ['Verify addresses', 'Confirm the first address and a change address match the old wallet.'],
            ['Move a test amount', 'Send a small amount, then move the rest after it confirms.'],
        ], 'A new device does not repair an old seed. If the old wallet had a seed-generation defect, create a new seed and move funds.', ['migrate', 'paths', 'backups']),
        'message-signing' => dk_doc('Message signing', 'Advanced', 'Sign a text message with a Bitcoin address to prove control of a key.', [
            'Message signing proves control of an address. It does not move funds.',
            'Use a dedicated address and check the message text on the signer.',
            'Do not sign a message you do not understand. A signature can be reused in some protocols.',
        ], [
            ['Choose the address', 'Use an address you control and are comfortable linking to the message.'],
            ['Enter the message', 'Type or paste the exact text. Check it on the signer.'],
            ['Sign', 'Approve the message on the device.'],
            ['Share the signature', 'Send the message, address and signature to the verifier.'],
        ], 'A signed message can reveal that two addresses belong to the same wallet. Use a dedicated address if privacy matters.', ['bip322', 'ready-to-sign', 'paths']),
        'bip322' => dk_doc('BIP-322 message signing', 'Advanced', 'Use BIP-322 for generic message signing across script types, including multisig and Taproot.', [
            'BIP-322 supports message signing for more script types than legacy formats.',
            'Check that the verifier supports BIP-322 before you sign.',
            'Review the message and the address on the signer.',
        ], [
            ['Confirm verifier support', 'Ask which message format the verifier accepts.'],
            ['Choose the address', 'Use an address from the wallet you want to prove.'],
            ['Sign on the device', 'Review the message and approve.'],
            ['Verify', 'Test the signature with the verifier before you rely on it.'],
        ], 'Message formats differ. A signature that works in one verifier may not work in another. Confirm before you sign.', ['message-signing', 'paths', 'multisig']),
        'bip85-passwords' => dk_doc('BIP-85 passwords', 'Advanced', 'Derive deterministic passwords from your master seed for repeatable use across services.', [
            'BIP-85 can derive passwords as well as child seeds.',
            'A derived password is reproducible from the master seed and an index.',
            'If the master seed is lost, the derived passwords are lost too.',
        ], [
            ['Open BIP-85 passwords', 'Choose the password type and index.'],
            ['Record the index', 'Write down the service, index and length, not the password itself.'],
            ['Use the password', 'Type or copy it into the service. Check it on the signer.'],
            ['Test reproduction', 'Derive the same password again and confirm it matches.'],
        ], 'A derived password is only as safe as the master seed. Do not reuse one derived password across services.', ['bip85', 'secure_notes', 'backups']),
        'descriptor_export' => dk_doc('Descriptor export', 'Advanced', 'Export a watch-only descriptor or xpub so compatible wallet can build transactions without your keys.', [
            'A descriptor describes the wallet’s public keys and script type.',
            'Import it into a watch-only wallet. Never import a seed into compatible wallet.',
            'Check the first address after import.',
        ], [
            ['Choose the wallet', 'Select the account and script type you want to export.'],
            ['Export the descriptor', 'Use QR, MicroSD or USB. Label the file clearly.'],
            ['Import into the wallet', 'Paste or load the descriptor into compatible setup.'],
            ['Verify', 'Compare the first receive address on both screens.'],
        ], 'A descriptor is public wallet data. It does not let someone spend, but it can reveal your balance and addresses. Share it only with a wallet you trust.', ['address-explorer', 'bitcoin-core-2of2desc', 'quick']),
        'bitcoin-core-2of2desc' => dk_doc('Descriptors with Bitcoin Core', 'Advanced', 'Use a 2-of-2 descriptor with Bitcoin Core for a watch-only multisig wallet.', [
            'Bitcoin Core can import descriptors for watch-only wallets.',
            'A 2-of-2 descriptor needs both keys to spend. Test recovery carefully.',
            'Use a checksummed descriptor and confirm the first address.',
        ], [
            ['Create the descriptor', 'Collect the two xpubs or descriptors and build the 2-of-2 descriptor.'],
            ['Import into Bitcoin Core', 'Use the watch-only descriptor import flow.'],
            ['Verify the address', 'Compare the first receive address with both signers.'],
            ['Test a spend', 'Build a PSBT, sign with both devices and broadcast.'],
        ], 'A 2-of-2 wallet has no single-key fallback. If one key is lost, the funds may be unrecoverable. Test recovery before you use it.', ['multisig', 'descriptor_export', 'bitcoin-core']),
        'verifying-dice-roll-math' => dk_doc('Verify dice-roll math', 'Advanced', 'Check that dice rolls were mixed into your seed as expected.', [
            'Dice rolls add private entropy to seed generation.',
            'You can verify the mixing offline with a published tool or a manual check.',
            'Keep your rolls private. Do not post them with your seed or address.',
        ], [
            ['Record the rolls', 'Write down each roll in sequence as you enter it.'],
            ['Generate the seed', 'Complete seed generation on the device.'],
            ['Run the verification tool', 'Use a trusted offline tool with the recorded rolls and device data.'],
            ['Compare the result', 'Confirm the derived seed matches the device output.'],
        ], 'Do not use an online seed calculator. Use an offline tool you trust, and never enter a real seed into a website.', ['master-seed', 'paranoid', 'backups']),
        'paper-wallets' => dk_doc('Paper wallets', 'Advanced', 'Understand the risks of paper wallets and when a hardware signer is a better choice.', [
            'A paper wallet is a printed key or seed. It is easy to lose, copy or photograph.',
            'Sweeping a paper wallet can expose the key to a compromised computer.',
            'Use a hardware signer for long-term custody. Paper is a backup medium, not a spending device.',
        ], [
            ['Understand the risk', 'Treat a printed key like cash. Anyone who sees it can spend it.'],
            ['Prefer a signer', 'Use D Key 7 or D Key 5 for keys that control meaningful funds.'],
            ['If you inherit one', 'Move the funds to a fresh seed on a trusted signer. Do not sweep on a computer you do not trust.'],
        ], 'Do not create a paper wallet on a website or a printer you do not control. A printed key is exposed to anyone who can see or copy it.', ['backups', 'master-seed', 'migrate-wallet']),
        'wif-store' => dk_doc('WIF store', 'Advanced', 'Import a single private key in Wallet Import Format for legacy sweeping or recovery.', [
            'A WIF key controls one address, not a whole wallet.',
            'Importing a WIF key exposes it to the device. Move the funds to a fresh seed afterward.',
            'Use this only for legacy recovery, not for new custody.',
        ], [
            ['Confirm the need', 'Use WIF only when you must recover a single-key paper wallet.'],
            ['Import on the device', 'Type or scan the WIF key. Check it on the screen.'],
            ['Move the funds', 'Send the balance to a fresh wallet from a tested seed.'],
            ['Retire the key', 'Stop using the imported key and destroy the paper copy after the move confirms.'],
        ], 'A WIF key is a private key. Anyone who sees it can spend the funds. Do not type it into a website or a computer you do not trust.', ['paper-wallets', 'migrate-wallet', 'backups']),
        'microsd-2fa' => dk_doc('MicroSD 2FA', 'Advanced', 'Add a second factor stored on a MicroSD card for sensitive device actions.', [
            'MicroSD 2FA requires a card with a secret file to approve certain actions.',
            'Keep a backup of the card. A lost card can block access.',
            'Test the flow before you rely on it.',
        ], [
            ['Set up the card', 'Use a tested D Card and follow the on-device setup.'],
            ['Store the card separately', 'Keep it apart from the device and the seed.'],
            ['Test an action', 'Confirm that the action requires the card.'],
            ['Back up the card', 'Create a second card and keep it in a separate place.'],
        ], 'If you lose every 2FA card, you may not be able to perform the protected action. Keep a tested backup card.', ['microsd', 'settings', 'backups']),
        'key-teleport' => dk_doc('Key Teleport', 'Advanced', 'Move seeds, notes and multisig files between D Key 7 devices with QR and NFC.', [
            'Key Teleport transfers sensitive data between D Key 7 devices.',
            'Use a private space. QR codes and NFC can be observed or intercepted nearby.',
            'Verify the destination device and the data before you confirm.',
        ], [
            ['Open Key Teleport', 'Choose the data type you want to send on the source device.'],
            ['Start the receive flow', 'Open the matching flow on the destination D Key 7.'],
            ['Transfer by QR or NFC', 'Keep the devices close and in private.'],
            ['Verify and confirm', 'Check the fingerprint or data summary on both screens before you finish.'],
        ], 'Key Teleport moves secrets. Do not use it in public or with a device you do not trust. Confirm the destination fingerprint before you send.', ['clone-dire-key', 'secure_notes', 'd-key-7'], 'D Key 7'),
        'dire-key-cosigning' => dk_doc('Dire Key Co-Signing', 'Spending policies', 'Use a second seed and a policy to enforce spending limits, destinations and optional second-factor rules.', [
            'Co-Signing combines multisig with a policy checked by the co-signer.',
            'The policy can limit amount, destination, time window and frequency.',
            'Test both an allowed and a blocked spend before you rely on it.',
        ], [
            ['Create two seeds', 'Use a primary seed and a separate co-signer seed. Back up both.'],
            ['Define the policy', 'Set limits, destinations and optional 2FA on the co-signer.'],
            ['Register the wallet', 'Create the multisig wallet and register the policy on each device.'],
            ['Test allowed and blocked spends', 'Confirm the policy allows a small spend and blocks one outside the rules.'],
        ], 'A lost co-signer seed or policy can lock you out. Test recovery and keep both backups separate.', ['co-signing', 'multisig', 'hsm']),
        'hsm' => dk_doc('HSM mode', 'Spending policies', 'Use a Dire Key as a policy-enforcing signer for automated or high-value workflows.', [
            'HSM mode turns the signer into a rule-enforcing co-signer for a defined policy.',
            'It is advanced. A misconfigured policy can block spending or allow more than you intended.',
            'Start with a small test policy and a test wallet.',
        ], [
            ['Understand the model', 'Read the HSM users, rules and security pages before you start.'],
            ['Create a test policy', 'Use a test wallet and a small limit.'],
            ['Connect the client', 'Use the documented protocol or CLI.'],
            ['Test and review', 'Confirm allowed and blocked transactions. Review logs and limits.'],
        ], 'HSM mode is not a replacement for a tested backup. A lost policy or key can block access. Test every rule before you use it with meaningful funds.', ['hsm/users', 'hsm/rules', 'dire-key-cosigning']),
        'hsm/users' => dk_doc('HSM users', 'Spending policies', 'Manage users and permissions for an HSM-mode signer.', [
            'Each user should have only the permissions they need.',
            'Separate setup, signing and administration roles.',
            'Review users when a device changes hands or a role changes.',
        ], [
            ['List the roles', 'Decide who sets policy, who requests signatures and who administers the device.'],
            ['Create users', 'Add only the users required for the workflow.'],
            ['Test permissions', 'Confirm each user can do their task and nothing more.'],
            ['Review regularly', 'Remove users who no longer need access.'],
        ], 'A shared administrator account removes accountability. Use separate users and review them regularly.', ['hsm', 'hsm/rules', 'hsm/security']),
        'hsm/rules' => dk_doc('HSM rules', 'Spending policies', 'Define spending limits, destination allowlists, time windows and frequency rules.', [
            'Rules are checked before the co-signer approves a transaction.',
            'Start narrow: a small limit and a short allowlist.',
            'Test a transaction just inside and just outside each rule.',
        ], [
            ['Set a spending limit', 'Choose a per-transaction and per-period limit.'],
            ['Add destinations', 'Allowlist the addresses or scripts that should receive funds.'],
            ['Add time and frequency rules', 'Limit when and how often the signer will approve.'],
            ['Test boundaries', 'Confirm the signer blocks a transaction outside the rules.'],
        ], 'A rule that is too broad can allow a spend you did not intend. A rule that is too narrow can block an urgent payment. Test both sides.', ['hsm', 'hsm/local-codes', 'dire-key-cosigning']),
        'hsm/local-codes' => dk_doc('HSM local codes', 'Spending policies', 'Use local codes for on-device approval or second-factor checks in an HSM workflow.', [
            'Local codes are short codes checked by the device for specific actions.',
            'Treat them as secrets. Do not reuse a code across devices or roles.',
            'Test the code flow before you depend on it.',
        ], [
            ['Generate a code', 'Use the on-device flow for the action you want to protect.'],
            ['Record it privately', 'Keep the code apart from the seed and policy file.'],
            ['Test the action', 'Confirm the action requires the correct code.'],
            ['Rotate when needed', 'Change the code if a person with access leaves the workflow.'],
        ], 'A weak or shared local code weakens the policy. Use unique codes and rotate them when roles change.', ['hsm', 'hsm/rules', 'hsm/security']),
        'hsm/security' => dk_doc('HSM security', 'Spending policies', 'Review the security model and limits of HSM mode before you connect it to a live workflow.', [
            'HSM mode protects spending through policy rules, not by making the host computer trusted.',
            'The host can still be compromised. The policy limits what a compromised host can request.',
            'Keep firmware current and verify every release.',
        ], [
            ['Assume the host is hostile', 'Design the policy so a compromised host cannot drain the wallet.'],
            ['Limit destinations and amounts', 'Use narrow rules and a small test wallet first.'],
            ['Monitor and review', 'Check logs and policy changes regularly.'],
            ['Keep backups', 'Back up the seed, policy and recovery steps separately.'],
        ], 'A policy is only as strong as its rules and your backup. A compromised co-signer or lost policy can still block or drain funds.', ['hsm', 'hsm/rules', 'security']),
        'hsm/protocol' => dk_doc('HSM protocol', 'Spending policies', 'Understand the message flow between a host and a Dire Key in HSM mode.', [
            'The host sends a signing request. The signer checks the policy before it approves.',
            'Requests and responses should be authenticated and logged.',
            'Use the documented protocol. Do not invent a custom wrapper.',
        ], [
            ['Read the protocol notes', 'Understand the request, approval and rejection messages.'],
            ['Connect a test host', 'Use a test wallet and a small limit.'],
            ['Send a test request', 'Confirm the signer approves a valid request and rejects an invalid one.'],
            ['Log the result', 'Keep a record of requests and policy decisions.'],
        ], 'A custom wrapper can bypass policy checks. Use the documented protocol and test rejection paths.', ['hsm', 'hsm/cli', 'hsm/security']),
        'hsm/cli' => dk_doc('HSM CLI', 'Spending policies', 'Use the command-line tools to configure and test an HSM-mode signer.', [
            'The CLI is for operators who understand the policy model.',
            'Run commands against a test device first.',
            'Keep keys, seeds and policy files out of shell history and logs.',
        ], [
            ['Install the tools', 'Use the official release and verify the hash.'],
            ['Connect a test device', 'Confirm the device is genuine and on the recommended firmware.'],
            ['Configure a test policy', 'Set a small limit and a test destination.'],
            ['Test and document', 'Run allowed and blocked requests. Record the commands and results.'],
        ], 'Do not paste real seeds or private keys into a shell. Use environment variables or files with strict permissions, and clear history when needed.', ['hsm', 'hsm/protocol', 'cli']),
        'bsms' => dk_doc('BSMS (BIP-129)', 'Developer', 'Use the Bitcoin Secure Multisig Setup format to exchange multisig wallet registration files.', [
            'BSMS is a standard format for exchanging multisig setup data.',
            'It helps different coordinators and signers agree on the same wallet.',
            'Always verify the wallet fingerprint and first address after import.',
        ], [
            ['Create the setup', 'Use a coordinator that supports BSMS.'],
            ['Exchange the file', 'Move the BSMS file to each signer by MicroSD or QR.'],
            ['Register each signer', 'Import the file and confirm the wallet fingerprint.'],
            ['Test a small spend', 'Sign with the required keys and broadcast.'],
        ], 'A BSMS file can describe a wallet you did not intend. Verify the fingerprint and first address on every signer.', ['multisig', 'airgap-multisig', 'descriptor_export']),
        'sssp' => dk_doc('SSSP', 'Developer', 'Use the Simple Secure Signing Protocol for QR-based PSBT exchange with compatible setup.', [
            'SSSP defines a simple QR flow for passing PSBTs between a wallet and a signer.',
            'It is one option among several QR formats. Confirm that both sides support it.',
            'Review the parsed transaction on the signer before signing.',
        ], [
            ['Check support', 'Confirm that the wallet and signer both support SSSP.'],
            ['Start the flow', 'Open the send or scan screen on each side.'],
            ['Review and sign', 'Check the destination, amount, fee and change on the signer.'],
            ['Broadcast', 'Return the signed PSBT to the wallet and broadcast.'],
        ], 'QR formats are not interchangeable. If the frames do not parse, stop and check the supported format.', ['qr-scanner', 'send-receive-btc', 'bsms']),
        'cli' => dk_doc('CLI tools', 'Developer', 'Use command-line tools for verification, release checks and advanced device workflows.', [
            'CLI tools are for developers and advanced users.',
            'Verify the tool release before you run it.',
            'Never put a real seed or private key in a command line.',
        ], [
            ['Install from the official source', 'Get the tool only from the official link and verify the hash or signature.'],
            ['Read the help', 'Review the commands and options before you run them.'],
            ['Test on a test device', 'Use a test seed and a small amount.'],
            ['Record the result', 'Keep logs without secrets.'],
        ], 'A command-line mistake can destroy data or expose secrets. Test on a spare device and keep secrets out of shell history.', ['hsm/cli', 'verification', 'bsms']),
        'community-guides' => dk_doc('Community guides', 'Community and video', 'Find third-party guides and community resources. They are not reviewed by Dire Key unless marked.', [
            'Community guides can be helpful, but they may be out of date or wrong.',
            'Check the guide date, firmware version and wallet version.',
            'Prefer official Dire Key docs for destructive steps.',
        ], [
            ['Check the date and version', 'Make sure the guide matches your firmware and wallet.'],
            ['Cross-check with official docs', 'Use the official docs for seed, PIN and firmware steps.'],
            ['Test with a small amount', 'Do not follow a new guide with your full balance.'],
        ], 'A community guide is not an official instruction. If it conflicts with the official docs, stop and ask support.', ['how-to-videos', 'feature-guides', 'support']),
        'how-to-videos' => dk_doc('How-to videos', 'Community and video', 'Watch short walkthroughs for setup, signing and migration. Captions and transcripts are added as videos are published.', [
            'Videos are a supplement to the written docs, not a replacement.',
            'Pause before any step that changes a seed, PIN or firmware.',
            'Check the video date and firmware version.',
        ], [
            ['Pick a video', 'Choose the task you need: setup, signing or migration.'],
            ['Read the matching doc', 'Keep the written steps open beside the video.'],
            ['Test on a spare device', 'Use a test seed for destructive steps.'],
        ], 'A video can become outdated after a firmware change. Confirm the version shown and check the current docs.', ['community-guides', 'feature-guides', 'start']),
        'specs' => dk_doc('Specifications', 'References', 'Reference the current D Key 7 and D Key 5 specifications.', [
            'D Key 7: 3.2-inch LCD, full QWERTY, QR camera, dual MicroSD, NFC, USB-C, AAA or USB-C power, dual secure elements.',
            'D Key 5: OLED, numeric keypad, MicroSD, NFC, USB-C, Virtual Disk, dual secure elements.',
            'Both are Bitcoin-only and use the Standard firmware track.',
        ], [
            ['Choose your model', 'Open the product page for the full specification table.'],
            ['Check the firmware track', 'Confirm the current release on the status page.'],
            ['Check compatibility', 'Use the device documentation for tested wallet and transport combinations.'],
        ], 'Specifications can change with a new hardware revision. Confirm the current specification on the product page before ordering.', ['d-key-7', 'd-key-5', 'hardware']),
        'hardware' => dk_doc('Hardware features', 'References', 'Understand the physical design: clear case, secure elements, ports, battery and tamper-evident bag.', [
            'The clear case lets you inspect the board for implants.',
            'Two secure elements from different vendors protect the seed.',
            'The tamper-evident bag number is recorded on the device at the factory.',
        ], [
            ['Inspect the bag', 'Check for cuts, resealing or missing pieces. Record the bag number.'],
            ['Inspect the case', 'Look for scratches, cracks or foreign material around the board.'],
            ['Check the ports', 'Confirm the USB-C port, MicroSD slots and buttons are clean and undamaged.'],
            ['Power on and match', 'Compare the bag number with the screen and check the Genuine status.'],
        ], 'A clear case is one check, not a guarantee. A careful implant can still be hidden. Use the bag, screen and firmware checks together.', ['d-key-7', 'd-key-5', 'verification']),
        'menu-tree' => dk_doc('Menu tree', 'References', 'Find where a setting or tool lives in the on-device menu.', [
            'The main menu groups signing, seed tools, settings and advanced tools.',
            'Menu labels can change between firmware releases.',
            'Use the search on this site if a label moved.',
        ], [
            ['Start at the main menu', 'Use the arrow keys or keypad to move.'],
            ['Choose the group', 'Open the group for the task: seed, settings, advanced or signing.'],
            ['Read the warning', 'Confirm the action before you continue.'],
            ['Record the path', 'Write down the menu path for future reference.'],
        ], 'Menu paths can change. If a label does not match, stop and check the current docs for your firmware version.', ['settings', 'advanced', 'version-history']),
        'microsd' => dk_doc('MicroSD cards', 'References', 'Choose, format and label MicroSD cards for PSBT transfer, backups and firmware updates.', [
            'Use FAT32 and 32 GB or less. Not every card works.',
            'Keep incoming and outgoing cards separate if you want a stricter air gap.',
            'A MicroSD backup is encrypted settings, not a seed backup.',
        ], [
            ['Choose a tested card', 'Use D Card or another microSD card you have tested.'],
            ['Format as FAT32', 'Use a computer you trust. Keep the capacity at 32 GB or less.'],
            ['Label the card', 'Mark it as incoming, outgoing or backup.'],
            ['Test the flow', 'Move a small PSBT or backup and confirm the signer reads it.'],
        ], 'A card can carry malware or a malicious PSBT. Treat every file as untrusted and review it on the signer.', ['d-card', 'backups', 'microsd-2fa']),
        'glossary' => dk_doc('Glossary', 'References', 'Plain-language definitions for the terms used across Dire Key docs, guides and Learn.', [
            'Seed: the master secret words that back up your wallet.',
            'PSBT: a partially signed Bitcoin transaction passed between wallet and signer.',
            'Passphrase: an optional separate secret that opens a separate wallet.',
        ], [
            ['Browse the terms', 'Use this page as a quick reference.'],
            ['Follow the link', 'Open the related doc for the full explanation.'],
            ['Ask support', 'If a term is still unclear, contact support without sharing secrets.'],
        ], 'A glossary is a starting point, not a substitute for the full guide. Read the linked page before you act.', ['beginner', 'master-seed', 'multisig']),
        'version-history' => dk_doc('Version history', 'References', 'Track Dire Key firmware releases, dates, security notes and minimum safe versions.', [
            'The status page is the single source of truth for current versions.',
            'Release notes list security fixes first, then features, then breaking changes.',
            'An update does not repair a weakened seed. Read migration notes.',
        ], [
            ['Open the status page', 'Check the current and minimum safe versions.'],
            ['Read the release notes', 'Review security fixes and breaking changes.'],
            ['Verify the release', 'Compare the SHA-256 hash with SHA256SUMS.txt and verify the Ed25519 signature before you install.'],
            ['Record the version', 'Write down the version installed on each device.'],
        ], 'Do not install a superseded release unless a Dire Key advisory tells you to. Check the status page first.', ['upgrade', 'status', 'verification']),
        'trouble' => dk_doc('Troubleshooting reference', 'References', 'Fix common device, wallet and signing problems without sharing secrets.', [
            'Start with the symptom: power, PIN, wallet pairing, PSBT parsing or broadcast.',
            'Check the firmware version and the wallet version before you change anything.',
            'Never send seed words, PINs or passphrases to support.',
        ], [
            ['Identify the symptom', 'Write down what you expected and what happened.'],
            ['Check the basics', 'Power, card format, wallet version and firmware version.'],
            ['Try a small test', 'Use a small amount or a test wallet.'],
            ['Contact support', 'Send the symptom, versions and steps. Do not send secrets.'],
        ], 'Do not erase the device or reset a wallet to “fix” a problem until you have a tested backup. Some fixes are destructive.', ['support', 'backups', 'upgrade']),
        'd-key-5' => dk_doc('D Key 5 manual', 'References', 'Model-specific guide for D Key 5: OLED, numeric keypad, MicroSD, NFC, USB-C and Virtual Disk.', [
            'D Key 5 uses USB-C power and has no QR camera or AAA battery.',
            'MicroSD, NFC and USB-C cover air-gapped and direct signing.',
            'Secure Notes, Passwords and Key Teleport are D Key 7 only.',
        ], [
            ['Set up the device', 'Follow the first-run checklist and update firmware before seed generation.'],
            ['Pair a wallet', 'Use MicroSD, NFC or USB-C with a compatible wallet.'],
            ['Test a spend', 'Verify the destination, amount, fee and change on the OLED.'],
            ['Run a recovery drill', 'Restore the seed on a spare device and confirm the addresses.'],
        ], 'D Key 5 has no QR scanner. If you need camera-based QR signing, use D Key 7.', ['d-key-5', 'quick', 'microsd'], 'D Key 5'),
        'd-key-7' => dk_doc('D Key 7 manual', 'References', 'Model-specific guide for D Key 7: LCD, full keyboard, QR camera, dual MicroSD, NFC, USB-C and AAA power.', [
            'D Key 7 adds a 3.2-inch LCD, full keyboard, QR camera and dual MicroSD slots.',
            'Secure Notes, Passwords and Key Teleport are available on D Key 7.',
            'Use a battery for a fully air-gapped setup, or USB-C for power and data.',
        ], [
            ['Set up the device', 'Follow the first-run checklist and update firmware before seed generation.'],
            ['Pair a wallet', 'Use QR, MicroSD, NFC or USB-C with a compatible wallet.'],
            ['Review on the LCD', 'Check the destination, amount, fee and change before signing.'],
            ['Run a recovery drill', 'Restore the seed on a spare device and confirm the addresses.'],
        ], 'The QR camera reads data; it does not connect the signer to the internet. Review every field on the LCD before signing.', ['d-key-7', 'quick', 'qr-scanner'], 'D Key 7'),
        'legacy-hardware' => dk_doc('Legacy hardware', 'References', 'Reference notes for legacy D Key 3 and D Key 1. They are not part of the current lineup.', [
            'Legacy devices do not receive new features. Use D Key 5 or D Key 7 for current support.',
            'New hardware does not repair an old seed. If a legacy seed is affected, migrate to a new seed.',
            'Legacy firmware notes are archived for reference only. The legacy notice is available on the Downloads page.',
        ], [
            ['Identify the model', 'Check the label and the version screen.'],
            ['Read the migration notice', 'If an advisory affects the seed, create a new seed on current hardware.'],
            ['Move funds safely', 'Use a small test transaction before moving the full balance.'],
            ['Retire the old device', 'Destroy the old seed backup after the move confirms.'],
        ], 'Do not move an affected legacy seed to a new device and call it fixed. Create a new seed on current hardware.', ['migrate', 'legacy', 'verification']),
        'advanced-topics' => dk_doc('Advanced topics', 'References', 'Explore comparisons, migration notes and deeper design topics for advanced users.', [
            'Advanced topics assume you understand seeds, PSBTs and multisig.',
            'Use a test device or test seed for destructive experiments.',
            'Read the limits before you rely on a feature.',
        ], [
            ['Pick a topic', 'Choose the page that matches your question.'],
            ['Read the limits', 'Every advanced feature has trade-offs.'],
            ['Test on a spare device', 'Do not experiment on your main wallet.'],
        ], 'Advanced features can lock you out or destroy access. Test before you rely on them.', ['advanced', 'multisig', 'hsm']),
        'feature-guides' => dk_doc('Feature guides', 'Feature guides', 'Short guides for the features that make Dire Key more than a transaction signer.', [
            'Trick PINs add optional coercion responses.',
            'Co-Signing adds policy rules to a multisig wallet.',
            'Secure Notes, Passwords and Key Teleport are D Key 7 only.',
        ], [
            ['Choose a feature', 'Open the feature page for the problem you want to solve.'],
            ['Check model support', 'Confirm the feature is available on your model.'],
            ['Check the feature on your model', 'Do not rely on a new feature until you have verified it.'],
        ], 'A feature is not a substitute for a tested backup. Read the limits on each feature page.', ['trick-pins', 'co-signing', 'secure_notes']),
    ];
}
