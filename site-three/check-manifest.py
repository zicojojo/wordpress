#!/usr/bin/env python3
import re, sys, os
m = "content/MANIFEST.md"
if not os.path.exists(m):
    sys.exit("no manifest")
rows = [l for l in open(m) if l.startswith("| ") and not l.startswith("| #")]
tpl = "storefront/templates"
missing = []
for r in rows:
    c = [x.strip() for x in r.strip().strip("|").split("|")]
    if len(c) < 8: continue
    _, kind, path, slug, template, _, _, built = c[:8]
    if built != "[ ]":
        continue
    f = f"{tpl}/{template}.html"
    if not os.path.exists(f):
        missing.append(f"template missing: {f}  ({path})")
if missing:
    print("\n".join(missing)); print(f"\n{len(missing)} unbuilt")
    sys.exit(1)
print(f"all {len(rows)} rows covered")
