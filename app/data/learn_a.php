<?php
declare(strict_types=1);

function learn_categories(): array
{
    return [
        'self-custody' => ['title' => 'Self-Custody', 'icon' => 'shield', 'description' => 'Why self-custody and hardware signers matter.'],
        'hardware-wallets' => ['title' => 'Hardware Wallets', 'icon' => 'key', 'description' => 'Hardware signers, air gaps, PSBTs and multisig.'],
        'seed-phrases' => ['title' => 'Seed Phrases', 'icon' => 'seed', 'description' => 'Backup, metal plates, passphrases, inheritance and common mistakes.'],
        'transaction-security' => ['title' => 'Transaction Security', 'icon' => 'check', 'description' => 'UTXOs, fees, mempool, address reuse and transaction review.'],
    ];
}

function dk_article(string $title, string $category, string $summary, array $takeaways, array $body, array $mistakes, array $related = []): array
{
    return compact('title', 'category', 'summary', 'takeaways', 'body', 'mistakes', 'related');
}

function learn_data_a(): array
{
    return [
        'what-is-bitcoin' => dk_article('What is Bitcoin?', 'bitcoin-basics', 'Bitcoin is a peer-to-peer digital money network. No company or government runs it. Participants follow the same rules and keep a shared ledger.', [
            'Bitcoin lets people transfer value without a central operator.',
            'The ledger is public; control comes from private keys.',
            'Holding your own keys changes who is responsible for security.',
        ], [
            'Bitcoin is a set of rules and a network of computers that agree on a ledger. The ledger records which coins can be spent and who controls them. Miners add new blocks and help secure the history.',
            'There is no account sign-up. A wallet creates keys. The private key lets you authorize a transfer. The public key and address let others verify and receive.',
            'Bitcoin is scarce by design. The supply schedule is written into the rules. That scarcity is one reason people treat it as a store of value, but its market value can change sharply.',
        ], [
            'Treating Bitcoin as a guaranteed short-term gain instead of a volatile asset.',
            'Sharing a seed phrase with a website that promises to “verify” a wallet.',
            'Confusing a public address with a private key.',
        ], ['how-bitcoin-transactions-work', 'private-keys-and-public-keys', 'what-is-a-bitcoin-wallet']),
        'how-bitcoin-transactions-work' => dk_article('How Bitcoin transactions work', 'bitcoin-basics', 'A transaction spends unspent outputs and creates new ones. Miners include it in a block. Once confirmed, it becomes part of the ledger.', [
            'Inputs are previous outputs that your wallet can spend.',
            'Outputs set the amount and the recipient address.',
            'A fee pays miners to include the transaction.',
        ], [
            'A wallet does not hold a balance in a single place. It tracks unspent transaction outputs, or UTXOs. When you send Bitcoin, your wallet selects inputs and creates outputs for the recipient and for change.',
            'The wallet builds a transaction and asks the signer to authorize it. The signed transaction goes to the mempool, a waiting area for unconfirmed transactions. Miners choose transactions from the mempool and add them to blocks.',
            'A confirmation makes a transaction harder to reverse. One confirmation is usually enough for small amounts. Larger transfers may wait for more confirmations.',
        ], [
            'Assuming an unconfirmed transaction is final.',
            'Sending to an address from a clipboard without checking it on the signer.',
            'Ignoring the fee and waiting for a transaction that may not confirm soon.',
        ], ['what-is-a-bitcoin-wallet', 'what-is-a-psbt', 'bitcoin-transaction-fees']),
        'private-keys-and-public-keys' => dk_article('Private keys and public keys', 'bitcoin-basics', 'A private key authorizes spending. A public key and address let others verify and receive. Keep the private key secret; share only the address.', [
            'The private key is the secret that signs transactions.',
            'The public key is derived from the private key and helps form addresses.',
            'A seed phrase is a human-readable backup of the private key material.',
        ], [
            'Bitcoin uses public-key cryptography. A private key is a large secret number. From it, a wallet derives a public key and one or more addresses. Anyone can verify a signature made with the private key without learning the key itself.',
            'A seed phrase encodes the master private key material in words. From one seed, a wallet can derive many keys and addresses. That is why the seed is the most sensitive backup you have.',
            'A hardware signer keeps the private key material inside the device. The computer or phone only sees public wallet data and signed transactions.',
        ], [
            'Typing a private key or seed into a website or chat.',
            'Storing a seed photo in cloud photos or a password manager on a daily computer.',
            'Sharing a public key or xpub without understanding what it reveals about your wallet.',
        ], ['what-is-a-seed-phrase', 'what-is-a-bitcoin-address', 'what-is-a-bitcoin-wallet']),
        'what-gives-bitcoin-value' => dk_article('What gives Bitcoin value?', 'bitcoin-basics', 'Bitcoin has value because people want a scarce, portable asset that does not depend on a central issuer. Its market value is volatile and not guaranteed.', [
            'Scarcity and a fixed supply schedule support its monetary story.',
            'Portability and censorship resistance make it useful across borders.',
            'Value depends on demand, trust and network effects; it can fall sharply.',
        ], [
            'Bitcoin’s supply schedule is public and changes slowly. No central bank can issue more. Supporters argue that this makes it a useful store of value and a hedge against currency debasement.',
            'The network is open. Anyone with a phone or computer can verify the chain and send value. That openness and portability create demand, but they do not guarantee a stable market value.',
            'Bitcoin is volatile. Its market value can change quickly because of demand, regulation, leverage and news. Hold only what you can afford to see fall, and do not treat education as investment advice.',
        ], [
            'Assuming scarcity means the market value must rise.',
            'Investing more than you can afford to lose because of fear of missing out.',
            'Ignoring tax and legal rules in your country.',
        ], ['what-is-bitcoin', 'why-use-a-hardware-wallet', 'bitcoin-security-threat-models']),
        'what-is-a-bitcoin-wallet' => dk_article('What is a Bitcoin wallet?', 'bitcoin-basics', 'A Bitcoin wallet manages keys and builds transactions. It does not hold coins. The coins live on the ledger; the wallet controls the keys that can spend them.', [
            'A wallet is software or hardware that manages keys and addresses.',
            'A hardware signer keeps keys offline; compatible wallet builds transactions.',
            'A watch-only wallet holds public data and cannot spend.',
        ], [
            'A wallet creates and manages keys, derives addresses and tracks unspent outputs. A wallet runs on a phone or computer. A hardware signer keeps the keys in a separate device and signs only after you approve.',
            'A watch-only wallet imports a descriptor or xpub. It can show your balance and build transactions, but it cannot sign. That is the setup you want with a Dire Key: the compatible wallet builds, the signer approves.',
            'The words “wallet” and “account” are not the same. You do not open a Bitcoin account with a company. You control keys, and the network verifies your signatures.',
        ], [
            'Thinking a wallet holds your coins for you.',
            'Importing a seed into compatible wallet when a watch-only descriptor is enough.',
            'Using one wallet for every purpose without separating keys and backups.',
        ], ['what-is-a-hardware-wallet', 'what-is-a-bitcoin-self-custody', 'what-is-a-psbt']),
        'what-is-bitcoin-self-custody' => dk_article('What is Bitcoin self-custody?', 'self-custody', 'Self-custody means you control the keys that can spend your Bitcoin. You take on the responsibility for backups, device security and recovery.', [
            'Self-custody removes a custodian from the spending path.',
            'You are responsible for the seed, passphrase and recovery plan.',
            'A tested backup matters more than a clever setup.',
        ], [
            'With self-custody, no third party can freeze or refuse your transfer. You hold the keys. You sign transactions. The network verifies your signature without asking a company for permission.',
            'That control comes with work. You must keep the seed private, test recovery and avoid phishing. A lost seed or a forgotten passphrase can mean permanent loss. There is no support line that can reset it.',
            'Start small. Learn the device, make a backup, test recovery and send a small amount before you move meaningful savings. Self-custody is a skill, not a one-time setup.',
        ], [
            'Moving a large balance before testing recovery.',
            'Keeping the seed and passphrase in the same place.',
            'Assuming a custodian is safer because it is familiar.',
        ], ['bitcoin-custody-options', 'why-use-a-hardware-wallet', 'how-to-store-seed-phrase']),
        'bitcoin-exchange-failures' => dk_article('Bitcoin exchange failures', 'self-custody', 'Exchanges can freeze withdrawals, lose funds or fail. A failure shows why custody and counterparty risk matter, without promising that self-custody has no risk.', [
            'An exchange balance is a claim on a company, not keys you control.',
            'Withdrawal freezes can happen during stress or insolvency.',
            'Self-custody removes that counterparty, but adds backup responsibility.',
        ], [
            'When you leave Bitcoin on an exchange, you rely on the company to hold the coins and honor withdrawals. If the company becomes insolvent, is hacked or freezes accounts, you may not be able to access your balance.',
            'History includes several exchange failures where customers waited years for recoveries or received only a fraction of their balance. These events are a reason to learn self-custody, not a reason to panic.',
            'Self-custody is not risk-free. You can lose a seed, sign a malicious transaction or be tricked by a fake support agent. The goal is to understand the risk you are taking and choose it deliberately.',
        ], [
            'Leaving long-term savings on an exchange for convenience.',
            'Panicking during a freeze and sending funds to an unverified “recovery” service.',
            'Assuming a regulated exchange cannot fail.',
        ], ['what-is-bitcoin-self-custody', 'bitcoin-custody-options', 'bitcoin-security-threat-models']),
        'bitcoin-security-threat-models' => dk_article('Bitcoin security threat models', 'self-custody', 'A threat model names who might attack you and what they could reach. It helps you choose controls that fit your real risks.', [
            'A threat model is a short, honest list of risks and controls.',
            'Remote phishing and physical coercion need different defenses.',
            'No single control covers every threat.',
        ], [
            'Start with the people and devices around you. A remote attacker may phish your seed. A family member may find a paper backup. A thief may take a device. A coercive attacker may demand a PIN in person.',
            'Match controls to threats. A hardware signer and a private seed backup address remote theft. A passphrase and separate locations address backup discovery. Trick PINs may help in a coercion scenario, but they can also destroy access.',
            'Write the model down. Review it when your balance, living situation or travel habits change. A threat model is a living document, not a one-time exercise.',
        ], [
            'Copying a threat model from a stranger without checking your own risks.',
            'Adding advanced tools before mastering the basics.',
            'Ignoring physical security because the device is “offline”.',
        ], ['what-is-bitcoin-self-custody', 'bitcoin-custody-options', 'seed-phrase-physical-security']),
        'bitcoin-custody-options' => dk_article('Bitcoin custody options', 'self-custody', 'Custody ranges from exchange accounts to single-signer self-custody to multisig and collaborative arrangements. Each option trades control for convenience or support.', [
            'Exchange custody is convenient but relies on a company.',
            'Single-signer self-custody gives full control with one key.',
            'Multisig and collaborative custody add redundancy and complexity.',
        ], [
            'Exchange custody is the simplest to start. You rely on the exchange’s security, solvency and terms. Withdrawals can be frozen, and account access can be lost.',
            'Single-signer self-custody with a hardware signer gives you direct control. You manage one seed and one backup plan. It is a strong default for many people who will practise recovery.',
            'Multisig splits control across multiple keys. It can reduce single-point failure, but it adds setup and recovery work. Collaborative custody adds a service provider. Choose the simplest model that fits your risk and your ability to recover.',
        ], [
            'Choosing multisig before you can recover a single-signer wallet.',
            'Assuming collaborative custody removes all counterparty risk.',
            'Keeping the same seed across every custody model.',
        ], ['what-is-bitcoin-self-custody', 'bitcoin-multisig', 'collaborative-custody-bitcoin']),
        'risks-of-holding-cash-in-a-bank' => dk_article('Risks of holding cash in a bank', 'self-custody', 'Bank deposits are convenient and often insured, but they carry inflation, freeze and policy risks. Bitcoin self-custody is a different trade-off, not a simple replacement.', [
            'Bank deposits carry counterparty and policy risk.',
            'Deposit insurance has limits and does not cover every loss.',
            'Bitcoin is volatile; it is not a cash equivalent.',
        ], [
            'A bank deposit is a liability of the bank. Deposit insurance protects many accounts up to a limit, but it does not cover fraud, certain business accounts or losses above the cap. Banks can also restrict withdrawals during a crisis.',
            'Cash loses purchasing power when inflation is high. Bitcoin has a fixed supply schedule, but its market value is volatile. It can fall sharply in the short term, so it is not a substitute for an emergency fund.',
            'The useful question is not “which is safer?” but “which risk can I carry?” Keep enough cash for near-term needs, and treat Bitcoin as a volatile asset you can hold through drawdowns.',
        ], [
            'Putting emergency savings in Bitcoin.',
            'Assuming deposit insurance covers every account type.',
            'Ignoring tax and reporting rules when moving between cash and Bitcoin.',
        ], ['what-is-bitcoin-self-custody', 'what-gives-bitcoin-value', 'bitcoin-custody-options']),
        'why-use-a-hardware-wallet' => dk_article('Why use a hardware wallet?', 'self-custody', 'A hardware signer keeps keys off your phone and computer. It signs only after you review the transaction on its own screen.', [
            'A signer isolates keys from networked devices.',
            'On-device review helps catch a malicious wallet or clipboard swap.',
            'A signer does not replace a tested backup.',
        ], [
            'A phone or computer can be compromised by malware, a malicious wallet update or a phishing site. A hardware signer keeps the keys in a separate device and requires physical approval for each signature.',
            'The screen matters. Reviewing the destination, amount, fee and change on the signer is a check against a compromised wallet that shows you one thing and builds another.',
            'A signer is not magic. You still need a private seed backup, a tested recovery plan and a clear understanding of what you are signing. The device reduces one class of risk; it does not remove all risk.',
        ], [
            'Approving a transaction without reading the signer screen.',
            'Keeping the seed in a cloud note “just in case”.',
            'Assuming a signer makes phishing impossible.',
        ], ['what-is-a-hardware-wallet', 'air-gapped-signing', 'what-is-a-psbt']),
        'how-bitcoin-wallets-work' => dk_article('How Bitcoin wallets work', 'how-bitcoin-works', 'A wallet derives keys from a seed, creates addresses and tracks UTXOs. It builds transactions and asks the signer to authorize them.', [
            'A seed derives many keys and addresses.',
            'A wallet tracks UTXOs, not a single balance number.',
            'Watch-only wallets hold public data and cannot spend.',
        ], [
            'A wallet starts with a seed or a private key. From that root, it derives a tree of keys and addresses. Each address can receive Bitcoin. The wallet scans the chain for outputs that belong to those addresses.',
            'When you send, the wallet selects UTXOs as inputs, creates outputs for the recipient and change, and calculates a fee. It then asks the signer to approve the transaction.',
            'A watch-only wallet imports a descriptor or xpub. It can show balances and build transactions, but it cannot sign. That separation is the basis of a hardware-signer workflow.',
        ], [
            'Importing a seed into a watch-only wallet when a descriptor is enough.',
            'Assuming a zero balance means funds are lost when the derivation path is wrong.',
            'Using a wallet that does not let you verify addresses on the signer.',
        ], ['what-is-a-seed-phrase', 'bitcoin-derivation-paths', 'what-is-a-psbt']),
        'bitcoin-private-key' => dk_article('Bitcoin private keys', 'how-bitcoin-works', 'A private key is a secret number that signs transactions. A seed phrase is a backup of the master key material.', [
            'A private key authorizes spending.',
            'A seed phrase encodes the master key in words.',
            'Anyone with the key or seed can move the funds.',
        ], [
            'A private key is a large random number. A wallet uses it to create signatures. A valid signature proves control without revealing the key.',
            'A seed phrase is a human-readable backup of the master key. From one seed, a wallet derives many private keys. That is why a seed backup is so powerful and so sensitive.',
            'A hardware signer keeps the key material inside the device. The host computer never sees it. The signer releases only signatures after you approve.',
        ], [
            'Sharing a private key or seed to “recover” a wallet.',
            'Saving a seed in a screenshot or cloud note.',
            'Reusing one key across unrelated wallets.',
        ], ['private-keys-and-public-keys', 'what-is-a-seed-phrase', 'what-is-a-hardware-wallet']),
        'public-key-cryptography-bitcoin' => dk_article('Public-key cryptography in Bitcoin', 'how-bitcoin-works', 'Bitcoin uses key pairs: a private key signs, a public key verifies. Addresses are derived from public keys.', [
            'A signature proves control without revealing the private key.',
            'A public key is derived from the private key.',
            'An address is a hashed and encoded form of public key data.',
        ], [
            'Public-key cryptography uses two related keys. The private key signs a message or transaction. The public key verifies the signature. Anyone can verify; only the key holder can sign.',
            'Bitcoin derives public keys from private keys using elliptic-curve math. Addresses are shorter, encoded forms of public key or script data. A signature and the public key let nodes check that a spend is authorized.',
            'A hardware signer performs the signing inside the device. The host builds the transaction and receives the signature, but never sees the private key.',
        ], [
            'Confusing a public key with a private key.',
            'Posting an xpub or descriptor without understanding privacy loss.',
            'Trusting a “signature” from a website that never asks your device to sign.',
        ], ['private-keys-and-public-keys', 'what-is-a-bitcoin-address', 'bitcoin-hash-functions']),
        'what-is-a-bitcoin-address' => dk_article('What is a Bitcoin address?', 'how-bitcoin-works', 'An address is a destination for a payment. It encodes public key or script data. Sharing an address does not let someone spend your coins.', [
            'An address tells senders where to send Bitcoin.',
            'It is derived from public key or script data, not the private key.',
            'Verify the address on your signer before you share it.',
        ], [
            'An address is a short string that encodes a destination. It can represent a single public key or a script, such as a multisig policy. Wallets generate new addresses to improve privacy.',
            'An address is not a private key. Sharing it lets someone send you Bitcoin. It does not let them spend. However, sharing many addresses can link your activity, so use fresh addresses where possible.',
            'A clipboard swap or malicious wallet can replace an address. Always compare the address on the signer screen with the one you intend to use.',
        ], [
            'Using an old address for every payment.',
            'Trusting an address copied from an email or chat without verification.',
            'Confusing an address with a wallet backup.',
        ], ['public-key-cryptography-bitcoin', 'bitcoin-address-reuse', 'verify-address-ownership']),
        'bitcoin-hash-functions' => dk_article('Bitcoin hash functions', 'how-bitcoin-works', 'A hash turns data into a fixed-length fingerprint. Bitcoin uses hashes for addresses, block headers, transaction IDs and proof of work.', [
            'A hash is a one-way fingerprint of data.',
            'A small change produces a completely different hash.',
            'Bitcoin uses SHA-256 and RIPEMD-160 in different places.',
        ], [
            'A cryptographic hash takes any input and returns a fixed-size output. It is easy to compute and hard to reverse. Changing one character changes the output completely.',
            'Bitcoin uses hashes to identify transactions and blocks, to derive addresses and to secure proof of work. Miners repeatedly hash block headers until they find a value below a target.',
            'When you verify a download, you compare a SHA-256 hash. The same idea protects release files: a small change to the file produces a different hash.',
        ], [
            'Treating a hash as encryption; it is not reversible.',
            'Comparing only the first few characters of a hash.',
            'Using an online hash tool with a real seed or private key.',
        ], ['what-is-a-bitcoin-address', 'verification', 'what-is-a-seed-phrase']),
        'what-is-a-seed-phrase' => dk_article('What is a seed phrase?', 'how-bitcoin-works', 'A seed phrase is a list of words that backs up a wallet’s master key. Anyone who has the words can restore the wallet and spend the funds.', [
            'A seed phrase is a backup of the master key material.',
            'A 12- or 24-word BIP-39 seed is standard across many wallets.',
            'Keep the seed private, offline and backed up in more than one place.',
        ], [
            'A seed phrase encodes a large random number as words from a fixed list. A wallet uses it to derive every key and address in the wallet. Restoring the words on a compatible signer restores the wallet.',
            'A 24-word seed has more entropy than a 12-word seed. Both are standard. The right choice depends on your backup plan and the devices you use.',
            'A seed is not a password you can reset. If you lose it, you lose access. If someone else finds it, they can spend. Treat it like the keys to a safe, not like a login.',
        ], [
            'Typing a seed into a website to “check” it.',
            'Storing a seed photo in the cloud.',
            'Using a seed someone else generated for you.',
        ], ['how-to-store-seed-phrase', 'master-seed', 'bitcoin-passphrase']),
        'bitcoin-derivation-paths' => dk_article('Bitcoin derivation paths', 'how-bitcoin-works', 'A derivation path tells a wallet which branch of keys to use. Different address types use different paths.', [
            'A path is a sequence of numbers that selects a key branch.',
            'BIP-84 is common for native SegWit; BIP-86 for Taproot.',
            'The wrong path can make a funded wallet look empty.',
        ], [
            'A seed can derive millions of keys. A derivation path is a standard route through that tree. It usually starts with the purpose, coin type, account, change and address index.',
            'Different address types use different purposes. BIP-84 is common for native SegWit. BIP-86 is used for Taproot. A wallet that looks at the wrong path will not see the funds.',
            'When you restore a seed, choose the same script type and path as the original wallet. Record the path and fingerprint so future recovery is easier.',
        ], [
            'Restoring a seed with the wrong path and assuming the funds are gone.',
            'Mixing address types in one wallet without recording what you used.',
            'Sharing a descriptor without understanding what it reveals.',
        ], ['how-bitcoin-wallets-work', 'what-is-a-bitcoin-address', 'paths']),
        'what-is-a-hardware-wallet' => dk_article('What is a hardware wallet?', 'hardware-wallets', 'A hardware wallet is a dedicated device that keeps keys offline and signs transactions after you approve them on the device.', [
            'A signer keeps keys separate from your phone or computer.',
            'It signs only after on-device approval.',
            'A signer needs a tested backup and a compatible wallet.',
        ], [
            'A hardware wallet, or signer, stores key material in a dedicated device. It connects to a phone or computer only to share public data and signed transactions. The host never sees the private key.',
            'The device screen is a key security feature. It lets you check the destination, amount, fee and change before you approve. A signer without a screen gives you less to verify.',
            'A signer is part of a system. You also need compatible wallet, a private seed backup and a recovery plan. The device reduces risk; it does not remove the need to learn the workflow.',
        ], [
            'Approving transactions without reading the device screen.',
            'Using a signer with a seed that was generated on a website.',
            'Skipping the recovery drill.',
        ], ['why-use-a-hardware-wallet', 'hot-wallet-vs-cold-wallet', 'air-gapped-signing']),
        'hot-wallet-vs-cold-wallet' => dk_article('Hot wallet vs cold wallet', 'hardware-wallets', 'A hot wallet is connected to the internet. A cold wallet keeps keys offline. The difference is where the keys live and how they sign.', [
            'Hot wallets are convenient for small, frequent amounts.',
            'Cold wallets keep keys offline and sign after review.',
            'A cold wallet is not automatically safe if your backup is exposed.',
        ], [
            'A hot wallet runs on a phone or computer that is online. It is convenient for small payments and daily use. Because the keys are on a networked device, malware and phishing are a larger concern.',
            'A cold wallet keeps keys on an offline signer. You build a transaction on a connected device, move it to the signer, review it and sign. The keys never touch the internet.',
            'The line is not absolute. A signer connected by USB is still offline for key storage, but the host is online. An air-gapped signer avoids a direct data connection. Choose the workflow that matches the amount and your patience.',
        ], [
            'Keeping long-term savings in a hot wallet for convenience.',
            'Assuming “cold” means the backup is automatically secure.',
            'Using a cold wallet without testing recovery.',
        ], ['what-is-a-hardware-wallet', 'air-gapped-signing', 'what-is-a-psbt']),
        'air-gapped-signing' => dk_article('Air-gapped signing', 'hardware-wallets', 'Air-gapped signing moves transactions between an offline signer and a connected wallet using QR, MicroSD, NFC or USB without giving the signer an internet connection.', [
            'The signer never joins the internet.',
            'PSBTs move by QR, MicroSD, NFC or USB.',
            'The signer still parses untrusted data; review every field.',
        ], [
            'An air gap is a physical separation from the network. You build a transaction on a connected wallet, move the unsigned PSBT to the signer, review and sign it, then move the signed PSBT back.',
            'QR, MicroSD, NFC and USB are different transport paths. QR is visual and works well with phones. MicroSD is a classic sneakernet. NFC is short-range. USB is direct. Each has trade-offs in convenience and exposure.',
            'An air gap removes a network attack path. It does not make the signer immune to malicious transaction data. Always check the destination, amount, fee and change on the signer screen.',
        ], [
            'Signing a PSBT without checking the change address.',
            'Using a MicroSD card from an untrusted source.',
            'Assuming an air gap protects a seed that is photographed or stored online.',
        ], ['what-is-a-psbt', 'air-gap-signing-methods', 'what-is-a-hardware-wallet']),
        'bitcoin-software-wallet' => dk_article('Bitcoin wallets', 'hardware-wallets', 'Wallets build transactions, show balances and broadcast. With a hardware signer, they hold only public data.', [
            'Wallets are the coordinator in a signer workflow.',
            'A watch-only wallet cannot spend without the signer.',
            'Download compatible wallet from the official source.',
        ], [
            'A wallet runs on a phone or computer. It tracks addresses, shows balances, builds transactions and broadcasts them. With a hardware signer, it imports a watch-only descriptor instead of a seed.',
            'The signer and the wallet communicate through PSBTs. The wallet builds the transaction, the signer approves it, and the wallet broadcasts the signed result. You can change compatible wallet without changing the signer.',
            'Choose a wallet that supports your platform, transports and multisig needs. Download it from the official site and verify the release where possible.',
        ], [
            'Typing a seed into a wallet when a watch-only import is enough.',
            'Downloading a wallet from an ad or a mirror.',
            'Using a wallet that does not let you verify addresses on the signer.',
        ], ['what-is-a-psbt', 'wallet-software', 'what-is-a-hardware-wallet']),
        'bitcoin-multisig' => dk_article('Bitcoin multisig', 'hardware-wallets', 'Multisig requires more than one key to spend. A 2-of-3 wallet needs two of three keys. It adds redundancy and removes a single point of failure.', [
            'Multisig splits spending authority across multiple keys.',
            'A threshold, such as 2-of-3, defines how many keys are needed.',
            'Recovery is more complex; test it before you rely on it.',
        ], [
            'A multisig wallet defines a set of keys and a threshold. A 2-of-3 wallet needs any two of three keys to spend. No single key can move funds alone.',
            'Multisig can reduce single-device failure and make theft harder. It also adds setup work: each signer must register the wallet, and each spend needs the required signatures.',
            'The recovery plan matters as much as the setup. Store the wallet descriptor, keep keys in separate places and test recovery with the exact threshold before you hold meaningful funds.',
        ], [
            'Creating a multisig wallet without registering every signer.',
            'Keeping all keys in one place.',
            'Assuming multisig is safer without testing recovery.',
        ], ['2-of-3-multisig', 'collaborative-custody-bitcoin', 'what-is-a-psbt']),
        '2-of-3-multisig' => dk_article('2-of-3 multisig', 'hardware-wallets', 'A 2-of-3 wallet needs two of three keys to spend. It is a common balance between redundancy and complexity.', [
            'Any two keys can spend; one key cannot.',
            'Keep the three keys in separate places.',
            'Test a spend and a recovery drill before you rely on it.',
        ], [
            'In a 2-of-3 wallet, three keys are created and a threshold of two is set. You can lose one key and still spend with the other two. A thief who finds one key cannot move funds alone.',
            'The keys should live in separate places. For example, one on a signer at home, one on a signer in another location and one with a trusted collaborator or service. The exact arrangement depends on your threat model.',
            'Setup requires a coordinator and registration on each signer. Test a small spend with two keys and a recovery drill with the backup plan. A multisig wallet you cannot recover is not safer.',
        ], [
            'Keeping two keys in the same drawer.',
            'Skipping the registration file on one signer.',
            'Never testing recovery with two keys.',
        ], ['bitcoin-multisig', 'collaborative-custody-bitcoin', 'multisig']),
        'collaborative-custody-bitcoin' => dk_article('Collaborative custody', 'hardware-wallets', 'Collaborative custody combines keys you control with a service provider’s key or recovery support. It can reduce single-point failure but adds a counterparty.', [
            'You hold at least one key; a provider holds another.',
            'A provider can help with recovery or policy, but adds dependence.',
            'Read the terms and test recovery before you rely on it.',
        ], [
            'Collaborative custody is a multisig arrangement with a service provider. You hold one or more keys, and the provider holds another. Some models use a 2-of-3 setup with a recovery key.',
            'The provider can help with guided setup, policy or recovery. That support can reduce operational mistakes. It also means you depend on the provider’s terms, solvency and cooperation.',
            'Ask who can move funds, what happens if the provider fails and how you recover without it. A collaborative setup should still have a recovery path you understand.',
        ], [
            'Assuming a provider’s recovery key removes the need for your own backup.',
            'Not reading the provider’s terms and regional limits.',
            'Keeping all recovery material with the provider.',
        ], ['bitcoin-multisig', '2-of-3-multisig', 'bitcoin-custody-options']),
        'what-is-a-psbt' => dk_article('What is a PSBT?', 'hardware-wallets', 'A Partially Signed Bitcoin Transaction is a standard file that lets a wallet and a signer pass a transaction back and forth before it is broadcast.', [
            'A PSBT carries the transaction details and signatures.',
            'The wallet builds it; the signer reviews and signs it.',
            'Always verify the destination, amount, fee and change on the signer.',
        ], [
            'A PSBT is a standardized format for a transaction that is not fully signed. It includes the inputs, outputs and any signatures collected so far. Wallets and signers use it to coordinate without sharing keys.',
            'In a typical flow, the wallet builds a PSBT. You move it to the signer by QR, MicroSD, NFC or USB. The signer parses it, shows the details and signs. The signed PSBT goes back to the wallet for broadcast.',
            'A malicious wallet can build a PSBT that pays a different address or a large fee. The signer screen is your check. Read the destination, amount, fee and change before you approve.',
        ], [
            'Signing a PSBT without checking the change output.',
            'Using a wallet that hides the fee or destination on the signer.',
            'Broadcasting a signed PSBT from a device you do not trust.',
        ], ['air-gapped-signing', 'bitcoin-software-wallet', 'ready-to-sign']),
    ];
}
