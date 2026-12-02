import type { MetadataRoute } from "next";
import { getShopSetting } from "@/lib/shop-setting";

/**
 * Dynamic sitemap.xml — base URL hard-coded na, backend-er Shop Setting
 * (GET /api/shop-setting) theke ashe, jeta admin panel theke change kora jay.
 * Storefront-er indexable route ekhon shudhu home (virtual store);
 * /checkout robots-e disallow, tai ekhane rakha hoy ni.
 */
export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const { site_url } = await getShopSetting();

  return [
    {
      url: `${site_url}/`,
      lastModified: new Date(),
      changeFrequency: "weekly",
      priority: 1,
    },
  ];
}
