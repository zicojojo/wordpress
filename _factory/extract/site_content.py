#!/usr/bin/env python3
"""Build content/MANIFEST.md + one JSON per page/post with its SEO."""
import json, os, re, sys, time
from urllib.parse import urlparse
from curl_cffi import requests
from bs4 import BeautifulSoup

BASE = sys.argv[1].rstrip("/")
OUT = sys.argv[2] if len(sys.argv) > 2 else "content"
S = requests.Session(impersonate="chrome")
os.makedirs(f"{OUT}/pages", exist_ok=True)
os.makedirs(f"{OUT}/posts", exist_ok=True)

TEMPLATE = {"page": "page", "post": "single", "product": "single-product",
            "product_cat": "archive-product"}


def get(u):
    for a in range(4):
        time.sleep(0.6)
        try:
            r = S.get(u, timeout=25)
        except Exception:
            time.sleep(2 ** a); continue
        if r.ok: return r.text
        if r.status_code == 404: return None
        time.sleep(2 ** a)
    return None


def clean(s): return re.sub(r"\s+", " ", (s or "")).strip()


idx = get(f"{BASE}/sitemap.xml") or ""
kids = re.findall(r"<loc>([^<]+)</loc>", idx)
maps = [k for k in kids if re.search(r"(page|post|product_cat|product)-sitemap", k)]
rows = []
for m in maps:
    kind = "post" if "post-sitemap" in m else \
           "page" if "page-sitemap" in m else \
           "product_cat" if "product_cat" in m else "product"
    xml = get(m) or ""
    for u in re.findall(r"<loc>([^<]+)</loc>", xml):
        if "/wp-content/" in u: continue
        rows.append((kind, u.rstrip("/")))

rows = sorted(set(rows))
for i, (kind, url) in enumerate(rows, 1):
    slug = urlparse(url).path.strip("/").split("/")[-1] or "home"
    html = get(url) if kind != "product" else ""
    rec = {"url": url, "type": kind, "slug": slug, "template": TEMPLATE[kind]}
    if html:
        s = BeautifulSoup(html, "lxml")
        for sel, key in (('meta[property="og:title"]', "seo_title"),
                         ('meta[name="description"]', "meta_description"),
                         ('link[rel="canonical"]', "canonical")):
            t = s.select_one(sel)
            rec[key] = clean(t.get("content") or t.get("href")) if t else ""
        h1 = s.find("h1")
        rec["h1"] = clean(h1.get_text()) if h1 else ""
        rec["headings"] = [clean(h.get_text()) for h in s.find_all(["h2", "h3"])][:40]
        main = s.select_one("main, #zak-content, .site-main") or s.body
        rec["text"] = clean(main.get_text(" "))[:6000] if main else ""
        rec["internal_links"] = [a["href"] for a in (main or s).select("a[href]")
                                 if a["href"].startswith("/") or BASE in a["href"]]
    sub = "posts" if kind == "post" else "pages"
    json.dump(rec, open(f"{OUT}/{sub}/{kind}-{slug}.json", "w"), indent=1)
    print(f"{i}/{len(rows)} {kind} {slug}", file=sys.stderr)

with open(f"{OUT}/MANIFEST.md", "w") as fh:
    fh.write(f"# Content manifest — {len(rows)} rows\n\n")
    fh.write("| # | type | url | slug | template | seo_title | meta_desc | built |\n")
    fh.write("|---|---|---|---|---|---|---|---|\n")
    for i, (kind, url) in enumerate(rows, 1):
        fh.write(f"| {i} | {kind} | `{urlparse(url).path or '/'}` | `{urlparse(url).path.strip('/').split('/')[-1] or 'home'}` "
                 f"| {TEMPLATE[kind]} | | | [ ] |\n")
print(f"{len(rows)} rows", file=sys.stderr)
