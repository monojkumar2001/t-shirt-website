import { getProducts, getProductsDetailed } from "@/lib/product";
import { getShopSetting } from "@/lib/shop-setting";

function xml(value: string): string {
  return value
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&apos;");
}

function money(cents: number, currency: string): string {
  return `${(cents / 100).toFixed(2)} ${currency}`;
}

/**
 * /facebook-catalog.xml — Meta (Facebook/Instagram) catalog feed.
 * Product, price, sale price, stock shob backend theke dynamic;
 * admin-e price bodlale feed-eo bodle jay.
 */
export async function GET() {
  const { site_url, shop } = await getShopSetting();
  const list = await getProducts();
  const details = await getProductsDetailed();

  const items = list
    .map((product, index) => {
      const detail = details[index];
      const description = (
        detail?.description?.replace(/<[^>]*>/g, "").trim() ||
        product.kind ||
        product.title
      ).slice(0, 5000);

      const hasSale =
        product.old_price_cents !== null &&
        product.old_price_cents > product.price_cents;

      const fields: [string, string][] = [
        ["g:id", String(product.id)],
        ["g:title", product.title],
        ["g:description", description],
        ["g:link", `${site_url}/products/${product.slug}`],
        ["g:image_link", `${site_url}${product.cutout}`],
        ["g:brand", product.brand?.name || shop.name],
        ["g:condition", "new"],
        [
          "g:availability",
          product.in_stock ? "in stock" : "out of stock",
        ],
        [
          "g:price",
          money(
            hasSale ? product.old_price_cents! : product.price_cents,
            product.currency,
          ),
        ],
      ];

      if (hasSale) {
        fields.push([
          "g:sale_price",
          money(product.price_cents, product.currency),
        ]);
      }
      if (product.category) {
        fields.push(["g:product_type", product.category]);
      }

      return [
        "  <item>",
        ...fields.map(
          ([tag, value]) => `    <${tag}>${xml(value)}</${tag}>`,
        ),
        "  </item>",
      ].join("\n");
    })
    .join("\n");

  const body = [
    '<?xml version="1.0" encoding="UTF-8"?>',
    '<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">',
    "<channel>",
    `<title>${xml(shop.name)}</title>`,
    `<link>${xml(site_url)}</link>`,
    `<description>${xml(shop.bio || `${shop.name} product catalog`)}</description>`,
    items,
    "</channel>",
    "</rss>",
    "",
  ].join("\n");

  return new Response(body, {
    headers: { "Content-Type": "application/xml; charset=utf-8" },
  });
}
