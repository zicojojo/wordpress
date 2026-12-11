#!/usr/bin/env bash
set -euo pipefail
url=$1; out=${2:-parity}; port=${3:-8080}; mkdir -p "$out"
chrome=$(command -v chromium || command -v chromium-browser || command -v google-chrome)
for w in 390 768 1440; do
  "$chrome" --headless --disable-gpu --hide-scrollbars \
    --window-size="$w,2400" --screenshot="$out/source-$w.png" "$url"
  "$chrome" --headless --disable-gpu --hide-scrollbars \
    --window-size="$w,2400" --screenshot="$out/build-$w.png" "http://localhost:$port"
done
