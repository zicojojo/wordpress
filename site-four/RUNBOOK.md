# Build runbook

Every block below is self-contained — it re-sources this site's `env.sh` and changes into the site directory before doing anything. That means the run button works on any block, in any order, from any shell.

## 0. Values — edit these three lines, then run this block

```bash
SITE=site-four
PORT=8083
URL=https://ozvaping.com

DIR="$HOME/Documents/Projects/wordpress/$SITE"
mkdir -p "$DIR/data"
printf 'SITE=%s\nPORT=%s\nURL=%s\nDIR=%s\n. %s\n' \
  "$SITE" "$PORT" "$URL" "$DIR" \
  "$HOME/Documents/Projects/wordpress/.venv/bin/activate" > "$DIR/env.sh"
cat "$DIR/env.sh"
```

Run once per site. Safe to re-run — it overwrites. Everything downstream reads `$SITE`, `$PORT`, `$URL` and `$DIR` from that file, so changing the three lines here is the only edit you ever make.

Every later block opens with this header:

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
```

Keep it. It is what makes the run button work.

---

## 1. Scrape (stack-detected, resumable, Ctrl-C safe)

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
nohup python ../_factory/extract/detect.py "$URL" --run > scrape.log 2>&1 &
tail -f scrape.log
```

`detect.py` fingerprints the stack and launches the matching extractor — `wc.py`, `shopify.py` or `astro.py`. Never call an extractor directly; picking by eye produced two `done: 0` runs.

**Gate:** the log shows an `"extractor"` verdict, then `cat n/N` lines with non-zero counts, then numbered products. `tail -1 data/products.jsonl` shows a price near `42.95` and populated `collections`.

---

## 2. Verify the scrape

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
wc -l data/products.jsonl
python - <<'PY'
import json
rows=[json.loads(l) for l in open("data/products.jsonl")]
print(f"rows {len(rows)} | bad price {sum(float(r['price_min'] or 0)>500 for r in rows)}"
      f" | no category {sum(not r['collections'] for r in rows)}"
      f" | no meta {sum(not r['meta_description'] for r in rows)}")
PY
```

**Gate:** bad price must be 0. If not, stop — the divisor is wrong.

---

## 3. Audit

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
python ../_factory/audit_seo.py --input data --top 20
head -20 audit/audit_summary.json
```

---

## 4. Content manifest

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
python ../_factory/extract/site_content.py "$URL" content
grep -c '^| ' content/MANIFEST.md
```

Note the count — that is N for step 5.

---

## 5. Tokens and scaffold

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
mkdir -p storefront/{assets/css,templates,parts,patterns,inc}
python ../_factory/extract/tokens.py "$URL" > storefront/assets/css/tokens.css
cp ../_factory/template/{AGENTS.md,TASKS.md,REFUSAL.md,site.config.json,check-manifest.py} .
sed -i "s/__SITE__/$SITE/g; s#__URL__#$URL#g" AGENTS.md site.config.json
sed -i "s/— N rows/— <N> rows/" AGENTS.md
cat > storefront/style.css <<CSS
/*
Theme Name: $SITE
Version: 0.1.0
*/
CSS
head -30 storefront/assets/css/tokens.css
```

**Gate:** tokens.css contains real hex values, not an empty `:root {}`.

---

## 6. Environment

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
cp ../_factory/template/docker-compose.yml .
sed -i "s/__SITE__/$SITE/g; s/__PORT__/$PORT/g" docker-compose.yml
docker compose up -d
until curl -s -o /dev/null "http://localhost:$PORT"; do sleep 2; done
docker compose run --rm cli core install --url="http://localhost:$PORT" \
  --title="$SITE" --admin_user=admin --admin_password=admin \
  --admin_email=admin@example.com --skip-email
docker compose run --rm cli plugin install woocommerce --activate
docker compose run --rm cli option update woocommerce_currency AUD
docker compose run --rm cli theme activate "$SITE"
```

**Gate:** `docker ps` shows the container; `localhost:$PORT/wp-admin` loads.

---

## 7. Categories

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
python - <<'PY' > categories.txt
import json
s=set()
for l in open("data/products.jsonl"):
    for c in (json.loads(l)["collections"] or "").split(", "):
        if c: s.add(c)
print("\n".join(sorted(s)))
PY
while read -r c; do
  docker compose run --rm cli term create product_cat "$(echo "$c" | tr '-' ' ')" --slug="$c" 2>/dev/null
done < categories.txt
docker compose run --rm cli term list product_cat --format=count
```

**Gate:** count equals `wc -l categories.txt` minus any collisions.

---

## 8. Map and import

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
cat > map_to_wc.py <<'PY'
import csv, json
F=["Type","SKU","Name","Published","Visibility","Description","Short description",
   "Regular price","Sale price","Categories","Images","In stock?","Stock","Tags",
   "Meta: _yoast_wpseo_title","Meta: _yoast_wpseo_metadesc"]
rows=[json.loads(l) for l in open("data/products.jsonl")]
with open("wc-import.csv","w",newline="") as fh:
    w=csv.DictWriter(fh,F); w.writeheader()
    for r in rows:
        reg,sale=r["price_max"],r["price_min"]
        w.writerow({"Type":"simple","SKU":r["skus"],"Name":r["title"],"Published":1,
            "Visibility":"visible","Description":r["description_text"],"Short description":"",
            "Regular price":reg,"Sale price":sale if sale!=reg else "",
            "Categories":r["collections"],"Images":r["images"],"In stock?":r["in_stock"],
            "Stock":"","Tags":r["tags"],"Meta: _yoast_wpseo_title":r["seo_title"],
            "Meta: _yoast_wpseo_metadesc":r["meta_description"]})
PY
python map_to_wc.py
```

Admin → Products → Import → upload `wc-import.csv` → check the mapping screen → run.

**Gate:** product count matches; a sample has the correct category, price and image.

---

## 9. Baseline the manifest

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
python check-manifest.py; echo "exit=$?"
```

A non-zero exit and a long list is correct here. That list is the build to-do.

---

## 10. Agent

In Codex from the site directory: `Task 0.` then `Task 1.` … `Task 13.`, one per message, nothing else. Drift lines live in `REFUSAL.md`.

---

## 11. Verification

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
python check-manifest.py; echo "exit=$?"
bash ../_factory/template/scripts/parity.sh "$URL" parity "$PORT"
docker compose run --rm cli theme check "$SITE"
```

**Gate:** exit 0, and every source screenshot reviewed against its build counterpart.

---

## 12. Handover

```bash
source ~/Documents/Projects/wordpress/site-four/env.sh && cd "$DIR"
docker compose run --rm cli post list --post_type=page --format=count
docker compose run --rm cli option get siteurl
```

---

**Four hard stops:** bad prices (2), empty tokens (5), category mismatch (7), import mapping screen (8). Everything else degrades gracefully; those four don't.

---

# Starting another site

Copy this file into the new site's folder, then edit only section 0:

```bash
cd ~/Documents/Projects/wordpress
mkdir -p site-five && cp _factory/RUNBOOK.md site-five/RUNBOOK.md
```

Open `site-five/RUNBOOK.md`, change the three lines in section 0 to that site's values and port `8084`, and run section 0. The header lines still point at `site-four` — update them once:

```bash
sed -i 's#site-four/env.sh#site-five/env.sh#g' site-five/RUNBOOK.md
```

Rules:

- **One site per file.** Never edit section 0 of a site that has work in progress; that rewrites its `env.sh`.
- **Different hosts only.** Two scrapes against the same domain double the request rate and trip Cloudflare.
- **Cap at two concurrent.** Beyond that, failures get hard to attribute.
- **Resuming needs no values** — the extractor reads its own `data/products.jsonl` and skips completed slugs, so re-running step 1 is safe at any point.
- **Prefer tmux** if you want to attach: `tmux new -s s5`, Ctrl-B then D to detach, `tmux a -t s5` to return.

Both scrapes share one VPN egress. If the second throws `403` while the first is fine, it's the IP, not the code — turn the VPN off.
