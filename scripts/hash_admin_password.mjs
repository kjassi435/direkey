#!/usr/bin/env node
// Generate a PBKDF2-SHA256 admin password hash for the shop Worker.
// Usage: node scripts/hash_admin_password.mjs "your-strong-password"
// Output format: pbkdf2_sha256:<iterations>:<salt-hex>:<hash-hex>
import { pbkdf2Sync, randomBytes } from "node:crypto";

const password = process.argv[2];
if (!password) {
  console.error("Usage: node scripts/hash_admin_password.mjs <password>");
  process.exit(1);
}
// Cloudflare Workers Web Crypto caps PBKDF2 at 100,000 iterations.
const iterations = 100000;
const salt = randomBytes(16);
const hash = pbkdf2Sync(password, salt, iterations, 32, "sha256");
console.log(`pbkdf2_sha256:${iterations}:${salt.toString("hex")}:${hash.toString("hex")}`);
