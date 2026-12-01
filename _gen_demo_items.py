import json
from pathlib import Path

root = Path(r"d:\WWW\test-project\t-shirt-website")
m = json.loads((root / "assets" / "vs-asset-map.json").read_text(encoding="utf-8"))

kinds = {
    "clothing": (
        "tees",
        "Washed olive twill",
        48,
        [
            "Linen Work Shirt",
            "City Tee",
            "Studio Henley",
            "Rail Polo",
            "Atelier Crew",
            "Market Tee",
            "Harbour Shirt",
            "Lounge Tee",
            "Utility Shirt",
            "Sunday Tee",
            "Archive Tee",
            "Field Shirt",
            "Gallery Tee",
            "Studio Shirt",
            "Rail Tee",
            "Coast Shirt",
            "Atelier Tee",
            "Market Shirt",
        ],
    ),
    "caps": (
        "caps",
        "Cotton twill",
        34,
        [
            "Field Cap",
            "Trail Cap",
            "Studio Cap",
            "Court Cap",
            "Harbour Cap",
            "Archive Cap",
            "Gallery Cap",
            "Market Cap",
            "Coast Cap",
            "Atelier Cap",
            "Rail Cap",
            "Sunday Cap",
        ],
    ),
    "shoes": (
        "shoes",
        "Leather",
        98,
        [
            "Court Sneaker",
            "City Runner",
            "Studio Derby",
            "Harbour Boot",
            "Trail Runner",
            "Archive Loafer",
            "Gallery Trainer",
            "Market Sneaker",
            "Coast Runner",
            "Atelier Derby",
            "Rail Trainer",
            "Sunday Loafer",
            "Field Boot",
        ],
    ),
    "bags": (
        "bags",
        "Canvas",
        78,
        [
            "Weekend Tote",
            "Studio Crossbody",
            "Harbour Duffel",
            "Market Shopper",
            "Archive Tote",
            "Coast Crossbody",
        ],
    ),
}

px_for = {
    "clothing": "[600, 900]",
    "caps": "[640, 480]",
    "shoes": "[700, 420]",
    "bags": "[520, 640]",
}

lines = [
    "{%- comment -%} Demo cut-outs from theme assets when enable_demo is on. {%- endcomment -%}",
    "{%- liquid",
    "  assign demo_first = true",
    "-%}",
]

n = 0
for cat, (key, kind, base_price, titles) in kinds.items():
    for i, asset in enumerate(m[key]):
        title = titles[i % len(titles)]
        price = f"${base_price + (i % 7) * 2}.00"
        vid = 3000 + n
        lines.append("{%- if demo_first == false -%},{%- endif -%}{%- assign demo_first = false -%}")
        lines.append("{")
        lines.append('  "block": null,')
        lines.append(f'  "cat": {json.dumps(cat)},')
        lines.append(f'  "title": {json.dumps(title)},')
        lines.append(f'  "kind": {json.dumps(kind)},')
        lines.append('  "swap": false,')
        lines.append(f'  "image": {{{{ \'{asset}\' | asset_url | json }}}},')
        lines.append(f'  "thumb": {{{{ \'{asset}\' | asset_url | json }}}},')
        lines.append(f'  "px": {px_for[cat]},')
        lines.append('  "product": {')
        lines.append(
            f'    "id": {1000 + n}, "url": {{{{ routes.all_products_collection_url | json }}}}, "price": {json.dumps(price)},'
        )
        lines.append('    "options": ["Size"],')
        lines.append('    "values": [["S","M","L","XL"]],')
        lines.append("    \"swatches\": [[null,null,null,null]],")
        lines.append(
            f'    "images": [{{"id": {2000 + n}, "src": {{{{ \'{asset}\' | asset_url | json }}}}, "thumb": {{{{ \'{asset}\' | asset_url | json }}}}, "alt": {json.dumps(title)}}}],'
        )
        lines.append('    "single": false,')
        lines.append('    "plans": [],')
        lines.append('    "needsPlan": false,')
        lines.append(f'    "selected": {vid},')
        variants = []
        for j, size in enumerate(["M", "S", "L", "XL"]):
            variants.append(
                "{"
                + f'"id": {vid + j * 100}, "options": [{json.dumps(size)}], "available": true, "price": {json.dumps(price)}, "was": "", "min": 1, "step": 1, "max": 0, "img": null'
                + "}"
            )
        lines.append(f'    "variants": [{", ".join(variants)}]')
        lines.append("  }")
        lines.append("}")
        n += 1

out = root / "snippets" / "vs-demo-items.liquid"
out.write_text("\n".join(lines) + "\n", encoding="utf-8")
print(f"wrote {out} items={n}")
