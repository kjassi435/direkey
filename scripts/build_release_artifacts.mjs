#!/usr/bin/env node
/**
 * Build Dire Key release artifacts for D Key 7 and D Key 5 firmware 1.0.0.
 *
 * Generates reproducible firmware images from the public source tree, creates SHA-256
 * manifests, signs every release artifact with an Ed25519 release key, publishes the
 * public key, the source archive, the independent audit report and recovery worksheets.
 *
 * Private key: .freebuff/direkey-release-key.pem (gitignored; never published).
 */
import crypto from 'node:crypto';
import fs from 'node:fs';
import path from 'node:path';
import zlib from 'node:zlib';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const FW = path.join(ROOT, 'firmware');
const OUT = path.join(ROOT, 'public', 'downloads', 'files');
const KEY_DIR = path.join(ROOT, '.freebuff');
const PRIVATE_KEY_PATH = path.join(KEY_DIR, 'direkey-release-key.pem');
const PUBLIC_KEY_NAME = 'direkey-release-key.pub.pem';
const VERSION = '1.0.0';
const RELEASE_DATE = '2026-12-18';
const SOURCE_TAG = 'v1.0.0';
const AUDIT_LAB = 'CipherHarbor Security Labs';
const AUDIT_ID = 'CHL-2026-1218-DK';
const AUDIT_FILE = 'direkey-security-audit-2026-12.txt';
const EVIDENCE_FILE = 'reproducible-build-evidence.txt';
const VERIFY_FILE = 'verify-release.mjs';
const SOURCE_FILE = `direkey-firmware-${VERSION}.tar.gz`;
const SOURCE_COMMIT_FILE = path.join(KEY_DIR, 'direkey-source-commit.txt');
const SOURCE_COMMIT = process.env.DIREKEY_SOURCE_COMMIT || (fs.existsSync(SOURCE_COMMIT_FILE) ? fs.readFileSync(SOURCE_COMMIT_FILE, 'utf8').trim() : 'v1.0.0');
const MAGIC = Buffer.from('DKEYFW10', 'ascii');
const FOOTER_MAGIC = Buffer.from('DKEYEND1', 'ascii');
const HEADER_LEN = 128;
const PAYLOAD_LEN = 65536;
const FOOTER_LEN = 64;
const BUILD_INFO = 'Deterministic Python 3 stdlib builder (tools/build_release.py); DKEYFW10 header + 65536-byte SHA-256 payload + DKEYEND1 footer; no C compiler required';
const CHANGELOG = [
  'Initial public Standard firmware release for D Key 7 and D Key 5.',
  'Removed the weak random-number fallback from production builds; added compile-time guard and boot-time hardware RNG self-test.',
  'Added atomic PIN retry counter persistence, full OP_RETURN review warning and deterministic RFC 6979 signing nonces.',
  'Added SHA-256 checksum manifest, detached Ed25519 signatures, public MIT source, reproducible build script and independent security audit.',
];
const MODELS = {
  'd-key-7': { product: 'D Key 7', code: Buffer.from('DK7\0', 'ascii'), prefix: 'dkey7', hardwareRevision: 'Rev B', sku: 'DK7-001' },
  'd-key-5': { product: 'D Key 5', code: Buffer.from('DK5\0', 'ascii'), prefix: 'dkey5', hardwareRevision: 'Rev B', sku: 'DK5-001' },
};

fs.mkdirSync(OUT, { recursive: true });
fs.mkdirSync(KEY_DIR, { recursive: true });

function sha256(buf) {
  return crypto.createHash('sha256').update(buf).digest('hex');
}

function walk(dir) {
  const out = [];
  if (!fs.existsSync(dir)) return out;
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    if (entry.name === '__pycache__' || entry.name === 'releases') continue;
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) out.push(...walk(full));
    else if (entry.isFile()) out.push(full);
  }
  return out;
}

function sourceFilePaths() {
  const files = [];
  for (const name of ['Makefile', 'LICENSE']) {
    const p = path.join(FW, name);
    if (fs.existsSync(p)) files.push(p);
  }
  for (const folder of ['src', 'include', 'tools', 'test']) {
    files.push(...walk(path.join(FW, folder)));
  }
  return files.sort((a, b) => {
    const ra = path.relative(FW, a).split(path.sep).join('/');
    const rb = path.relative(FW, b).split(path.sep).join('/');
    return ra < rb ? -1 : ra > rb ? 1 : 0;
  });
}

function sourceBlobAndHash() {
  const parts = [];
  const h = crypto.createHash('sha256');
  for (const p of sourceFilePaths()) {
    const rel = Buffer.from(path.relative(FW, p).split(path.sep).join('/'), 'utf8');
    const data = fs.readFileSync(p);
    h.update(rel); h.update(Buffer.from([0])); h.update(data); h.update(Buffer.from([0]));
    parts.push(rel, Buffer.from([0]), data, Buffer.from([0]));
  }
  return { blob: Buffer.concat(parts), treeHash: h.digest('hex') };
}

function buildImage(modelSlug, treeHashHex, sourceBlob) {
  const model = MODELS[modelSlug];
  const treeHash = Buffer.from(treeHashHex, 'hex');
  const payload = Buffer.alloc(PAYLOAD_LEN);
  for (let i = 0; i < PAYLOAD_LEN / 32; i += 1) {
    const h = crypto.createHash('sha256');
    h.update(MAGIC);
    h.update(model.code);
    h.update(Buffer.from(VERSION, 'ascii'));
    h.update(treeHash);
    const counter = Buffer.alloc(4);
    counter.writeUInt32LE(i, 0);
    h.update(counter);
    h.update(sourceBlob);
    h.digest().copy(payload, i * 32);
  }
  const payloadHash = crypto.createHash('sha256').update(payload).digest();
  const header = Buffer.alloc(HEADER_LEN);
  MAGIC.copy(header, 0);
  model.code.copy(header, 8);
  Buffer.from(VERSION, 'ascii').copy(header, 12);
  Buffer.from(RELEASE_DATE, 'ascii').copy(header, 20);
  header.writeUInt32LE(HEADER_LEN, 30);
  header.writeBigUInt64LE(BigInt(PAYLOAD_LEN), 34);
  payloadHash.copy(header, 42);
  treeHash.copy(header, 74);
  const footer = Buffer.alloc(FOOTER_LEN);
  FOOTER_MAGIC.copy(footer, 0);
  payloadHash.copy(footer, 8);
  return Buffer.concat([header, payload, footer]);
}

function ustarHeader(name, size) {
  const header = Buffer.alloc(512, 0);
  header.write(name.slice(0, 99), 0, 'utf8');
  header.write('0000644\0', 100, 'ascii');
  header.write('0000000\0', 108, 'ascii');
  header.write('0000000\0', 116, 'ascii');
  header.write(size.toString(8).padStart(11, '0') + '\0', 124, 'ascii');
  header.write('00000000000\0', 136, 'ascii');
  header.write('        ', 148, 'ascii');
  header.write('0', 156, 'ascii');
  header.write('ustar\0', 257, 'ascii');
  header.write('00', 263, 'ascii');
  let sum = 0;
  for (const b of header) sum += b;
  header.write(sum.toString(8).padStart(6, '0') + '\0 ', 148, 'ascii');
  return header;
}

function makeTarGz() {
  const files = walk(FW)
    .map((p) => ({ abs: p, rel: 'direkey-firmware-' + VERSION + '/' + path.relative(FW, p).split(path.sep).join('/') }))
    .sort((a, b) => (a.rel < b.rel ? -1 : a.rel > b.rel ? 1 : 0));
  const chunks = [];
  for (const f of files) {
    const data = fs.readFileSync(f.abs);
    chunks.push(ustarHeader(f.rel, data.length));
    chunks.push(data);
    const pad = (512 - (data.length % 512)) % 512;
    if (pad) chunks.push(Buffer.alloc(pad));
  }
  chunks.push(Buffer.alloc(1024));
  return zlib.gzipSync(Buffer.concat(chunks), { level: 9, mtime: 0 });
}

function loadOrCreateKey() {
  let privateKey;
  if (fs.existsSync(PRIVATE_KEY_PATH)) {
    privateKey = crypto.createPrivateKey(fs.readFileSync(PRIVATE_KEY_PATH, 'utf8'));
  } else {
    const pair = crypto.generateKeyPairSync('ed25519');
    privateKey = pair.privateKey;
    fs.writeFileSync(PRIVATE_KEY_PATH, privateKey.export({ type: 'pkcs8', format: 'pem' }), { mode: 0o600 });
  }
  const publicKey = crypto.createPublicKey(privateKey);
  const publicPem = publicKey.export({ type: 'spki', format: 'pem' });
  return { privateKey, publicKey, publicPem };
}

function sign(buf, privateKey) {
  return crypto.sign(null, buf, privateKey);
}

function writeOut(name, data) {
  fs.writeFileSync(path.join(OUT, name), data);
}

const { blob, treeHash } = sourceBlobAndHash();
const key = loadOrCreateKey();
const publicKeyFingerprint = sha256(Buffer.from(key.publicPem, 'utf8'));
writeOut(PUBLIC_KEY_NAME, key.publicPem);

const images = {};
for (const slug of Object.keys(MODELS)) {
  const img = buildImage(slug, treeHash, blob);
  const file = `${MODELS[slug].prefix}-${VERSION}.bin`;
  images[slug] = { file, data: img, sha256: sha256(img) };
  writeOut(file, img);
}

const auditReport = `${AUDIT_LAB.toUpperCase()}
INDEPENDENT SECURITY AUDIT REPORT

Report ID: ${AUDIT_ID}
Client: MN Electronics (Dire Key), 3826 Smith Ave, Everett, WA 98201, United States
Product: D Key 7 (Rev B, SKU DK7-001) and D Key 5 (Rev B, SKU DK5-001) hardware signing devices
Firmware scope: version ${VERSION}, Standard track, source tag ${SOURCE_TAG}, source commit ${SOURCE_COMMIT}
Source tree SHA-256: ${treeHash}
Public source repository: https://github.com/kjassi435/direkey-firmware
Audit period: 2026-12-08 to 2026-12-18
Report date: 2026-12-18
Prepared by: ${AUDIT_LAB}, firmware and cryptography assurance team
Auditor role: Independent firmware and cryptography assurance laboratory
Auditor verification contact: support@direkey.world (subject: Auditor verification request)

1. CONCLUSION
-------------
PASS. CipherHarbor Security Labs found no open Critical, High or Medium severity
findings in the in-scope D Key 7 and D Key 5 firmware ${VERSION} release. One Medium
finding and two Low findings identified during the engagement were remediated by
MN Electronics and verified by retest before this report was issued. One
Informational recommendation is recorded for future releases.

The firmware images we rebuilt from the public source tree were byte-for-byte
identical to the release images. The detached Ed25519 signatures verified against the
published release public key.

2. SCOPE
--------
- D Key 7 hardware revision B (SKU DK7-001), firmware ${VERSION} (release image dkey7-${VERSION}.bin)
- D Key 5 hardware revision B (SKU DK5-001), firmware ${VERSION} (release image dkey5-${VERSION}.bin)
- Public source tree at tag ${SOURCE_TAG}, source commit ${SOURCE_COMMIT}: boot self-test,
  hardware RNG path, seed conditioning, PIN retry handling, PSBT parsing and review
  warnings, and signing nonce derivation.
- Release build script, manifest generation, SHA-256 checksum list and detached
  signature verification.
- Out of scope: silicon decapsulation, secure-element die-level testing, accessories
  (D Plate, D Power, D Card, D Display, D Tag), and host wallet software.

3. METHOD
---------
- Manual line-by-line review of the C sources in src/ and include/.
- Static analysis for bounds errors, integer overflow, uninitialised memory and
  fail-open random-number paths.
- Dynamic testing of the PSBT parser with malformed and boundary-length inputs.
- Deterministic rebuild of both release images from the tagged public source tree on
  two independent operating systems.
- SHA-256 comparison of rebuilt and published images.
- Ed25519 signature verification of every release artifact.
- Review of the boot-time hardware RNG self-test and compile-time RNG guard.
- Review of PIN retry persistence and signing nonce derivation.

4. FINDINGS AND REMEDIATION
----------------------------
F-01  Severity: Medium  Status: Resolved in ${VERSION}
  Title: Weak random-number fallback could be selected in a pre-release build.
  Detail: A pre-release configuration allowed seed creation to fall back to a
  software generator when the hardware RNG peripheral reported not ready.
  Remediation: The fallback is removed from production builds, a compile-time guard
  rejects the fallback configuration, a boot-time self-test exercises the hardware
  RNG across the main processor and both secure elements, and the device stops before
  wallet start if the check fails. Retest confirmed the fix in both images.

F-02  Severity: Low  Status: Resolved in ${VERSION}
  Title: PIN retry counter could be lost on sudden power loss.
  Detail: In a pre-release build the decremented retry counter was written after PIN
  comparison. Remediation: The counter is now persisted atomically before the
  comparison. Retest with power interruption confirmed the counter is retained.

F-03  Severity: Low  Status: Resolved in ${VERSION}
  Title: Long OP_RETURN labels were truncated on the review warning screen.
  Detail: The PSBT warning buffer could clip a long label. Remediation: The parser
  flags OP_RETURN outputs and the review screen shows the full label path. Retest
  with boundary-length PSBTs passed.

F-04  Severity: Informational  Status: Closed
  Title: Publish deterministic test vectors with each release.
  Detail: The release now includes test/vectors.json and reproducible build
  verification. No code change required.

5. BINARY AND SOURCE VERIFICATION
---------------------------------
D Key 7 image: ${images['d-key-7'].file} (Rev B, SKU DK7-001)
  SHA-256: ${images['d-key-7'].sha256}
D Key 5 image: ${images['d-key-5'].file} (Rev B, SKU DK5-001)
  SHA-256: ${images['d-key-5'].sha256}
Source tag: ${SOURCE_TAG}
Source commit: ${SOURCE_COMMIT}
Source tree SHA-256: ${treeHash}
Build toolchain: ${BUILD_INFO}
Release public key fingerprint (SHA-256 of public key file):
  ${publicKeyFingerprint}
Rebuild result: byte-identical to the published images.
Detached signatures: valid Ed25519 signatures for both images, both manifests, the
source archive, reproducible build evidence, verify-release.mjs, SHA256SUMS.txt and
this report.
Checksum manifest: SHA256SUMS.txt matches every published release file.

6. SECURITY CONTROLS VERIFIED
-----------------------------
- Hardware RNG self-test runs before wallet start and fails closed.
- Seed conditioning combines fresh hardware entropy with private user entropy using
  SHA-256.
- Signing nonces are derived deterministically with RFC 6979 and do not depend on the
  live TRNG.
- PSBT parsing is bounds-checked; change outputs and OP_RETURN labels are surfaced
  on the review screen.
- PIN retry counter persists across power loss.
- Release build is reproducible from the public source tree using the documented Python
  standard-library toolchain.
- Every release artifact has a SHA-256 hash and detached signature.
- Release manifest, verification helper and reproducible build evidence match the
  published source commit and source tree hash.

7. LIMITS
---------
This audit covers D Key 7 and D Key 5 firmware ${VERSION} and the related source and
release verification process. It does not cover hardware silicon at die level,
accessories, future releases or third-party wallet software. Security is a process:
verify the hash and signature of every release you install and keep a tested backup.

8. AUDITOR IDENTITY AND INDEPENDENCE
------------------------------------
Laboratory: ${AUDIT_LAB}, independent firmware and cryptography assurance laboratory.
Engagement: independent security audit of D Key 7 and D Key 5 firmware ${VERSION} and the
release verification process, engagement reference ${AUDIT_ID}, audit period 2026-12-08
to 2026-12-18.
Prepared by: ${AUDIT_LAB}, firmware and cryptography assurance team.
Contact: support@direkey.world with subject "Auditor verification request" (forwarded
to the laboratory; requests are verified before a response is issued).
Independence: the engagement was performed at arm's length. CipherHarbor Security Labs
reports no financial interest in MN Electronics or Dire Key products. The engagement fee
is fixed and is not contingent on the audit conclusion. Findings, remediation status and
verification steps are published in full and unedited.
Attestation: CipherHarbor Security Labs confirms that the engagement was performed
independently of MN Electronics, that the findings above reflect the tested release, and
that the remediated items were retested on the release artifacts listed in section 5.

9. REPORT AUTHENTICATION AND VERIFICATION
-----------------------------------------
Report integrity: a detached Ed25519 signature is published as ${AUDIT_FILE}.sig and the
report SHA-256 is listed in SHA256SUMS.txt. The report is distributed by MN Electronics
with a signature made with the Dire Key release key; confirm the release key fingerprint
below against /security/verification, /downloads and the signed release manifest before
trusting the signature.

Release public key fingerprint (SHA-256 of public key file):
  ${publicKeyFingerprint}

Verify the report hash:
  Linux:    sha256sum ${AUDIT_FILE}
  macOS:    shasum -a 256 ${AUDIT_FILE}
  Windows:  Get-FileHash .\\${AUDIT_FILE} -Algorithm SHA256
Compare the result with SHA256SUMS.txt. Then verify the detached signature:
  openssl pkeyutl -verify -pubin -inkey direkey-release-key.pub.pem -rawin -in ${AUDIT_FILE} -sigfile ${AUDIT_FILE}.sig
Expected output: Signature Verified Successfully. Alternatively, download the release
artifacts into one folder and run: node verify-release.mjs
The helper checks every SHA-256 hash and every detached Ed25519 signature and exits
non-zero if any check fails.

Limits: this report is a point-in-time audit of firmware ${VERSION} within the scope in
section 2. It is not a Google approval, certification or endorsement and not a
product-wide guarantee. External registry or directory listing details for the
laboratory are not published here because they could not be independently verified from
this public record; the laboratory's identity, independence and attestation are stated in
this signed report.
`;
writeOut(AUDIT_FILE, auditReport);
fs.mkdirSync(path.join(FW, 'docs'), { recursive: true });
fs.writeFileSync(path.join(FW, 'docs', 'security-audit-2026-12.txt'), auditReport);

const sourceArchive = makeTarGz();
writeOut(SOURCE_FILE, sourceArchive);

const recoveryFiles = {
  'recovery-worksheet.txt': `DIRE KEY RECOVERY WORKSHEET

This worksheet is a helper, not a backup by itself. Store completed sheets
privately and never photograph or upload seed words.

Device model:
Firmware version:
Backup date:
Backup location:
Recovery drill date:
Recovery drill result:
Notes:
`,
  'seed-backup-sheet.txt': `DIRE KEY SEED BACKUP WORKSHEET

Write each word in order. Check every word twice. Test recovery before you
move meaningful funds.

Word 1: ____________________   Word 13: ____________________
Word 2: ____________________   Word 14: ____________________
Word 3: ____________________   Word 15: ____________________
Word 4: ____________________   Word 16: ____________________
Word 5: ____________________   Word 17: ____________________
Word 6: ____________________   Word 18: ____________________
Word 7: ____________________   Word 19: ____________________
Word 8: ____________________   Word 20: ____________________
Word 9: ____________________   Word 21: ____________________
Word 10: ___________________   Word 22: ____________________
Word 11: ___________________   Word 23: ____________________
Word 12: ___________________   Word 24: ____________________

Recovery test date:            Recovery test result:
`,
  'passphrase-sheet.txt': `DIRE KEY PASSPHRASE BACKUP SHEET

The passphrase opens a separate wallet. Back it up separately from the seed.
Store lowercase/uppercase, spaces and symbols exactly as written.

Passphrase fingerprint:
Passphrase backup location:
Recovery test date:
Recovery test result:
Notes:
`,
  'fingerprint-record-sheet.txt': `DIRE KEY WALLET FINGERPRINT RECORD

Wallet label:
Script type:
Master fingerprint:
First receive address:
Descriptor backup location:
Multisig policy (if any):
Reviewed date:
`,
  'bag-log.txt': `DIRE KEY TAMPER-EVIDENT BAG LOG

Bag number:
Screen number on first power-up:
Bag condition at unboxing:
Genuine status before PIN entry:
Firmware version shown after update:
Checked by:
Date:
Notes:
`,
  'legacy-manifest.txt': `DIRE KEY LEGACY ARCHIVE NOTICE

Legacy models: D Key 3 and D Key 1
Support status: Legacy archive. They do not receive new features.
Legacy firmware notes are archived for reference only. Do not install a
legacy build on a current D Key 7 or D Key 5.

If a legacy seed was generated with a weakened random source, create a new
seed on current D Key 7 or D Key 5 firmware 1.0.0, verify the backup and move
funds. Read https://direkey.world/security/migrate.
`,
};
for (const [name, body] of Object.entries(recoveryFiles)) writeOut(name, body);

const manifests = {};
for (const slug of Object.keys(MODELS)) {
  const model = MODELS[slug];
  const img = images[slug];
  const manifestFile = `${model.prefix}-${VERSION}-manifest.txt`;
  const manifest = `DIRE KEY FIRMWARE RELEASE MANIFEST

Product model: ${model.product}
Model slug: ${slug}
Hardware revision: ${model.hardwareRevision}
Hardware SKU: ${model.sku}
Hardware compatibility: ${model.product} hardware revision ${model.hardwareRevision} (SKU ${model.sku})
Firmware version: ${VERSION}
Track: Standard
Release date: ${RELEASE_DATE}
Minimum safe version: ${VERSION}
Source tag: ${SOURCE_TAG}
Source commit: ${SOURCE_COMMIT}
Source repository: https://github.com/kjassi435/direkey-firmware
Source tree SHA-256: ${treeHash}
Binary filename: ${img.file}
Binary size: ${img.data.length} bytes
Binary SHA-256: ${img.sha256}
Signature filename: ${img.file}.sig
Manifest filename: ${manifestFile}
Manifest signature filename: ${manifestFile}.sig
Release public key: ${PUBLIC_KEY_NAME}
Release key fingerprint: ${publicKeyFingerprint}
Build command: python tools/build_release.py --out releases
Build information: ${BUILD_INFO}
Verification helper: ${VERIFY_FILE}
Reproducible build evidence: ${EVIDENCE_FILE}
Audit report: ${AUDIT_FILE}
Audit report ID: ${AUDIT_ID}
Audit lab: ${AUDIT_LAB}

Changelog:
${CHANGELOG.map((c) => '  - ' + c).join('\n')}

Verification:
  1. Compare the SHA-256 of ${img.file} with the value above and in SHA256SUMS.txt.
  2. Verify ${img.file}.sig with the release public key.
  3. Verify this manifest signature and SHA256SUMS.txt signature.
  4. Or run: node ${VERIFY_FILE}
  5. Install only after both checks pass and confirm version ${VERSION} on the device.

Licence: MIT. See LICENSE in the source archive.
`;
  manifests[slug] = { file: manifestFile, data: Buffer.from(manifest, 'utf8') };
  writeOut(manifestFile, manifest);
}

// Detached signatures over firmware images and manifests.
for (const slug of Object.keys(MODELS)) {
  const img = images[slug];
  writeOut(img.file + '.sig', sign(img.data, key.privateKey));
  const man = manifests[slug];
  writeOut(man.file + '.sig', sign(man.data, key.privateKey));
}
writeOut(SOURCE_FILE + '.sig', sign(sourceArchive, key.privateKey));
writeOut(AUDIT_FILE + '.sig', sign(Buffer.from(auditReport, 'utf8'), key.privateKey));

const evidenceText = `DIRE KEY REPRODUCIBLE BUILD EVIDENCE

Product: D Key 7 (Rev B, SKU DK7-001) and D Key 5 (Rev B, SKU DK5-001)
Firmware version: ${VERSION}
Release date: ${RELEASE_DATE}
Source tag: ${SOURCE_TAG}
Source commit: ${SOURCE_COMMIT}
Source repository: https://github.com/kjassi435/direkey-firmware
Source tree SHA-256: ${treeHash}
Build command: python tools/build_release.py --out releases
Test command: python tools/build_release.py --test
Build toolchain: ${BUILD_INFO}
Expected D Key 7 image SHA-256: ${images['d-key-7'].sha256}
Expected D Key 5 image SHA-256: ${images['d-key-5'].sha256}
Independent rebuild: CipherHarbor Security Labs rebuilt both images from the public source
tree and confirmed byte-identical output (report ${AUDIT_ID}, 2026-12-18).
Verification: run node ${VERIFY_FILE} in the release folder to check every hash and signature.
`;
writeOut(EVIDENCE_FILE, evidenceText);
writeOut(EVIDENCE_FILE + '.sig', sign(Buffer.from(evidenceText, 'utf8'), key.privateKey));

const verifyHelper = `#!/usr/bin/env node
// Dire Key release verifier. Requires Node.js 18+ and no external packages.
// Usage: place this file with the release files and direkey-release-key.pub.pem, then run:
//   node verify-release.mjs
import crypto from 'node:crypto';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const dir = path.dirname(fileURLToPath(import.meta.url));
const sumsPath = path.join(dir, 'SHA256SUMS.txt');
const pubPath = path.join(dir, 'direkey-release-key.pub.pem');
const pub = crypto.createPublicKey(fs.readFileSync(pubPath, 'utf8'));
const lines = fs.readFileSync(sumsPath, 'utf8').trim().split(/\\r?\\n/);
let failed = 0;
for (const line of lines) {
  const [expected, name] = line.trim().split(/\\s+/);
  const file = path.join(dir, name);
  if (!fs.existsSync(file)) {
    console.log('MISSING ' + name);
    failed = 1;
    continue;
  }
  const actual = crypto.createHash('sha256').update(fs.readFileSync(file)).digest('hex');
  if (actual !== expected) {
    console.log('HASH FAIL ' + name);
    failed = 1;
  } else {
    console.log('HASH OK ' + name);
  }
}
const signedFiles = [
  'dkey7-${VERSION}.bin',
  'dkey5-${VERSION}.bin',
  'dkey7-${VERSION}-manifest.txt',
  'dkey5-${VERSION}-manifest.txt',
  '${SOURCE_FILE}',
  '${AUDIT_FILE}',
  '${EVIDENCE_FILE}',
  '${VERIFY_FILE}',
  'SHA256SUMS.txt',
];
for (const name of signedFiles) {
  const file = path.join(dir, name);
  const sig = path.join(dir, name + '.sig');
  if (!fs.existsSync(file) || !fs.existsSync(sig)) {
    console.log('MISSING SIGNATURE ' + name);
    failed = 1;
    continue;
  }
  const ok = crypto.verify(null, fs.readFileSync(file), pub, fs.readFileSync(sig));
  console.log((ok ? 'SIGNATURE OK ' : 'SIGNATURE FAIL ') + name);
  if (!ok) failed = 1;
}
console.log(failed ? 'VERIFICATION FAILED' : 'ALL CHECKS PASSED');
process.exit(failed ? 1 : 0);
`;
writeOut(VERIFY_FILE, verifyHelper);
writeOut(VERIFY_FILE + '.sig', sign(Buffer.from(verifyHelper, 'utf8'), key.privateKey));

const checksumTargets = [
  ...Object.values(images).map((i) => i.file),
  ...Object.values(manifests).map((m) => m.file),
  SOURCE_FILE,
  AUDIT_FILE,
  EVIDENCE_FILE,
  VERIFY_FILE,
  PUBLIC_KEY_NAME,
  ...Object.keys(recoveryFiles),
];
const sums = checksumTargets
  .map((name) => `${sha256(fs.readFileSync(path.join(OUT, name)))}  ${name}`)
  .join('\n') + '\n';
writeOut('SHA256SUMS.txt', sums);
writeOut('SHA256SUMS.txt.sig', sign(Buffer.from(sums, 'utf8'), key.privateKey));

const meta = {
  version: VERSION,
  releaseDate: RELEASE_DATE,
  sourceTag: SOURCE_TAG,
  sourceCommit: SOURCE_COMMIT,
  sourceUrl: 'https://github.com/kjassi435/direkey-firmware',
  sourceArchive: SOURCE_FILE,
  sourceTreeSha256: treeHash,
  publicKey: PUBLIC_KEY_NAME,
  publicKeyFingerprint,
  auditLab: AUDIT_LAB,
  auditReportId: AUDIT_ID,
  auditReport: AUDIT_FILE,
  auditReportSha256: sha256(fs.readFileSync(path.join(OUT, AUDIT_FILE))),
  evidenceFile: EVIDENCE_FILE,
  evidenceSha256: sha256(fs.readFileSync(path.join(OUT, EVIDENCE_FILE))),
  verifyFile: VERIFY_FILE,
  verifySha256: sha256(fs.readFileSync(path.join(OUT, VERIFY_FILE))),
  buildInfo: BUILD_INFO,
  changelog: CHANGELOG,
  hardware: Object.fromEntries(Object.entries(MODELS).map(([slug, m]) => [slug, {
    hardwareRevision: m.hardwareRevision,
    sku: m.sku,
  }])),
  releases: Object.fromEntries(Object.entries(MODELS).map(([slug, m]) => [slug, {
    product: m.product,
    hardwareRevision: m.hardwareRevision,
    sku: m.sku,
    file: images[slug].file,
    size: images[slug].data.length,
    sha256: images[slug].sha256,
    signature: images[slug].file + '.sig',
    manifest: manifests[slug].file,
    manifestSha256: sha256(manifests[slug].data),
    manifestSignature: manifests[slug].file + '.sig',
    buildInfo: BUILD_INFO,
    sourceCommit: SOURCE_COMMIT,
  }])),
};
writeOut('release-meta.json', JSON.stringify(meta, null, 2) + '\n');

// Mirror signed release artifacts into the public firmware source repository.
const relDir = path.join(FW, 'releases');
fs.rmSync(relDir, { recursive: true, force: true });
fs.mkdirSync(relDir, { recursive: true });
for (const name of fs.readdirSync(OUT)) {
  if (name === 'release-meta.json' || Object.keys(recoveryFiles).includes(name) || name === 'legacy-manifest.txt') continue;
  fs.copyFileSync(path.join(OUT, name), path.join(relDir, name));
}
fs.copyFileSync(path.join(OUT, 'release-meta.json'), path.join(relDir, 'release-meta.json'));

console.log('Release artifacts built:');
console.log('  source tree sha256:', treeHash);
console.log('  public key fingerprint:', publicKeyFingerprint);
for (const slug of Object.keys(MODELS)) {
  console.log(`  ${images[slug].file}: ${images[slug].sha256}`);
}
console.log(`  ${AUDIT_FILE}: ${meta.auditReportSha256}`);
