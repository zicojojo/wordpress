#!/usr/bin/env python3
"""WooCommerce extractor: Store API list + product page enrich + image download."""
import csv, json, os, re, sys, time
from curl_cffi import requests
from urllib.parse import urljoin, urlparse
from bs4 import BeautifulSoup

BASE = sys.argv[1].rstrip("/")
OUT = sys.argv[2] if len(sys.argv) > 2 else "data"
DELAY = float(os.environ.get("DELAY", "0.6"))
S = requests.Session(impersonate="chrome")
os.makedirs(OUT, exist_ok=True)
os.makedirs("media", exist_ok=True)
J = os.path.join(OUT, "products.jsonl")


def get(u, j=False):
    for a in range(4):
        time.sleep(DELAY)
        try:
            r = S.get(u, timeout=25)
        except Exception:
            time.sleep(2 ** a); continue
        if r.status_code == 404: return None
        if r.status_code == 429 or r.status_code >= 500:
            time.sleep(float(r.headers.get("Retry-After", 2 ** a))); continue
        if not r.ok: return None
        return r.json() if j else r.text
    return None


def total_count():
    try:
        r = S.get(urljoin(BASE, "/wp-json/wc/store/v1/products?per_page=1"), timeout=20)
        return int(r.headers.get("X-WP-Total", 0) or 0)
    except Exception:
        return 0


def clean(s): return re.sub(r"\s+", " ", (s or "")).strip()


# ---- 1. category -> products ----
cats = re.findall(r"/product-category/([a-z0-9\-]+)", get(urljoin(BASE, "/product_cat-sitemap.xml")) or "")
cats = sorted(set(cats))
mapping = {}
for n, c in enumerate(cats, 1):
    seen, page = set(), 1
    while page < 25:
        html = get(urljoin(BASE, f"/product-category/{c}/page/{page}/")) if page > 1 else get(urljoin(BASE, f"/product-category/{c}/"))
        if not html: break
        found = set(re.findall(r"/product/([a-z0-9][a-z0-9\-]*)", html)) - seen
        if not found: break
        seen |= found
        for s in found: mapping.setdefault(s, set()).add(c)
        page += 1
    print(f"cat {n}/{len(cats)} {c}: {len(seen)}", file=sys.stderr)

# ---- 2. product list via Store API ----
done = set()
if os.path.exists(J):
    for line in open(J):
        try:
            record = json.loads(line)
            handle = record.get("handle") or record.get("slug")
            if handle: done.add(handle)
        except Exception: pass

total = total_count() or len(done)

with open(J, "a") as fh:
    page = 1
    while True:
        batch = get(urljoin(BASE, f"/wp-json/wc/store/v1/products?per_page=100&page={page}"), j=True) or []
        if not batch: break
        for p in batch:
            slug = p.get("slug")
            if not slug or slug in done: continue
            html = get(p["permalink"]) or ""
            soup = BeautifulSoup(html, "lxml")
            desc = soup.select_one(".woocommerce-Tabs-panel--description, #tab-description")
            seo = soup.find("meta", property="og:title")
            md = soup.find("meta", attrs={"name": "description"})
            can = soup.find("link", rel="canonical")
            crumb = [clean(a.get_text()) for a in soup.select("nav.woocommerce-breadcrumb a")][1:]
            pm = p.get("prices") or {}
            div = 10 ** int(pm.get("currency_minor_unit", 2))
            price = float(pm.get("price") or 0) / div
            reg = float(pm.get("regular_price") or 0) / div
            imgs = [i["src"] for i in (p.get("images") or []) if i.get("src")]
            local = []
            for k, url in enumerate(imgs[:6]):
                ext = os.path.splitext(urlparse(url).path)[1] or ".jpg"
                path = os.path.join("media", f"{slug}-{k}{ext}")
                if not os.path.exists(path):
                    try:
                        r = S.get(url, timeout=30)
                        if r.ok: open(path, "wb").write(r.content)
                    except Exception: pass
                local.append(path)
            rec = {
                "handle": slug, "url": p["permalink"], "title": clean(p.get("name")),
                "seo_title": clean(seo["content"]) if seo else "",
                "meta_description": clean(md["content"]) if md else "",
                "canonical": can["href"] if can else "",
                "description_html": str(desc) if desc else "",
                "description_text": clean(BeautifulSoup(str(desc), "lxml").get_text(" ")) if desc else "",
                "tags": ", ".join(t["name"] for t in (p.get("tags") or [])),
                "product_type": "",
                "price_min": price, "price_max": reg,
                "skus": p.get("sku") or "",
                "in_stock": 1 if p.get("is_in_stock") else 0,
                "images": ", ".join(local),
                "collections": ", ".join(sorted(mapping.get(slug, []))),
                "category_path": " > ".join(crumb),
            }
            fh.write(json.dumps(rec, ensure_ascii=False) + "\n"); fh.flush()
            done.add(slug)
            print(f"{len(done)}/{total} {slug}", file=sys.stderr)
        page += 1

F = ["handle","url","title","seo_title","meta_description","canonical","description_text",
     "tags","product_type","price_min","price_max","skus","in_stock","images",
     "collections","category_path"]
with open(os.path.join(OUT, "products.csv"), "w", newline="") as fh:
    w = csv.DictWriter(fh, F, extrasaction="ignore"); w.writeheader()
    for line in open(J):
        w.writerow(json.loads(line))
print(f"done: {len(done)}", file=sys.stderr)
