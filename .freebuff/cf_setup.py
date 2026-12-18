#!/usr/bin/env python3
import json
import os
import secrets
import sys
import urllib.error
import urllib.request

TOKEN = os.environ["CLOUDFLARE_API_TOKEN"]
ACC = "f457722bf287c6252f119f841f07370a"
PROJECT = "shopdirekey"
DB_ID = "45fabf2a-0247-43e0-9727-9a4a544973bb"
API = "https://api.cloudflare.com/client/v4"


def call(method, path, body=None):
    data = json.dumps(body).encode() if body is not None else None
    req = urllib.request.Request(
        API + path,
        data=data,
        method=method,
        headers={"Authorization": "Bearer " + TOKEN, "Content-Type": "application/json"},
    )
    try:
        with urllib.request.urlopen(req, timeout=60) as r:
            return json.loads(r.read().decode())
    except urllib.error.HTTPError as e:
        return json.loads(e.read().decode())


creds_path = os.path.join(os.path.dirname(__file__), "shop_creds.json")
if os.path.exists(creds_path):
    with open(creds_path) as f:
        creds = json.load(f)
else:
    creds = {
        "username": "admin",
        "password": "DKshop-" + secrets.token_urlsafe(9),
        "session_secret": secrets.token_hex(32),
    }
    with open(creds_path, "w") as f:
        json.dump(creds, f)
    os.chmod(creds_path, 0o600)

# 1. Bind D1 to the Pages project and set admin environment variables.
patch = {
    "deployment_configs": {
        "production": {
            "d1_databases": {"DB": {"id": DB_ID}},
            "env_vars": {
                "ADMIN_USERNAME": {"value": creds["username"], "type": "plain_text"},
                "ADMIN_PASSWORD": {"value": creds["password"], "type": "secret_text"},
                "SESSION_SECRET": {"value": creds["session_secret"], "type": "secret_text"},
            },
        }
    }
}
res = call("PATCH", f"/accounts/{ACC}/pages/projects/{PROJECT}", patch)
print("patch:", res.get("success"), [(e.get("code"), e.get("message")) for e in res.get("errors", [])][:3])
if res.get("success"):
    p = (res["result"].get("deployment_configs") or {}).get("production") or {}
    print("d1 bound:", bool(p.get("d1_databases")), "env names:", sorted((p.get("env_vars") or {}).keys()))

# 2. Create D1 schema.
statements = [
    """CREATE TABLE IF NOT EXISTS leads (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_ref TEXT NOT NULL UNIQUE,
        created_at TEXT NOT NULL,
        name TEXT NOT NULL,
        email TEXT NOT NULL,
        phone TEXT,
        country TEXT,
        city TEXT,
        address TEXT,
        postal_code TEXT,
        notes TEXT,
        items_json TEXT NOT NULL,
        subtotal_cents INTEGER NOT NULL,
        currency TEXT NOT NULL DEFAULT 'USD',
        status TEXT NOT NULL DEFAULT 'new',
        source TEXT NOT NULL DEFAULT 'shop',
        ip_country TEXT,
        user_agent TEXT
    )""",
    "CREATE INDEX IF NOT EXISTS idx_leads_created_at ON leads(created_at DESC)",
    "CREATE INDEX IF NOT EXISTS idx_leads_status ON leads(status)",
]
for sql in statements:
    r = call("POST", f"/accounts/{ACC}/d1/database/{DB_ID}/query", {"sql": sql})
    print("d1:", r.get("success"), (r.get("errors") or [{}])[0].get("message", "")[:120])

r = call(
    "POST",
    f"/accounts/{ACC}/d1/database/{DB_ID}/query",
    {"sql": "SELECT name FROM sqlite_master WHERE type='table' ORDER BY name"},
)
print("tables:", [row.get("name") for row in ((r.get("result") or [{}])[0].get("results") or [])])
