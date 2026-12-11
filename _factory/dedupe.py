#!/usr/bin/env python3
"""Drop duplicate and invalid-slug records from a site's jsonl, rebuild the csv."""
import csv, json, os, re, sys
from urllib.parse import urlparse

SITE = sys.argv[1].rstrip("/")
J = os.path.join(SITE, "data", "products.jsonl")
C = os.path.join(SITE, "data", "products.csv")
SLUG_RE = re.compile(r"^[a-z0-9][a-z0-9\-_.]*$")

if not os.path.exists(J):
    print(f"{SITE}: no jsonl")
    sys.exit(0)

header = []
if os.path.exists(C):
    with open(C, newline="") as fh:
        header = next(csv.reader(fh), [])

seen, keep, dupes, invalid = set(), [], 0, 0
for line in open(J):
    try:
        r = json.loads(line)
    except Exception:
        invalid += 1
        continue
    h = r.get("handle", "")
    last = urlparse(r.get("url", "")).path.strip("/").rsplit("/", 1)[-1]
    if not SLUG_RE.match(h) or last != h:
        invalid += 1
        continue
    if h in seen:
        dupes += 1
        continue
    seen.add(h)
    keep.append(r)

if not keep and os.path.getsize(J) > 0:
    print(f"{SITE}: kept=0, refusing to overwrite")
    sys.exit(1)

os.makedirs(os.path.join(SITE, "data"), exist_ok=True)
open(J + ".bak", "w").writelines(
    [json.dumps(r, ensure_ascii=False) + "\\n" for r in keep])
tmp = J + ".tmp"
with open(tmp, "w") as fh:
    for r in keep:
        fh.write(json.dumps(r, ensure_ascii=False) + "\n")
os.replace(tmp, J)

if not header:
    header = sorted({k for r in keep for k in r})
with open(C, "w", newline="") as fh:
    w = csv.DictWriter(fh, header, extrasaction="ignore")
    w.writeheader()
    for r in keep:
        w.writerow({k: r.get(k, "") for k in header})

print(f"{SITE}: kept={len(keep)} dupes={dupes} invalid={invalid}")
