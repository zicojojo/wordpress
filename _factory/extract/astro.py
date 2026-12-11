#!/usr/bin/env python3
"""Static/JSON-LD extractor: flat sitemap + Product schema + breadcrumb."""
import csv, json, os, re, sys, time
from urllib.parse import urljoin, urlparse
from curl_cffi import requests
from bs4 import BeautifulSoup

BASE = sys.argv[1].rstrip("/")
OUT = sys.argv[2] if len(sys.argv) > 2 else "data"
DELAY = float(os.environ.get("DELAY", "0.6"))
S = requests.Session(impersonate="chrome")
os.makedirs(OUT, exist_ok=True); os.makedirs("media", exist_ok=True)
J = os.path.join(OUT, "products.jsonl")


def get(u):
    for a in range(4):
        time.sleep(DELAY)
        try:
            r = S.get(u, timeout=25)
        except Exception:
            time.sleep(2 ** a); continue
        if r.status_code == 404: return None
        if r.ok: return r.text
        time.sleep(2 ** a)
    return None


def clean(s): return re.sub(r"\s+", " ", (s or "")).strip()


sm = get(f"{BASE}/sitemap.xml") or ""
locs = re.findall(r"<loc>([^<]+)</loc>", sm)
products = sorted({u.rstrip("/") for u in locs if "/product/" in u})
cat_urls = sorted({u.rstrip("/") for u in locs
                   if "/collections/" in u or "/brands/" in u})
print(f"{len(products)} products, {len(cat_urls)} category pages", file=sys.stderr)

mapping = {}
for n, cu in enumerate(cat_urls, 1):
    html = get(cu) or ""
    found = set(re.findall(r"/product/([a-z0-9][a-z0-9\-]*)", html))
    slug = cu.rsplit("/", 1)[-1]
    for p in found:
        mapping.setdefault(p, set()).add(slug)
    print(f"cat {n}/{len(cat_urls)} {slug}: {len(found)}", file=sys.stderr)

done = set()
if os.path.exists(J):
    for line in open(J):
        try: done.add(json.loads(line)["handle"])
        except Exception: pass

with open(J, "a") as fh:
    for i, url in enumerate(products, 1):
        slug = urlparse(url).path.strip("/").split("/")[-1]
        if slug in done: continue
        html = get(url)
        if not html: continue
        soup = BeautifulSoup(html, "lxml")
        ld = {}
        for s in soup.find_all("script", type="application/ld+json"):
            try: blob = json.loads(s.string or "")
            except Exception: continue
            for node in (blob if isinstance(blob, list) else [blob]):
                if isinstance(node, dict) and node.get("@type") == "Product":
                    ld = node
        crumb = []
        for s in soup.find_all("script", type="application/ld+json"):
            try: blob = json.loads(s.string or "")
            except Exception: continue
            for node in (blob if isinstance(blob, list) else [blob]):
                if isinstance(node, dict) and node.get("@type") == "BreadcrumbList":
                    crumb = [e.get("item", "") for e in node.get("itemListElement", [])][1:-1]
        offer = (ld.get("offers") or {}) if isinstance(ld.get("offers"), dict) else {}
        price = offer.get("price") or ""
        desc = soup.select_one(".product-description, [itemprop='description']")
        seo = soup.find("meta", property="og:title")
        md = soup.find("meta", attrs={"name": "description"})
        can = soup.find("link", rel="canonical")
        imgs = []
        if ld.get("image"):
            imgs = ld["image"] if isinstance(ld["image"], list) else [ld["image"]]
        local = []
        for k, iu in enumerate(imgs[:6]):
            iu = urljoin(url, iu)
            ext = os.path.splitext(urlparse(iu).path)[1] or ".jpg"
            path = os.path.join("media", f"{slug}-{k}{ext}")
            if not os.path.exists(path):
                try:
                    r = S.get(iu, timeout=30)
                    if r.ok: open(path, "wb").write(r.content)
                except Exception: pass
            local.append(path)
        cats = {u.rsplit("/", 1)[-1] for u in crumb if u}
        rec = {
            "handle": slug, "url": url,
            "title": clean(ld.get("name") or (soup.find("h1").get_text() if soup.find("h1") else slug)),
            "seo_title": clean(seo["content"]) if seo else "",
            "meta_description": clean(md["content"]) if md else "",
            "canonical": can["href"] if can else "",
            "description_html": str(desc) if desc else "",
            "description_text": clean(desc.get_text(" ")) if desc else "",
            "tags": "", "product_type": clean((ld.get("brand") or {}).get("name", "")) if isinstance(ld.get("brand"), dict) else "",
            "brand": clean((ld.get("brand") or {}).get("name", "")) if isinstance(ld.get("brand"), dict) else "",
            "price_min": price, "price_max": price,
            "skus": "", "in_stock": 1 if "InStock" in str(offer.get("availability", "")) else 0,
            "images": ", ".join(local),
            "collections": ", ".join(sorted(mapping.get(slug, set()) | cats)),
            "category_path": " > ".join(u.rsplit("/", 1)[-1] for u in crumb if u),
            "rating": (ld.get("aggregateRating") or {}).get("ratingValue", ""),
        }
        fh.write(json.dumps(rec, ensure_ascii=False) + "\n"); fh.flush()
        done.add(slug)
        print(f"{i}/{len(products)} {slug}", file=sys.stderr)

F = ["handle","url","title","seo_title","meta_description","canonical","description_text",
     "tags","product_type","brand","price_min","price_max","skus","in_stock","images",
     "collections","category_path","rating"]
with open(os.path.join(OUT, "products.csv"), "w", newline="") as fh:
    w = csv.DictWriter(fh, F, extrasaction="ignore"); w.writeheader()
    for line in open(J): w.writerow(json.loads(line))
print(f"done: {len(done)}", file=sys.stderr)
