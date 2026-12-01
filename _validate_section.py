from pathlib import Path
import re, subprocess, json, sys

root = Path(r'd:\WWW\test-project\t-shirt-website')
p = root / 'sections' / 'vs-store.liquid'
text = p.read_text(encoding='utf-8')

m = re.search(r'<script type="module">(.*?)</script>', text, re.S)
assert m, 'module script missing'
js = m.group(1)
js_check = re.sub(r'^import .+?;\n', '// import stub\n', js)
tmp = root / '_check.js'
tmp.write_text(js_check, encoding='utf-8')
r = subprocess.run(['node', '--check', str(tmp)], capture_output=True, text=True)
print('node_check_exit', r.returncode)
if r.stderr:
    print(r.stderr)
tmp.unlink(missing_ok=True)

# also check inline script
m2 = re.search(r'<script>\s*\(function \(el\)(.*?</script>)', text, re.S)
print('inline_boot_script', bool(m2))

sm = re.search(r'\{% schema %\}(.*?)\{% endschema %\}', text, re.S)
schema = json.loads(sm.group(1))
print('schema_ok', schema['name'], 'settings', len(schema['settings']), 'blocks', len(schema['blocks']))

# known broken patterns from chat corruption
bad = []
for pat, label in [
    (r"url\(\"w\.image\"\)", 'broken swatch url'),
    (r"my-H/2px", 'broken fly transform'),
    (r"\('\ \[data-p-count\]", 'broken pager $'),
    (r"0\.05\*strength", 'broken plaster rgba'),
    (r"VS_MODULE_PLACEHOLDER", 'module placeholder left'),
]:
    if re.search(pat, text):
        bad.append(label)
print('corruption_flags', bad or 'none')

imgs = sorted((root / 'assets' / 'image').rglob('*.webp'))
print('cutouts', len(imgs))
for i in imgs:
    print(i.relative_to(root / 'assets' / 'image'))
