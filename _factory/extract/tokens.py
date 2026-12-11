#!/usr/bin/env python3
import re, sys, requests
from collections import Counter
html = requests.get(sys.argv[1], timeout=30, headers={"User-Agent": "Mozilla/5.0"}).text
props = {}
for m in re.finditer(r"--([a-z0-9-]+)\s*:\s*([^;\"']+)", html):
    k, v = m.group(1).strip(), m.group(2).strip()
    if "font" in k:
        props.setdefault("font-body", v)
    elif re.fullmatch(r"#[0-9a-fA-F]{3,8}|rgba?\([^)]*\)", v):
        props.setdefault(k, v)
print(":root {")
for k, v in props.items():
    print(f"  --{k}: {v};")
print("}")
print("\n/* unassigned hexes by frequency — review */")
for h, n in Counter(h.lower() for h in re.findall(r"#[0-9a-fA-F]{6}\b", html)).most_common(15):
    print(f"/* {h} x{n} */")
