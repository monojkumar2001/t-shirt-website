import type { MetadataRoute } from "next";
import { getShopSetting } from "@/lib/shop-setting";
import { getProductSlugs } from "@/lib/product";

/**
 * Dynamic sitemap.xml — base URL hard-coded na, backend-er Shop Setting
 * (GET /api/shop-setting) theke ashe, jeta admin panel theke change kora jay.
 * Home (virtual store) + prottek active product-er detail page
 * (/products/[slug], backend /api/products theke slug ashe);
 * /checkout robots-e disallow, tai ekhane rakha hoy ni.
 */
export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const { site_url } = await getShopSetting();
  const slugs = await getProductSlugs();

  return [
    {
      url: `${site_url}/`,
      lastModified: new Date(),
      changeFrequency: "weekly",
      priority: 1,
    },
    ...slugs.map((slug) => ({
      url: `${site_url}/products/${slug}`,
      lastModified: new Date(),
      changeFrequency: "weekly" as const,
      priority: 0.8,
    })),
  ];
}
