"""Scaffold a complete Shopify OS 2.0 theme around Vitrine and flatten cutout assets."""
from __future__ import annotations

import json
import shutil
from pathlib import Path

ROOT = Path(r"d:\WWW\test-project\t-shirt-website")
IMG = ROOT / "assets" / "image"
ASSETS = ROOT / "assets"

# --- flatten cutouts into Shopify-compatible flat assets ---
MAP = []

def copy_flat(src: Path, name: str):
    dest = ASSETS / name
    shutil.copy2(src, dest)
    MAP.append((src.relative_to(IMG).as_posix(), name))
    return name

tees = sorted((IMG / "t-shirt").glob("*.webp"))
caps = sorted((IMG / "caps").glob("*.webp"), key=lambda p: (len(p.stem), p.stem))
shoes = sorted((IMG / "shoes").glob("*.webp"), key=lambda p: (len(p.stem), p.stem))
bags = sorted((IMG / "bags").glob("*.webp"), key=lambda p: (len(p.stem), p.stem))

tee_assets = [copy_flat(p, f"vs-tee-{p.stem.replace('-front','')}.webp") for p in tees]
cap_assets = [copy_flat(p, f"vs-cap-{p.stem.split('-')[-1]}.webp") for p in caps]
shoe_assets = [copy_flat(p, f"vs-shoe-{p.stem.split('-')[-1]}.webp") for p in shoes]
bag_assets = [copy_flat(p, f"vs-bag-{p.stem.split('-')[-1]}.webp") for p in bags]
mannequin = copy_flat(IMG / "mannequin.webp", "vs-mannequin.webp")
posters = [copy_flat(IMG / f"poster-{i}.webp", f"vs-poster-{i}.webp") for i in range(1, 5)]

# Write asset map for docs/checks
(ROOT / "assets" / "vs-asset-map.json").write_text(
    json.dumps({"tees": tee_assets, "caps": cap_assets, "shoes": shoe_assets, "bags": bag_assets, "mannequin": mannequin, "posters": posters}, indent=2),
    encoding="utf-8",
)

dirs = [
    "layout",
    "config",
    "locales",
    "snippets",
    "templates",
    "templates/customers",
    "sections",
]
for d in dirs:
    (ROOT / d).mkdir(parents=True, exist_ok=True)

# Demo item definitions for Liquid generation helper
demo = {
    "clothing": [
        ("Linen Work Shirt", "Washed olive twill", tee_assets[i % len(tee_assets)], 48 + i)
        for i, _ in enumerate(tee_assets)
    ],
    "caps": [
        ("Field Cap", "Cotton twill", cap_assets[i % len(cap_assets)], 32 + (i % 5))
        for i, _ in enumerate(cap_assets)
    ],
    "shoes": [
        ("Court Sneaker", "Leather", shoe_assets[i % len(shoe_assets)], 98 + i)
        for i, _ in enumerate(shoe_assets)
    ],
    "bags": [
        ("Weekend Tote", "Canvas", bag_assets[i % len(bag_assets)], 78 + i)
        for i, _ in enumerate(bag_assets)
    ],
}
(ROOT / "snippets" / "vs-demo-catalog.json").write_text(json.dumps(demo, indent=2), encoding="utf-8")
print("flattened", len(tee_assets), "tees", len(cap_assets), "caps", len(shoe_assets), "shoes", len(bag_assets), "bags")
print("done scaffold prep")
