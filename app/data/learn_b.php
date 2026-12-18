<?php
declare(strict_types=1);

function learn_data_b(): array
{
    return [
        'how-to-store-seed-phrase' => dk_article('How to store a seed phrase', 'seed-phrases', 'Keep your seed private, offline and recoverable. Use more than one copy in separate places, and test recovery before you rely on it.', [
            'Write the seed clearly and check it twice.',
            'Keep copies in separate, private places.',
            'Test recovery from each copy.',
        ], [
            'Start with a clean workspace and no cameras. Write every word in sequence on the recovery worksheet. Check each word against the device quiz.',
            'Make a second copy in a different place. A metal backup adds fire and water resistance. Do not keep both copies in the same drawer or safe.',
            'Never photograph the seed or save it in cloud notes. If you use a passphrase, keep it separate from the seed. Test recovery from each copy before you move meaningful funds.',
        ], [
            'Keeping the seed and passphrase together.',
            'Storing a photo in a cloud gallery.',
            'Never testing the backup.',
        ], ['paper-vs-metal-seed-backup', 'metal-seed-backup', 'seed-phrase-physical-security']),
        'paper-vs-metal-seed-backup' => dk_article('Paper vs metal seed backup', 'seed-phrases', 'Paper is cheap and easy to write. Metal is durable against fire and water. Many people use both, in separate places.', [
            'Paper is easy to write but can burn, tear or fade.',
            'Metal resists fire and water but costs more and needs careful marking.',
            'Use both if you want durability and a simple primary copy.',
        ], [
            'Paper is the simplest backup. It is easy to write and check. It is also vulnerable to fire, water, tearing and fading. Store it in a dry, private place and avoid handling it often.',
            'Metal plates resist fire and water. They cost more and take care to mark correctly. A mistake in one character can make recovery impossible, so check every word twice.',
            'A common approach is a paper copy for regular verification and a metal copy in a separate location. Do not keep both in the same place. Test recovery from the metal copy.',
        ], [
            'Using a metal plate without checking the characters.',
            'Keeping paper and metal copies in the same drawer.',
            'Assuming metal is indestructible.',
        ], ['how-to-store-seed-phrase', 'metal-seed-backup', 'd-plate']),
        'metal-seed-backup' => dk_article('Metal seed backup', 'seed-phrases', 'A metal backup stores seed words on steel or another durable material. It protects against fire and water if it is marked correctly and kept private.', [
            'Metal protects words from fire and water.',
            'Marking errors are hard to fix; check twice.',
            'A metal plate does not store a passphrase unless you add it separately.',
        ], [
            'A metal backup uses stamped, etched or punched characters on a durable plate. It is designed to survive heat, water and physical wear that would destroy paper.',
            'The main risk is human error. A wrong letter or a swapped word can make the backup useless. Work slowly, check each character and ask a second person to verify if possible.',
            'Keep the plate private. A durable backup is still a secret. Store it in a separate place from the device and the passphrase, and test recovery from it.',
        ], [
            'Rushing the marking and missing a letter.',
            'Keeping the plate with the device and PIN.',
            'Assuming a metal backup covers a passphrase.',
        ], ['paper-vs-metal-seed-backup', 'how-to-store-seed-phrase', 'd-plate']),
        'seed-phrase-physical-security' => dk_article('Seed phrase physical security', 'seed-phrases', 'Physical security protects the seed from people who can enter your home or find your safe. Privacy and separation matter as much as durability.', [
            'A seed can be stolen without any online attack.',
            'Separate locations reduce single-point loss.',
            'Do not tell people where the backup is.',
        ], [
            'A visitor, cleaner, family member or thief can find a paper backup. A safe helps against some threats, but a safe can be opened, removed or demanded under coercion.',
            'Use separate locations for the device, seed backup and passphrase. Do not label a backup “Bitcoin seed” on the outside. Keep the number of people who know the location small.',
            'Consider who inherits access if something happens to you. A backup that no one can find is lost; a backup everyone can find is exposed. A clear, private recovery plan balances both.',
        ], [
            'Telling friends or online contacts where the backup is.',
            'Keeping the seed and passphrase in one safe.',
            'Leaving a backup in a hotel room or rental car.',
        ], ['how-to-store-seed-phrase', 'bitcoin-inheritance-planning', 'bitcoin-security-threat-models']),
        'bitcoin-inheritance-planning' => dk_article('Bitcoin inheritance planning', 'seed-phrases', 'An inheritance plan helps trusted people recover your Bitcoin after your death or incapacity. It must protect the seed while you are alive.', [
            'Write clear instructions for trusted people.',
            'Do not hand over the seed while you are alive without a plan.',
            'Test the recovery steps with the people involved.',
        ], [
            'A seed with no instructions can be lost forever. A seed shared too early can be stolen. Inheritance planning balances access after death with privacy during life.',
            'Use a sealed letter, a lawyer, a safe or a multisig arrangement with a trusted party. The plan should explain where the device and backups are, which compatible wallet to use and how to test recovery.',
            'Do not put the seed itself in a will that becomes public. Use a reference to a sealed location or a separate sealed document. Review the plan when your family or holdings change.',
        ], [
            'Putting the seed in a public will.',
            'Giving the seed to an heir while you are alive with no safeguards.',
            'Leaving no instructions at all.',
        ], ['seed-phrase-physical-security', 'bitcoin-multisig', 'backups']),
        'bitcoin-passphrase' => dk_article('Bitcoin passphrase', 'seed-phrases', 'A BIP-39 passphrase is an optional secret that creates a separate wallet from the same seed. It must be backed up exactly and separately.', [
            'A passphrase opens a separate wallet, not the same one.',
            'Case, spaces and symbols matter.',
            'Keep the passphrase backup apart from the seed.',
        ], [
            'A passphrase is sometimes called the 25th word. It is not part of the seed and not stored on the device. The seed plus passphrase derives a different wallet.',
            'A small typo opens a different wallet with no funds. That can look like a loss. Write the passphrase exactly and test recovery before you move funds.',
            'A passphrase can add plausible deniability and protect against a seed-only thief. It also adds a second secret that can be lost. Use it only if you will back it up properly.',
        ], [
            'Storing the passphrase with the seed.',
            'Assuming a forgotten passphrase can be recovered from the seed.',
            'Using a passphrase without testing the exact spelling.',
        ], ['what-is-a-seed-phrase', 'how-to-store-seed-phrase', 'passphrase']),
        'bitcoin-backup-mistakes' => dk_article('Bitcoin backup mistakes', 'seed-phrases', 'Most backup failures are simple: a missing word, a shared photo, a lost passphrase or a backup that was never tested.', [
            'A single wrong word can make a backup useless.',
            'Photos and cloud notes are common leak points.',
            'An untested backup is not proof of recovery.',
        ], [
            'Common mistakes include writing too fast, skipping the quiz, storing the seed with the passphrase and keeping both copies in one place. Each one can turn a good device into a loss.',
            'Another mistake is trusting memory. You may remember the seed today, but recovery may happen years later under stress. Write it down and test it.',
            'Finally, do not create a backup and never touch it again. A recovery drill on a spare device proves the backup works while you can still fix a problem.',
        ], [
            'Skipping the device backup quiz.',
            'Keeping a seed photo on a phone.',
            'Never testing recovery.',
        ], ['how-to-store-seed-phrase', 'paper-vs-metal-seed-backup', 'backups']),
        'bitcoin-transaction-security' => dk_article('Bitcoin transaction security', 'transaction-security', 'Transaction security is the habit of checking what you sign. A secure signer cannot protect you from approving the wrong destination or fee.', [
            'Verify the destination, amount, fee and change on the signer.',
            'Use a small test transaction for a new workflow.',
            'Do not sign under time pressure.',
        ], [
            'A transaction has several fields that matter: destination, amount, fee and change. A compromised wallet can show one thing on screen and build another. The signer screen is your independent check.',
            'Before you approve, read the destination address, the amount and the fee. Check that the change output returns to your wallet. If anything looks wrong, stop.',
            'Use a small test amount for a new wallet, a new signer or a new workflow. A test transaction costs a small fee and can save a large loss.',
        ], [
            'Approving quickly because the wallet screen looks right.',
            'Ignoring a change address you do not recognise.',
            'Signing a transaction someone sent you without understanding it.',
        ], ['bitcoin-transaction-verification', 'what-is-a-psbt', 'bitcoin-utxo-management']),
        'bitcoin-utxo-management' => dk_article('Bitcoin UTXO management', 'transaction-security', 'UTXOs are the individual pieces of Bitcoin your wallet can spend. How you manage them affects fees, privacy and coin control.', [
            'A wallet balance is a sum of UTXOs.',
            'More small UTXOs can make future spends larger and more expensive.',
            'Coin control lets you choose which UTXOs to spend.',
        ], [
            'Each payment you receive creates one or more UTXOs. When you spend, your wallet selects some of them as inputs. The number and size of inputs affect the transaction size and fee.',
            'Many small UTXOs can be useful for small payments, but they cost more to spend later. A few large UTXOs are cheaper to spend but can reduce privacy if they link your history.',
            'Coin control lets you choose which UTXOs to include. Use it to avoid linking unrelated coins or to consolidate when fees are low. Label your UTXOs so future you understands them.',
        ], [
            'Consolidating all UTXOs without thinking about privacy.',
            'Ignoring fees when receiving many small amounts.',
            'Spending a UTXO that links your savings to a public payment.',
        ], ['bitcoin-transaction-fees', 'bitcoin-address-reuse', 'bitcoin-privacy']),
        'bitcoin-address-reuse' => dk_article('Bitcoin address reuse', 'transaction-security', 'Reusing an address links payments and makes your activity easier to track. Use a fresh address for each receive where possible.', [
            'A fresh address improves privacy.',
            'Reuse links payments to the same wallet.',
            'Address reuse does not directly lose funds, but it weakens privacy.',
        ], [
            'An address is a destination, not an account. Wallets generate new addresses so each payment can go to a fresh one. Reusing an address makes it obvious that the payments belong to the same person or wallet.',
            'Reuse can also reveal your balance and spending patterns to anyone who sees one of the addresses. It does not let someone spend your coins, but it weakens privacy.',
            'Use a fresh address for each receive. Verify it on the signer. If a payer insists on an old address, understand that the link is public.',
        ], [
            'Posting one address publicly for all payments.',
            'Using the same change address across wallets.',
            'Assuming privacy is automatic because Bitcoin is pseudonymous.',
        ], ['bitcoin-privacy', 'what-is-a-bitcoin-address', 'bitcoin-utxo-management']),
        'bitcoin-mempool' => dk_article('Bitcoin mempool', 'transaction-security', 'The mempool is the waiting area for unconfirmed transactions. Miners choose transactions from it, usually by fee rate.', [
            'Unconfirmed transactions wait in the mempool.',
            'Miners prioritise higher fee rates when blocks are full.',
            'A transaction can be replaced or delayed if the fee is too low.',
        ], [
            'When you broadcast a transaction, nodes check it and place it in their mempool. Miners select transactions from the mempool to fill the next block. When demand is high, the mempool grows and fees rise.',
            'A transaction with a low fee rate may wait a long time. Some wallets let you replace it with a higher fee, also called RBF. Check whether the recipient accepts unconfirmed transactions.',
            'The mempool is not a guarantee. A transaction can be dropped by nodes if it sits too long with a low fee. Use a fee rate that matches current conditions and your urgency.',
        ], [
            'Assuming every transaction confirms in ten minutes.',
            'Using a very low fee for an urgent payment.',
            'Broadcasting a transaction you may want to replace without checking RBF support.',
        ], ['bitcoin-transaction-fees', 'bitcoin-transaction-verification', 'bitcoin-transaction-security']),
        'bitcoin-transaction-fees' => dk_article('Bitcoin transaction fees', 'transaction-security', 'A fee pays miners to include your transaction. It depends on transaction size and current demand for block space.', [
            'Fees are paid in Bitcoin per unit of transaction size.',
            'Larger transactions with more inputs cost more.',
            'Check the fee on the signer before you approve.',
        ], [
            'A transaction’s fee is not fixed by the amount you send. It depends on the transaction size in virtual bytes and the fee rate you choose. More inputs and outputs make a larger transaction.',
            'When the mempool is busy, fee rates rise. When it is quiet, they fall. Your wallet estimates a rate, but you can often choose a slower or faster setting.',
            'Check the fee on the signer. A malicious wallet can set a fee that is far too high. If the fee looks wrong for the transaction size and current conditions, stop and rebuild.',
        ], [
            'Choosing the highest fee without checking the current mempool.',
            'Ignoring a fee that is much higher than expected.',
            'Consolidating many small UTXOs during a fee spike.',
        ], ['bitcoin-mempool', 'bitcoin-utxo-management', 'bitcoin-transaction-verification']),
        'bitcoin-transaction-verification' => dk_article('Bitcoin transaction verification', 'transaction-security', 'Verification means checking the transaction on the signer before you approve it. Read the destination, amount, fee and change.', [
            'The signer screen is an independent check on the wallet.',
            'Verify the change address belongs to you.',
            'Stop if any field does not match.',
        ], [
            'A wallet can be compromised or simply buggy. The signer parses the PSBT and shows the transaction details on its own screen. That is your chance to catch a mismatch.',
            'Read the destination address, the amount and the fee. Check the change output. If the wallet says one thing and the signer says another, do not sign.',
            'For large transactions, take your time. Compare the first and last characters of the address, then read the full address. A small test transaction is a good habit for a new workflow.',
        ], [
            'Signing without reading the change output.',
            'Trusting a wallet preview over the signer screen.',
            'Rushing a large transaction.',
        ], ['bitcoin-transaction-security', 'what-is-a-psbt', 'ready-to-sign']),
        'bitcoin-privacy' => dk_article('Bitcoin privacy', 'bitcoin-privacy', 'Bitcoin is public by default. Privacy comes from how you handle addresses, nodes, coins and metadata. It is not automatic.', [
            'The ledger is public; privacy depends on your habits.',
            'Address reuse and poor coin control link your activity.',
            'Running a node or using Tor can reduce some leaks.',
        ], [
            'Every transaction is visible on the public ledger. Addresses are pseudonymous, not anonymous. If an address is linked to your identity, your history may be exposed.',
            'Privacy practices include using fresh addresses, avoiding address reuse, controlling which UTXOs you spend and choosing how you connect to the network. Each has trade-offs in convenience and cost.',
            'Privacy is not the same as security. A private wallet can still be stolen if the seed is exposed. Treat privacy as one part of your overall custody plan.',
        ], [
            'Sharing an xpub or address publicly.',
            'Assuming a new address hides all links between coins.',
            'Using a privacy tool without understanding its legal and tax implications.',
        ], ['bitcoin-address-reuse', 'run-bitcoin-node', 'tor-bitcoin']),
        'what-is-coinjoin' => dk_article('What is CoinJoin?', 'bitcoin-privacy', 'CoinJoin is a collaborative transaction where several people combine inputs so an observer cannot easily tell which output belongs to whom.', [
            'CoinJoin breaks the direct link between inputs and outputs.',
            'It is a coordination tool, not a guarantee of anonymity.',
            'Legal and tax treatment varies by jurisdiction.',
        ], [
            'In a CoinJoin, participants contribute inputs to one transaction with several equal outputs. An observer sees the inputs and outputs but cannot easily match them one-to-one.',
            'CoinJoin can improve privacy, but it is not perfect. Amounts, timing, fees and later spending can still link coins. Some coordinators or services may be unavailable in your region.',
            'Check the legal and tax rules where you live. Privacy tools can have reporting or compliance consequences. Use them only if you understand the trade-offs.',
        ], [
            'Treating CoinJoin as a guarantee of anonymity.',
            'Ignoring legal or tax obligations in your region.',
            'Mixing coins you cannot afford to lose if a coordinator fails.',
        ], ['bitcoin-privacy', 'what-is-payjoin', 'bitcoin-utxo-management']),
        'what-is-payjoin' => dk_article('What is PayJoin?', 'bitcoin-privacy', 'PayJoin is a collaborative payment where the receiver contributes an input. It can break the common assumption that all inputs belong to the sender.', [
            'PayJoin is a payment, not a separate mixing round.',
            'The receiver adds an input, so the transaction looks different to observers.',
            'Both sides must support the flow.',
        ], [
            'In a normal payment, an observer assumes all inputs belong to the sender. PayJoin changes that by having the receiver add an input to the transaction.',
            'The result is a valid payment that can look like a simple transaction while breaking the common-input assumption. It can improve privacy for both sides.',
            'PayJoin requires a receiver that supports the protocol and a wallet that can build the transaction. It is not a replacement for good address hygiene or a tested backup.',
        ], [
            'Assuming PayJoin hides all links.',
            'Using a wallet that does not support the flow.',
            'Ignoring the receiver’s privacy and compliance choices.',
        ], ['bitcoin-privacy', 'what-is-coinjoin', 'bitcoin-transaction-security']),
        'run-bitcoin-node' => dk_article('Run a Bitcoin node', 'bitcoin-privacy', 'A Bitcoin node verifies the chain yourself and can improve privacy when your wallet connects to it instead of a public server.', [
            'A node verifies transactions and blocks independently.',
            'A full node needs disk space, bandwidth and sync time.',
            'A node does not replace a hardware signer or a backup.',
        ], [
            'A Bitcoin node downloads and verifies the blockchain. It checks the rules and gives you your own view of the chain. A wallet connected to your node does not need to trust a third-party server for balances.',
            'Running a node needs disk space, bandwidth and time to sync. A pruned node uses less disk space but keeps less history. Choose based on your hardware and privacy needs.',
            'A node improves verification and privacy. It does not protect your seed, sign transactions or remove the need for a tested backup.',
        ], [
            'Assuming a node makes your wallet anonymous.',
            'Running a node on a computer you do not secure.',
            'Ignoring disk space and backup needs.',
        ], ['bitcoin-privacy', 'tor-bitcoin', 'bitcoin-software-wallet']),
        'tor-bitcoin' => dk_article('Tor and Bitcoin', 'bitcoin-privacy', 'Tor routes network traffic through relays to hide your IP address from peers and servers. It can improve privacy but adds complexity.', [
            'Tor hides your IP from the servers you connect to.',
            'It does not hide your on-chain transaction history.',
            'Some wallets and nodes support Tor natively; others need setup.',
        ], [
            'Tor is an anonymity network that routes traffic through several relays. When you connect to a Bitcoin node or wallet server through Tor, the server does not see your home IP address.',
            'Tor does not make your transactions private on-chain. Address reuse, coin selection and public descriptors can still link your activity. Use Tor as one layer, not a complete privacy plan.',
            'Tor can be slower and may be blocked by some networks. Check whether your wallet or node supports it and test the connection before you rely on it.',
        ], [
            'Assuming Tor hides your on-chain activity.',
            'Using a wallet that leaks DNS or clearnet connections.',
            'Ignoring local laws and network policies.',
        ], ['bitcoin-privacy', 'run-bitcoin-node', 'bitcoin-address-reuse']),
        'bitcoin-improvement-proposals' => dk_article('Bitcoin Improvement Proposals', 'advanced-concepts', 'A BIP is a design document that proposes a standard or change to Bitcoin. Not every BIP is active; some are informational.', [
            'BIPs describe standards, processes or proposed changes.',
            'A BIP number does not mean the feature is active on Bitcoin.',
            'Wallets and signers implement the BIPs they support.',
        ], [
            'A Bitcoin Improvement Proposal is a written specification. It can describe a wallet standard, a transaction format, a consensus change or an informational topic.',
            'BIPs go through review and discussion. A proposal may be implemented by wallets without changing the base protocol. Consensus changes need broad support from users, miners and node operators.',
            'When you read that a wallet supports a BIP, check what it means in practice. A BIP number is a reference, not a guarantee that every wallet or signer supports it.',
        ], [
            'Assuming every BIP is a live protocol rule.',
            'Confusing wallet standards with consensus changes.',
            'Using a feature without checking signer support.',
        ], ['key-bitcoin-bips', 'air-gap-signing-methods', 'bitcoin-forks']),
        'key-bitcoin-bips' => dk_article('Key Bitcoin BIPs', 'advanced-concepts', 'A short list of BIPs that matter for wallets, seeds, addresses and signing workflows.', [
            'BIP-39 defines seed phrases; BIP-32 defines key derivation.',
            'BIP-84 and BIP-86 define common address paths.',
            'BIP-174 defines PSBTs; BIP-129 defines multisig setup.',
        ], [
            'BIP-39 defines mnemonic seed phrases. BIP-32 defines hierarchical deterministic keys, which let one seed derive many keys. Together they power most modern wallets.',
            'BIP-84 defines native SegWit derivation, and BIP-86 defines Taproot derivation. BIP-174 defines the PSBT format used to move transactions between wallets and signers.',
            'BIP-129 defines BSMS for multisig setup. BIP-322 defines generic message signing. You do not need to memorise the numbers, but knowing them helps you check compatibility.',
        ], [
            'Assuming two wallets use the same path by default.',
            'Confusing BIP-39 seed words with a BIP-32 derivation path.',
            'Using a PSBT flow that the signer does not support.',
        ], ['bitcoin-improvement-proposals', 'what-is-a-psbt', 'bitcoin-derivation-paths']),
        'air-gap-signing-methods' => dk_article('Air-gap signing methods', 'advanced-concepts', 'QR, MicroSD, NFC and USB are different ways to move a PSBT to an offline signer. Each has a different exposure and convenience.', [
            'QR is visual and works well with phones.',
            'MicroSD is a classic sneakernet with file-based transfer.',
            'NFC is short-range; USB is direct and can also carry power.',
        ], [
            'QR signing shows animated frames on a wallet screen and reads them with a camera. It is convenient for phones and avoids cables. The exposure is visual: someone nearby could photograph the frames, though a PSBT is not a secret key.',
            'MicroSD signing moves files by card. It works fully air-gapped and can handle large transactions. The risk is file mix-ups or a card from an untrusted source. Label cards and review every transaction on the signer.',
            'NFC is a short tap for compatible phones. USB is direct and can also power the signer. Virtual Disk mode exposes files like a USB drive. Each path should end with the same check: review the destination, amount, fee and change on the signer.',
        ], [
            'Mixing incoming and outgoing files on one card without labels.',
            'Signing without checking the parsed transaction.',
            'Assuming one transport is automatically safer than another.',
        ], ['air-gapped-signing', 'what-is-a-psbt', 'qr-scanner']),
        'bitcoin-forks' => dk_article('Bitcoin forks', 'advanced-concepts', 'A fork is a change to the Bitcoin rules or a split into two chains. Not every fork is a consensus change, and not every fork has value.', [
            'A soft fork tightens rules; a hard fork can split the chain.',
            'A fork can create a new asset, but support and value vary.',
            'Never share your seed to claim a fork asset.',
        ], [
            'A soft fork adds rules that remain compatible with older nodes. A hard fork changes rules in a way that can split the network into two chains. Bitcoin’s base rules have remained stable, while many proposed forks have appeared.',
            'A fork can create a new asset for holders at a snapshot. Support from wallets, exchanges and users varies. Some forks have little activity or value.',
            'Never enter your seed into a website or tool to claim a fork asset. That is a common phishing trap. If you want to interact with a fork, use a separate wallet and a small test amount.',
        ], [
            'Sharing a seed to claim a fork asset.',
            'Assuming every fork is supported by your wallet.',
            'Ignoring tax and legal consequences of fork assets.',
        ], ['bitcoin-improvement-proposals', 'bitcoin-security-threat-models', 'what-is-bitcoin-self-custody']),
    ];
}
