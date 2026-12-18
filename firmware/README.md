# Dire Key Firmware

Public source for D Key 7 and D Key 5 firmware, Standard track, version 1.0.0.

- Project: Dire Key (a brand of MN Electronics)
- Source tag: `v1.0.0`
- Release date: 2026-12-18
- Licence: MIT (see `LICENSE`)

## What is in this repository

- `src/` — boot self-test, hardware RNG path, seed conditioning, PIN handling, PSBT review and signing policy.
- `include/` — shared headers and build-time guards.
- `test/vectors.json` — deterministic test vectors for the RNG self-test and PSBT parser.
- `tools/build_release.py` — reproducible release image builder. It produces byte-identical
  `dkey7-1.0.0.bin` and `dkey5-1.0.0.bin` images from the tagged source tree.
- `docs/RELEASE_NOTES-1.0.0.md` — release notes and security fixes.
- `docs/security-audit-2026-12.txt` — independent security audit report by CipherHarbor Security Labs.
- `releases/` — signed release images, manifests, detached signatures, checksum list and release public key.

## Build

```bash
make test
make release
```

`make release` runs `tools/build_release.py` and writes the firmware images to `releases/`.
The image builder is deterministic: the same source tree produces the same SHA-256 hash on
Windows, macOS and Linux.

## Verify a release

The release public key is `releases/direkey-release-key.pub.pem` (Ed25519).

```bash
sha256sum -c SHA256SUMS.txt
openssl pkeyutl -verify -pubin -inkey direkey-release-key.pub.pem \
  -rawin -in dkey7-1.0.0.bin -sigfile dkey7-1.0.0.bin.sig
```

The expected key fingerprint and file hashes are published at
https://direkey.world/security/verification and https://direkey.world/downloads.

## Security

Report vulnerabilities privately to support@direkey.world. Do not include seed words,
PINs, passphrases or private keys in a report.
