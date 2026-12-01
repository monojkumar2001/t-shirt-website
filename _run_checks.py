from __future__ import annotations

import json
import re
import subprocess
from pathlib import Path

ROOT = Path(r"d:\WWW\test-project\t-shirt-website")
errors: list[str] = []
ok: list[str] = []

# Required theme files
required = [
    "layout/theme.liquid",
    "layout/password.liquid",
    "config/settings_schema.json",
    "config/settings_data.json",
    "locales/en.default.json",
    "sections/vs-store.liquid",
    "sections/header.liquid",
    "sections/footer.liquid",
    "sections/cart-drawer.liquid",
    "sections/header-group.json",
    "sections/footer-group.json",
    "templates/index.json",
    "templates/product.json",
    "templates/collection.json",
    "templates/cart.json",
    "assets/base.css",
    "assets/theme.js",
    "snippets/vs-demo-items.liquid",
    "snippets/meta-tags.liquid",
]
for rel in required:
    p = ROOT / rel
    if p.exists():
        ok.append(f"exists:{rel}")
    else:
        errors.append(f"missing:{rel}")

# JSON validity
for p in list((ROOT / "config").glob("*.json")) + list((ROOT / "templates").rglob("*.json")) + list((ROOT / "sections").glob("*.json")) + list((ROOT / "locales").glob("*.json")):
    try:
        json.loads(p.read_text(encoding="utf-8"))
        ok.append(f"json:{p.relative_to(ROOT)}")
    except Exception as e:
        errors.append(f"json_error:{p.relative_to(ROOT)}:{e}")

# index includes vs-store
index = json.loads((ROOT / "templates" / "index.json").read_text(encoding="utf-8"))
types = [v.get("type") for v in index.get("sections", {}).values()]
if "vs-store" in types:
    ok.append("homepage:vs-store")
else:
    errors.append("homepage missing vs-store")

# vs-store schema + demo wiring
vs = (ROOT / "sections" / "vs-store.liquid").read_text(encoding="utf-8")
if "enable_demo" not in vs:
    errors.append("vs-store missing enable_demo")
else:
    ok.append("vs-store:enable_demo")
if "render 'vs-demo-items'" not in vs and 'render "vs-demo-items"' not in vs:
    errors.append("vs-store missing demo render")
else:
    ok.append("vs-store:demo_render")

sm = re.search(r"\{% schema %\}(.*?)\{% endschema %\}", vs, re.S)
try:
    schema = json.loads(sm.group(1))
    ids = [s.get("id") for s in schema.get("settings", []) if isinstance(s, dict) and s.get("id")]
    if "enable_demo" in ids:
        ok.append("schema:enable_demo")
    else:
        errors.append("schema missing enable_demo id")
except Exception as e:
    errors.append(f"schema_parse:{e}")

# JS syntax
m = re.search(r'<script type="module">(.*?)</script>', vs, re.S)
js = re.sub(r"^import .+?;\n", "// import\n", m.group(1))
tmp = ROOT / "_check.js"
tmp.write_text(js, encoding="utf-8")
r = subprocess.run(["node", "--check", str(tmp)], capture_output=True, text=True)
tmp.unlink(missing_ok=True)
if r.returncode == 0:
    ok.append("js:module_syntax")
else:
    errors.append(f"js_syntax:{r.stderr.strip()}")

theme_js = ROOT / "assets" / "theme.js"
r2 = subprocess.run(["node", "--check", str(theme_js)], capture_output=True, text=True)
if r2.returncode == 0:
    ok.append("js:theme_syntax")
else:
    errors.append(f"theme_js:{r2.stderr.strip()}")

# Assets present
for name in ["vs-mannequin.webp", "vs-poster-1.webp", "vs-tee-g1.webp", "vs-cap-1.webp", "vs-shoe-1.webp", "vs-bag-4.webp"]:
    if (ROOT / "assets" / name).exists():
        ok.append(f"asset:{name}")
    else:
        errors.append(f"missing_asset:{name}")

# No nested assets/image
if (ROOT / "assets" / "image").exists():
    errors.append("nested assets/image still present (Shopify unsupported)")
else:
    ok.append("assets:flat")

# layout requirements
layout = (ROOT / "layout" / "theme.liquid").read_text(encoding="utf-8")
for needle in ["content_for_header", "content_for_layout", "cart-drawer", "header-group"]:
    if needle in layout:
        ok.append(f"layout:{needle}")
    else:
        errors.append(f"layout missing {needle}")

print("OK", len(ok))
print("ERRORS", len(errors))
for e in errors:
    print("ERR", e)
if not errors:
    print("ALL_CHECKS_PASSED")
