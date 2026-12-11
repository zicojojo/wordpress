#!/usr/bin/env python3
import csv, re, sys, json, time, requests
from urllib.parse import urljoin, urlparse
BASE = sys.argv[1].rstrip("/")
S = requests.Session(); S.headers["User-Agent"] = "Mozilla/5.0"
H = re.compile(r"/products/([a-z0-9][a-z0-9\-_.]*)")
def get(u, j=False):
    for _ in range(4):
        try:
            r = S.get(u, timeout=20)
        except requests.RequestException:
            time.sleep(2); continue
        if r.status_code == 404: return None
        if r.ok: return r.json() if j else r.text
        time.sleep(2)
    return None
sm = get(urljoin(BASE, "/sitemap.xml")) or ""
urls = re.findall(r"<loc>([^<]+)</loc>", sm)
for k in [u for u in urls if "products" in u and u.endswith(".xml")]:
    urls += re.findall(r"<loc>([^<]+)</loc>", get(k) or "")
handles = sorted({m.group(1) for u in urls if (m := H.search(u))})
F = ["handle","url","title","seo_title","meta_description","description_text","keywords",
     "tags","product_type","price_min","price_max","skus","in_stock","images","collections"]
w = csv.DictWriter(open("data/products.csv","w",newline=""), F); w.writeheader()
for h in handles:
    u = f"{BASE}/products/{h}"
    j = (get(u + ".json", True) or {}).get("product") or {}
    html = get(u) or ""
    desc = j.get("body_html") or ""
    title = j.get("title") or ""
    seo = re.search(r'property="og:title" content="([^"]*)"', html)
    md = re.search(r'name="description" content="([^"]*)"', html)
    pr = [float(v["price"]) for v in j.get("variants", []) if v.get("price")]
    w.writerow({
        "handle": h, "url": u, "title": title,
        "seo_title": seo.group(1) if seo else "",
        "meta_description": md.group(1) if md else "",
        "description_text": re.sub(r"<[^>]+>", " ", desc).strip(),
        "keywords": "", "tags": ", ".join(j.get("tags") or []),
        "product_type": j.get("product_type") or "", "price_min": min(pr) if pr else "",
        "price_max": max(pr) if pr else "",
        "skus": ", ".join(v.get("sku","") for v in j.get("variants", []) if v.get("sku")),
        "in_stock": 1 if any(v.get("available") for v in j.get("variants", [])) else 0,
        "images": ", ".join(i["src"] for i in (j.get("images") or []) if i.get("src")),
        "collections": "",
    })
print(f"{len(handles)} products", file=sys.stderr)
