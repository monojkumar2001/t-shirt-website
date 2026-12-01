# Vitrine Store (Shopify OS 2.0)

A complete Online Store 2.0 theme built around the **Vitrine** walk-in 3D store section (`sections/vs-store.liquid`).

## Quick start

1. Install [Shopify CLI](https://shopify.dev/docs/api/shopify-cli).
2. From this folder:

```bash
shopify theme push --unpublished
```

3. In admin: **Online Store → Themes → Customize**.
4. The homepage already includes the **Vitrine** section with demo cut-outs enabled.

## Connect real products

1. Upload transparent PNG/WebP cut-outs (Content → Files), or use product images that are already cut-outs.
2. In the Vitrine section, add **Product** blocks (rail / caps / shoes / bags) **or** assign collections.
3. Optional product metafield: `custom.cutout` (file/image).
4. Turn off **Show demo cut-outs from theme assets**.
5. Set **After adding to the cart** to open the theme drawer (default) or go to the cart page.

## Theme structure

- `layout/theme.liquid` — base layout, header/footer groups, cart drawer
- `sections/vs-store.liquid` — Vitrine 3D store
- `templates/index.json` — homepage with Vitrine
- `assets/vs-*.webp` — bundled demo cut-outs, mannequin, posters
- `_source/cutouts/` — original nested source images (not uploaded)

## Cart integration

Header cart control `#cart-icon-bubble` and `[data-cart-count]` match Vitrine’s fly-to-cart selectors. The `cart-drawer` custom element supports Dawn-style `renderContents` / `getSectionsToRender` hooks.
