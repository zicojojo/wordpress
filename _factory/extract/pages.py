#!/usr/bin/env python3
import re, sys, requests
from collections import defaultdict
base = sys.argv[1].rstrip("/")
xml = requests.get(f"{base}/sitemap.xml", timeout=30).text
urls = re.findall(r"<loc>([^<]+)</loc>", xml)
kids = [u for u in urls if u.endswith(".xml") and "sitemap" in u]
if kids:
    urls = []
    for k in kids:
        urls += re.findall(r"<loc>([^<]+)</loc>", requests.get(k, timeout=30).text)
groups = defaultdict(list)
for u in urls:
    p = re.sub(r"^https?://[^/]+", "", u)
    groups["/" + (p.strip("/").split("/")[0] or "")].append(p)
print("# Parity checklist\n")
for prefix, paths in sorted(groups.items()):
    print(f"## {prefix}\n")
    for p in sorted(set(paths))[:400]:
        print(f"- [ ] `{p}`")
    print()
