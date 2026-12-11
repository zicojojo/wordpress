#!/usr/bin/env python3
"""Fingerprint a storefront and choose an extractor. Exit 1 if undetectable."""
import json, re, subprocess, sys
from curl_cffi import requests

ARGS = [a for a in sys.argv[1:] if not a.startswith("--")]
BASE = ARGS[0].rstrip("/")
OUT = ARGS[1] if len(ARGS) > 1 else "data"
RUN = "--run" in sys.argv
S = requests.Session(impersonate="chrome")


def probe(path, timeout=15):
    try:
        r = S.get(BASE + path, timeout=timeout)
        return r.status_code, r.text
    except Exception as e:
        return 0, str(e)[:120]


sig = {}
code, body = probe("/wp-json/wc/store/v1/products?per_page=1")
sig["woo_store_api"] = code == 200 and body.lstrip().startswith("[")

code, body = probe("/products.json?limit=1")
sig["shopify_products_json"] = code == 200 and '"products"' in body[:200]

code, sm = probe("/sitemap.xml")
sig["sitemap_ok"] = code == 200
sig["sitemap_index"] = bool(re.search(r"sitemap[^<]*\.xml</loc>", sm)) if code == 200 else False
sig["woo_sitemap"] = bool(re.search(r"product_cat-sitemap|product-sitemap", sm)) if code == 200 else False
sig["shopify_sitemap"] = "sitemap_products" in sm if code == 200 else False
sig["singular_product_paths"] = bool(re.search(r"/product/[a-z0-9]", sm)) if code == 200 else False
sig["product_count_hint"] = len(set(re.findall(r"/product/", sm))) if code == 200 else 0

code, home = probe("/")
sig["home_ok"] = code == 200
for marker in ("_astro/", "_next/", "cdn.shopify.com", "woocommerce", "wp-content"):
    sig[f"html_{marker.rstrip('/').replace('.', '_')}"] = marker in home

if sig["woo_store_api"]:
    pick, conf = "wc.py", "high"
elif sig["shopify_products_json"]:
    pick, conf = "shopify.py", "high"
elif sig["woo_sitemap"]:
    pick, conf = "wc.py", "medium"
elif sig["shopify_sitemap"]:
    pick, conf = "shopify.py", "medium"
elif sig["singular_product_paths"] or sig["html__astro_"]:
    pick, conf = "astro.py", "high"
elif sig["sitemap_ok"]:
    pick, conf = "astro.py", "low"
else:
    pick, conf = None, "none"

print(json.dumps({"url": BASE, "extractor": pick, "confidence": conf,
                  "signals": sig}, indent=2))

if pick and RUN:
    print(f"running {pick}", file=sys.stderr)
    sys.exit(subprocess.call([sys.executable, f"../_factory/extract/{pick}",
                              BASE, OUT]))
sys.exit(0 if pick else 1)
