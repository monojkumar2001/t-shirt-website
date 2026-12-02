import type { MetadataRoute } from "next";
import { getShopSetting } from "@/lib/shop-setting";

/** Dynamic robots.txt — Sitemap line-ta backend-er saved sitemap URL theke ashe. */
export default async function robots(): Promise<MetadataRoute.Robots> {
  const { sitemap_url } = await getShopSetting();

  return {
    rules: {
      userAgent: "*",
      allow: "/",
      disallow: "/checkout",
    },
    sitemap: sitemap_url,
  };
}
