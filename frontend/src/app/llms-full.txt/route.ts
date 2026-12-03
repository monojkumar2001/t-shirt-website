import {
  getProductsDetailed,
  productInStock,
  productSizes,
} from "@/lib/product";
import { getShopSetting } from "@/lib/shop-setting";

/**
 * /llms-full.txt — AI discovery file-er extended version: prottek
 * product-er puro detail (description, size, color, warranty,
 * delivery, return policy) backend theke dynamic.
 */
export async function GET() {
  const { site_url, shop } = await getShopSetting();
  const details = await getProductsDetailed();

  const lines: string[] = [
    `# ${shop.name} — full catalog`,
    "",
    `> ${shop.bio || "A walk-in virtual clothing store — browse clothing, caps, shoes and bags in a 3D room and order online."}`,
    "",
    `Store: ${site_url}`,
    "",
  ];

  details.forEach((product) => {
    lines.push(`## ${product.title}`, "");
    lines.push(`URL: ${site_url}/products/${product.slug}`);
    if (product.kind) lines.push(`Kind: ${product.kind}`);
    if (product.brand) lines.push(`Brand: ${product.brand.name}`);
    if (product.category) lines.push(`Category: ${product.category}`);

    const priceLine =
      product.old_price_cents !== null &&
      product.old_price_cents > product.price_cents
        ? `Price: ${product.price} (was ${product.old_price})`
        : `Price: ${product.price}`;
    lines.push(priceLine);
    lines.push(
      `Availability: ${productInStock(product) ? "In stock" : "Sold out"}`,
    );

    const sizes = productSizes(product);
    if (sizes.length > 0) lines.push(`Sizes: ${sizes.join(", ")}`);
    if (product.colors.length > 0) {
      lines.push(
        `Colors: ${product.colors.map((c) => c.name).join(", ")}`,
      );
    }
    if (product.delivery_time) {
      lines.push(`Delivery time: ${product.delivery_time}`);
    }
    if (product.warranty) lines.push(`Warranty: ${product.warranty}`);
    if (product.return_policy) {
      lines.push(`Return policy: ${product.return_policy}`);
    }

    for (const detail of product.details) {
      lines.push(`${detail.detail_type}: ${detail.description}`);
    }

    if (product.description) {
      lines.push(
        "",
        product.description.replace(/<[^>]*>/g, "").trim(),
      );
    }

    lines.push("");
  });

  return new Response(lines.join("\n"), {
    headers: { "Content-Type": "text/plain; charset=utf-8" },
  });
}
