# New site

Edit the three values, run this block. It creates the site directory, writes its `env.sh`, and generates that site's own `RUNBOOK.md` from `_factory/RUNBOOK.template.md` with the values baked in.

```bash
SITE=site-three
PORT=8082
URL=https://supervapeshop.com

TPL="$HOME/Documents/Projects/wordpress/_factory/RUNBOOK.template.md"
DIR="$HOME/Documents/Projects/wordpress/$SITE"
[ -f "$TPL" ] || { echo "missing $TPL"; exit 1; }
mkdir -p "$DIR/data"
printf 'SITE=%s\nPORT=%s\nURL=%s\nDIR=%s\n. %s\n' \
  "$SITE" "$PORT" "$URL" "$DIR" \
  "$HOME/Documents/Projects/wordpress/.venv/bin/activate" > "$DIR/env.sh"
sed "s#__SITE__#$SITE#g; s#__PORT__#$PORT#g; s#__URL__#$URL#g" \
  "$TPL" > "$DIR/RUNBOOK.md"
grep -c "wordpress/$SITE/env.sh" "$DIR/RUNBOOK.md"
echo "generated $DIR/RUNBOOK.md"
```

Expect `13` from the grep — one header per phase plus the starting-another-site example. A lower number means the template is broken and the generated file will have wrong paths.

Then open `$DIR/RUNBOOK.md` and start at section 1. Nothing to copy, nothing to sed.

## Notes

- Re-running this block for an existing site overwrites that site's `RUNBOOK.md` and `env.sh`. Harmless, both derive from the same values.
- Increment `PORT` by one per site. `site-six` is 8085, so the next is 8086.
- Never run this while another site has work in progress unless you intend to switch — it does not touch the other site's files, but it does move your attention.
- Two scrapes concurrent maximum, different hosts only.
- Both share one VPN egress. If the second throws `403` while the first is fine, it's the IP, not the code — turn the VPN off.