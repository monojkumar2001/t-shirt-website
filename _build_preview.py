"""Build a static local preview of Vitrine using theme assets (no Shopify needed)."""
from __future__ import annotations

import json
import re
from pathlib import Path

ROOT = Path(r"d:\WWW\test-project\t-shirt-website")
vs = (ROOT / "sections" / "vs-store.liquid").read_text(encoding="utf-8")
amap = json.loads((ROOT / "assets" / "vs-asset-map.json").read_text(encoding="utf-8"))

# CSS between <style> ... </style> (the big one, not {%- style -%})
styles = re.findall(r"<style>\n(.*?)</style>", vs, re.S)
css = styles[0] if styles else ""
# replace liquid height var
css = css.replace("{{ s.height }}", "100")

# module script
mod = re.search(r'<script type="module">(.*?)</script>', vs, re.S).group(1)

titles = {
    "clothing": [
        "Linen Work Shirt", "City Tee", "Studio Henley", "Rail Polo", "Atelier Crew", "Market Tee",
        "Harbour Shirt", "Lounge Tee", "Utility Shirt", "Sunday Tee", "Archive Tee", "Field Shirt",
        "Gallery Tee", "Studio Shirt", "Rail Tee", "Coast Shirt", "Atelier Tee", "Market Shirt",
    ],
    "caps": [
        "Field Cap", "Trail Cap", "Studio Cap", "Court Cap", "Harbour Cap", "Archive Cap",
        "Gallery Cap", "Market Cap", "Coast Cap", "Atelier Cap", "Rail Cap", "Sunday Cap",
    ],
    "shoes": [
        "Court Sneaker", "City Runner", "Studio Derby", "Harbour Boot", "Trail Runner", "Archive Loafer",
        "Gallery Trainer", "Market Sneaker", "Coast Runner", "Atelier Derby", "Rail Trainer", "Sunday Loafer", "Field Boot",
    ],
    "bags": [
        "Weekend Tote", "Studio Crossbody", "Harbour Duffel", "Market Shopper", "Archive Tote", "Coast Crossbody",
    ],
}
kinds = {"clothing": "Washed olive twill", "caps": "Cotton twill", "shoes": "Leather", "bags": "Canvas"}
px = {"clothing": [600, 900], "caps": [640, 480], "shoes": [700, 420], "bags": [520, 640]}
prices = {"clothing": 48, "caps": 34, "shoes": 98, "bags": 78}
key_map = {"clothing": "tees", "caps": "caps", "shoes": "shoes", "bags": "bags"}

items = []
n = 0
for cat in ["clothing", "caps", "shoes", "bags"]:
    for i, asset in enumerate(amap[key_map[cat]]):
        title = titles[cat][i % len(titles[cat])]
        price = f"${prices[cat] + (i % 7) * 2}.00"
        url = f"../assets/{asset}"
        vid = 3000 + n
        items.append(
            {
                "block": None,
                "cat": cat,
                "title": title,
                "kind": kinds[cat],
                "swap": False,
                "image": url,
                "thumb": url,
                "px": px[cat],
                "product": {
                    "id": 1000 + n,
                    "url": "#",
                    "price": price,
                    "options": ["Size"],
                    "values": [["S", "M", "L", "XL"]],
                    "swatches": [[None, None, None, None]],
                    "images": [{"id": 2000 + n, "src": url, "thumb": url, "alt": title}],
                    "single": False,
                    "plans": [],
                    "needsPlan": False,
                    "selected": vid,
                    "variants": [
                        {
                            "id": vid + j * 100,
                            "options": [size],
                            "available": True,
                            "price": price,
                            "was": "",
                            "min": 1,
                            "step": 1,
                            "max": 0,
                            "img": None,
                        }
                        for j, size in enumerate(["M", "S", "L", "XL"])
                    ],
                },
            }
        )
        n += 1

out_dir = ROOT / "preview"
out_dir.mkdir(exist_ok=True)

html = f"""<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Vitrine · Local Preview</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Archivo:ital,wght@1,800;1,900&display=swap">
  <link rel="stylesheet" href="../assets/base.css">
  <style>
    :root {{
      --vs-ink: #111111;
      --vs-wall: #e8e1d6;
      --vs-floor: #a89e91;
      --vs-wood: #bc9f7c;
      --vs-feature: #26342d;
      --vs-metal: #b8955a;
      --vs-glow: #ffd49a;
      --vs-logo-ink: #efe5cf;
      --vs-ok: #2f9e4f;
      --vs-sans: 'Inter';
      --vs-logo: 'Archivo';
    }}
    :root {{ --header-height: 0px; --header-group-height: 0px; }}
    html, body {{ margin: 0; height: 100%; background: #e8e1d6; overflow: hidden; }}
    .shopify-section.section-virtual-store {{ display: block; }}
    .demo-banner {{
      position: fixed; left: 50%; bottom: 8px; transform: translateX(-50%); z-index: 40;
      max-width: min(920px, calc(100% - 24px)); margin: 0; padding: 0;
      font: 12px/1.45 Inter, system-ui, sans-serif; color: rgba(17,17,17,.55); text-align: center;
      pointer-events: none;
    }}
    /* keep menu above the demo note */
    .vs-menu {{ bottom: clamp(28px, 4.2svh, 42px) !important; }}
    .vs-hint {{ bottom: calc(clamp(28px, 4.2svh, 42px) + 54px) !important; }}
{css}
  </style>
</head>
<body>
  <div id="cart-icon-bubble" hidden aria-hidden="true"></div>
  <section class="shopify-section section-virtual-store">
    <virtual-store
      id="vs-local"
      class="vs is-store"
      data-brand="Vitrine"
      data-slogan="Made to be worn · since 2026"
      data-mannequin="../assets/vs-mannequin.webp"
      data-posters="../assets/vs-poster-1.webp|../assets/vs-poster-2.webp|../assets/vs-poster-3.webp|../assets/vs-poster-4.webp"
      data-cart-url="#cart"
      data-after-add="notice"
      data-fly="1"
      data-add="Add to Cart"
      data-added="Added to cart"
      data-sold-out="Sold out"
      data-unavailable="Unavailable"
      data-one-time="One-time purchase"
      data-cart-icon="#cart-icon-bubble"
      data-count-at="[data-cart-count]"
    >
      <canvas class="vs-canvas" role="img" aria-label="A virtual store you can look around" data-canvas></canvas>
      <div class="vs-vignette" aria-hidden="true"></div>
      <p class="vs-loading" aria-hidden="true">Opening the store</p>
      <div class="vs-mast"><b>Vitrine</b><span>Virtual store</span></div>
      <p class="vs-caption" aria-hidden="true" data-caption></p>
      <p class="vs-hint" aria-hidden="true">Drag to look around · pick a section below</p>
      <nav class="vs-menu" aria-label="Store sections">
        <button type="button" data-go="store" aria-current="true">Store</button>
        <button type="button" data-go="clothing" aria-current="false">Clothing</button>
        <button type="button" data-go="caps" aria-current="false">Caps</button>
        <button type="button" data-go="bags" aria-current="false">Bags</button>
        <button type="button" data-go="shoes" aria-current="false">Shoes</button>
      </nav>
      <div class="vs-flat" data-flat></div>
      <ul class="vs-list" aria-label="All products" data-list></ul>
      <aside class="vs-panel" aria-live="polite" data-panel inert>
        <span class="vs-grab" aria-hidden="true"></span>
        <div class="vs-top">
          <div class="vs-pager" data-pager>
            <button type="button" aria-label="Previous" data-step="-1"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg></button>
            <span data-p-count></span>
            <button type="button" aria-label="Next" data-step="1"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg></button>
          </div>
          <button type="button" class="vs-x" aria-label="Close" data-x><svg width="12" height="12" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19" fill="none" stroke="currentColor" stroke-width="2.2"/></svg></button>
        </div>
        <div class="vs-pi">
          <p class="vs-cat" data-p-cat></p>
          <h2 class="vs-name" data-p-name></h2>
          <p class="vs-price"><span data-p-price></span><s data-p-was hidden></s></p>
          <p class="vs-colour" data-p-colour></p>
          <a class="vs-more" href="#" data-p-link>Full details <span aria-hidden="true">→</span></a>
        </div>
        <div class="vs-gal" role="list" aria-label="Photos" data-p-gal></div>
        <div data-p-opts></div>
        <label class="vs-plan" data-p-plan-row hidden><span>Purchase options</span><select data-p-plan></select></label>
        <div class="vs-buy">
          <div class="vs-qty"><span>Quantity</span><div class="vs-step"><button type="button" data-q="-1" aria-label="One less">−</button><input type="number" inputmode="numeric" value="1" min="1" data-p-qty aria-label="Quantity"><button type="button" data-q="1" aria-label="One more">+</button></div></div>
          <button type="button" class="vs-add" data-p-add>Add to Cart</button>
        </div>
        <a class="vs-view" href="#cart" data-p-view>View cart →</a>
      </aside>
      <div class="vs-toast" role="status" data-toast></div>
      <div class="vs-zoom" data-zoom hidden>
        <img alt="" width="900" height="1200" data-zi>
        <button type="button" class="vs-zb vs-zx" aria-label="Close" data-zx><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19" fill="none" stroke="currentColor" stroke-width="2.2"/></svg></button>
        <button type="button" class="vs-zb vs-zp" aria-label="Previous" data-zs="-1"><svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg></button>
        <button type="button" class="vs-zb vs-zn" aria-label="Next" data-zs="1"><svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg></button>
        <p class="vs-zc" data-zc></p>
      </div>
      <script type="application/json" data-items>
{json.dumps(items, indent=2)}
      </script>
      <script>
        (function (el) {{
          var items = []; try {{ items = JSON.parse(el.querySelector('[data-items]').textContent); }} catch (e) {{}}
          var list = el.querySelector('[data-list]'), grid = el.querySelector('[data-flat]');
          items.forEach(function (it, k) {{
            var li = document.createElement('li'), b = document.createElement('button'); b.type = 'button'; b.dataset.pick = k; b.textContent = it.title; li.appendChild(b); list.appendChild(li);
            var a = document.createElement('a'); a.className = 'vs-card'; a.href = it.product ? it.product.url : '#';
            var pic = document.createElement('span'); pic.className = 'vs-card-pic'; var im = document.createElement('img'); im.src = it.thumb || it.image; im.alt = it.title; im.loading = 'lazy'; im.width = 480; im.height = 600; pic.appendChild(im);
            var n = document.createElement('span'); n.className = 'vs-card-name'; n.textContent = it.title; a.append(pic, n);
            if (it.product) {{ var pr = document.createElement('span'); pr.className = 'vs-card-price'; pr.textContent = it.product.price; a.appendChild(pr); }}
            grid.appendChild(a);
          }});
          var flat = function () {{ el.classList.add('is-flat'); }};
          var c = document.createElement('canvas'), gl = null;
          try {{ gl = window.WebGL2RenderingContext && c.getContext('webgl2'); }} catch (e) {{}}
          if (!gl) return flat();
          setTimeout(function () {{ if (!el.built) flat(); }}, 25000);
        }})(document.currentScript.closest('virtual-store'));
      </script>
      <script type="application/json" data-words>"Clothing|Caps|Bags|Shoes"</script>
    </virtual-store>
  </section>
  <p class="demo-banner">This is a demo of a Shopify section. Product links and the bag are simulated here; on your store they use your own products, Shopify's cart and your theme's cart drawer.</p>
  <script type="module">
{mod}
  </script>
  <script>
    // local cart stub so Add to Cart doesn't hard-fail
    const origFetch = window.fetch.bind(window);
    window.fetch = async (input, init) => {{
      const url = String(input);
      if (url.includes('cart/add.js') || url.endsWith('cart.js') || url.includes('/cart.js')) {{
        const body = {{ item_count: 1, items: [], currency: 'USD', total_price: 4800, sections: {{}} }};
        if (url.includes('cart/add.js')) {{
          return new Response(JSON.stringify({{ items: [{{ id: 1 }}], sections: {{}} }}), {{ status: 200, headers: {{ 'Content-Type': 'application/json' }} }});
        }}
        return new Response(JSON.stringify(body), {{ status: 200, headers: {{ 'Content-Type': 'application/json' }} }});
      }}
      return origFetch(input, init);
    }};
  </script>
</body>
</html>
"""

(out_dir / "index.html").write_text(html, encoding="utf-8")
print(f"wrote {out_dir / 'index.html'} items={len(items)} bytes={len(html)}")
