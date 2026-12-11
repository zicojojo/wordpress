#!/usr/bin/env bash
cd /home/silk-keith/Documents/Projects/wordpress
running() {
  for p in $(pgrep -f 'extract/(wc|astro|shopify)\.py'); do
    readlink /proc/$p/cwd 2>/dev/null
  done | grep -oE 'site-[a-z]+' | sort -u | wc -l
}
for s in site-six site-three site-four; do
  while [ "$(running)" -ge 2 ]; do sleep 20; done
  echo "starting $s at $(date +%H:%M:%S)"
  ( source ./$s/env.sh && cd "$DIR" && \
    DELAY=0.15 nohup python ../_factory/extract/detect.py "$URL" --run > scrape.log 2>&1 & )
  sleep 15
done
echo "all queued"
