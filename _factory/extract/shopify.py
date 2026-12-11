#!/usr/bin/env python3
"""Shopify extractor: bulk products.json, tolerant per-page SEO capture."""
import csv, json, os, re, sys, time, random
from urllib.parse import urlparse, urljoin
from curl_cffi import requests
from bs4 import BeautifulSoup

BASE = sys.argv[1].rstrip("/")
ARGS = [a for a in sys.argv[2:] if not a.startswith("--")]
OUT = ARGS[0] if ARGS else "data"
CLEAN = "--clean" in sys.argv
DELAY = float(os.environ.get("DELAY", "1.0"))
S = requests.Session(impersonate="chrome")
os.makedirs(OUT, exist_ok=True)
os.makedirs("media", exist_ok=True)
J = os.path.join(OUT, "products.jsonl")

HANDLE_RE = re.compile(r"/products/([a-z0-9][a-z0-9\-_.]*)")
SLUG_RE = re.compile(r"^[a-z0-9][a-z0-9\-_.]*$")
JUNK = {"shipping-protection", "shipping-insurance", "gift-card", "route", "route-insurance"}
STOP = set("the and for with from this that your you our are was were has have had not but all any can will its".split())


def get(u, tries=5, binary=False):
    for a in range(tries):
        time.sleep(DELAY + random.uniform(0, 0.4))
        try:
            r = S.get(u, timeout=30)
        except Exception:
            time.sleep(2 ** a)
            continue
        if r.status_code == 404:
            return None
        if r.ok:
            return r.content if binary else r.text
        if r.status_code in (429, 430):
            time.sleep(5 * (a + 1))
            continue
        time.sleep(2 ** a)
    return None


def get_json(u):
    t = get(u)
    if not t:
        return None
    try:
        return json.loads(t)
    except Exception:
        return None


def clean(s):
    return re.sub(r"\s+", " ", (s or "")).strip()


def extract_links(html, base):
    out = []
    for href in re.findall(r'href=["\']([^"\']+)["\']', html or ""):
        if href.startswith(("mailto:", "tel:", "#", "javascript:")):
            continue
        full = urljoin(base, href)
        host = urlparse(full).netloc.replace("www.", "")
        if host and host != urlparse(BASE).netloc.replace("www.", ""):
            out.append(full)
    return sorted(set(out))


def keywords_from(title, tags):
    words = re.findall(r"[a-z0-9]+", (title or "").lower())
    kw = [w for w in words if len(w) > 2 and w not in STOP]
    kw += [clean(t).lower() for t in (tags or []) if clean(t)]
    seen, out = set(), []
    for k in kw:
        if k not in seen:
            seen.add(k)
            out.append(k)
    return ", ".join(out[:12])


def walk_sitemap(u, acc, depth=0):
    if depth > 3:
        return
    xml = get(u)
    if not xml:
        return
    locs = re.findall(r"<loc>([^<]+)</loc>", xml)
    kids = [x for x in locs if "sitemap" in x]
    if kids and not any("/products/" in x for x in locs):
        for c in kids:
            walk_sitemap(c, acc, depth + 1)
        return
    for x in locs:
        for h in HANDLE_RE.findall(x):
            if SLUG_RE.match(h):
                acc.append(h)


def discover():
    prods, page = [], 1
    while True:
        data = get_json(f"{BASE}/products.json?limit=250&page={page}")
        batch = (data or {}).get("products") or []
        if not batch:
            break
        prods.extend([p for p in batch if SLUG_RE.match(p.get("handle", "")) and p.get("handle") not in JUNK])
        print(f"discovery {page}: {len(batch)}", file=sys.stderr)
        if len(batch) < 250:
            break
        page += 1
    if not prods:
        print("json paging empty, walking sitemap", file=sys.stderr)
        acc = []
        walk_sitemap(f"{BASE}/sitemap.xml", acc)
        for h in sorted({h for h in acc if h not in JUNK}):
            d = get_json(f"{BASE}/products/{h}.json")
            if d and d.get("product"):
                prods.append(d["product"])
    return prods


def map_collections():
    mapping, page = {}, 1
    while True:
        data = get_json(f"{BASE}/collections.json?limit=250&page={page}")
        cols = (data or {}).get("collections") or []
        if not cols:
            break
        for c in cols:
            slug = c.get("handle", "")
            if not SLUG_RE.match(slug):
                continue
            p = 1
            while True:
                pd = get_json(f"{BASE}/collections/{slug}/products.json?limit=250&page={p}")
                batch = (pd or {}).get("products") or []
                if not batch:
                    break
                for it in batch:
                    mapping.setdefault(it.get("handle", ""), set()).add(slug)
                if len(batch) < 250:
                    break
                p += 1
        if len(cols) < 250:
            break
        page += 1
    return mapping


if CLEAN and os.path.exists(J):
    seen, keep = set(), []
    for line in open(J):
        try:
            h = json.loads(line)["handle"]
        except Exception:
            continue
        if h in seen or not SLUG_RE.match(h):
            continue
        seen.add(h)
        keep.append(line)
    open(J, "w").writelines(keep)
    print(f"clean: {len(keep)} kept", file=sys.stderr)

prods = discover()
total = len(prods)
print(f"{total} products", file=sys.stderr)
if not total:
    sys.exit(1)

mapping = map_collections()
print(f"{len(mapping)} handles mapped to collections", file=sys.stderr)

done = set()
if os.path.exists(J):
    for line in open(J):
        try:
            done.add(json.loads(line)["handle"])
        except Exception:
            pass

html_fail = 0
with open(J, "a") as fh:
    for i, p in enumerate(prods, 1):
        h = p["handle"]
        if h in done:
            print(f"{i}/{total} {h} (skip)", file=sys.stderr)
            continue
        url = f"{BASE}/products/{h}"
        html = get(url)
        seo_title = meta_description = ""
        canonical = url
        crumb = []
        if html:
            soup = BeautifulSoup(html, "lxml")
            og = soup.find("meta", property="og:title")
            md = soup.find("meta", attrs={"name": "description"})
            can = soup.find("link", rel="canonical")
            seo_title = clean(og["content"]) if og else ""
            meta_description = clean(md["content"]) if md else ""
            canonical = can["href"] if can else url
            for s in soup.find_all("script", type="application/ld+json"):
                try:
                    blob = json.loads(s.string or "")
                except Exception:
                    continue
                for node in (blob if isinstance(blob, list) else [blob]):
                    if isinstance(node, dict) and node.get("@type") == "BreadcrumbList":
                        crumb = [e.get("item", "") for e in node.get("itemListElement", [])][1:-1]
        else:
            html_fail += 1
            if html_fail == 5:
                print("html fetch failing, continuing with json fields only", file=sys.stderr)
                time.sleep(10)

        variants = p.get("variants") or []
        prices = [float(v["price"]) for v in variants if v.get("price")]
        imgs = [im.get("src") for im in (p.get("images") or []) if im.get("src")]
        local = []
        for k, iu in enumerate(imgs[:6]):
            ext = os.path.splitext(urlparse(iu).path)[1] or ".jpg"
            path = os.path.join("media", f"{h}-{k}{ext}")
            if not os.path.exists(path):
                blob = get(iu, binary=True)
                if blob:
                    open(path, "wb").write(blob)
            local.append(path)
        body = p.get("body_html") or ""
        tags = p.get("tags") or []
        title = clean(p.get("title") or h.replace("-", " ").title())
        rec = {
            "handle": h, "url": url,
            "title": title,
            "seo_title": seo_title or title,
            "meta_description": meta_description,
            "canonical": canonical,
            "description_html": body,
            "description_text": clean(BeautifulSoup(body, "lxml").get_text(" ")),
            "description_links": ", ".join(extract_links(body, url)),
            "tags": ", ".join(tags),
            "product_type": clean(p.get("product_type")),
            "brand": clean(p.get("vendor")),
            "price_min": f"{min(prices):.2f}" if prices else "",
            "price_max": f"{max(prices):.2f}" if prices else "",
            "skus": ", ".join(sorted({v["sku"] for v in variants if v.get("sku")})),
            "in_stock": 1 if any(v.get("available") for v in variants) else 0,
            "images": ", ".join(local),
            "collections": ", ".join(sorted(mapping.get(h, set()) | {u.rsplit("/", 1)[-1] for u in crumb if u})),
            "category_path": " > ".join(u.rsplit("/", 1)[-1] for u in crumb if u),
            "rating": "",
            "keywords": keywords_from(title, tags),
        }
        fh.write(json.dumps(rec, ensure_ascii=False) + "\n")
        fh.flush()
        done.add(h)
        print(f"{i}/{total} {h}", file=sys.stderr)

F = ["handle","url","title","seo_title","meta_description","canonical","description_text",
     "description_links","tags","product_type","brand","price_min","price_max","skus",
     "in_stock","images","collections","category_path","rating","keywords"]
with open(os.path.join(OUT, "products.csv"), "w", newline="") as fh:
    w = csv.DictWriter(fh, F, extrasaction="ignore")
    w.writeheader()
    for line in open(J):
        w.writerow(json.loads(line))
print(f"done: {len(done)}", file=sys.stderr)
