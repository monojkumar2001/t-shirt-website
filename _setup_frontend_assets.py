from pathlib import Path
import shutil

root = Path(r"d:/WWW/test-project/t-shirt-website")
src = root / "assets"
dst = root / "frontend" / "public" / "cutouts"
dst.mkdir(parents=True, exist_ok=True)
n = 0
for p in src.glob("vs-*.webp"):
    shutil.copy2(p, dst / p.name)
    n += 1
print(f"copied {n} cutouts -> {dst}")

pv = root / "frontend" / "public" / "vitrine-static"
if pv.exists():
    shutil.rmtree(pv)
pv.mkdir(parents=True)
html = (root / "preview" / "index.html").read_text(encoding="utf-8")
html = html.replace("../assets/", "/cutouts/")
# drop base.css link; preview embeds vitrine CSS already
html = html.replace('<link rel="stylesheet" href="/cutouts/base.css">', "")
(pv / "index.html").write_text(html, encoding="utf-8")
print(f"wrote {pv / 'index.html'}")
