import { getProducts } from "@/lib/product";
import { getShopSetting } from "@/lib/shop-setting";

/**
 * /llms.txt — AI discovery file (llmstxt.org format).
 * Shop name, bio ar product list backend theke dynamic; admin product
 * add/edit korlei file nije theke update hoy.
 */
export async function GET() {
  const { site_url, shop } = await getShopSetting();
  const products = await getProducts();

  const lines: string[] = [
    `# ${shop.name}`,
    "",
    `> ${shop.bio || "A walk-in virtual clothing store — browse clothing, caps, shoes and bags in a 3D room and order online."}`,
    "",
    `Store: ${site_url}`,
    "",
    "## Products",
    "",
  ];

  for (const product of products) {
    const meta = [
      product.price,
      product.category,
      product.brand?.name,
      product.in_stock ? "In stock" : "Sold out",
    ]
      .filter(Boolean)
      .join(" · ");
    lines.push(
      `- [${product.title}](${site_url}/products/${product.slug}): ${meta}`,
    );
  }

  lines.push(
    "",
    "## Pages",
    "",
    `- [Virtual store](${site_url}/): Browse the full store in 3D.`,
    `- [Sitemap](${site_url}/sitemap.xml)`,
    `- [Full catalog (text)](${site_url}/llms-full.txt)`,
    "",
  );

  return new Response(lines.join("\n"), {
    headers: { "Content-Type": "text/plain; charset=utf-8" },
  });
}
