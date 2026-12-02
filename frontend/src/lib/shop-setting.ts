/**
 * Shop setting — backend (Laravel) theke dynamic.
 * Admin-er Shop Setting > Delivery Charges-er niche sitemap URL save korle
 * setai ekhane ashe; backend bondho thakle env / localhost fallback.
 */
const apiBase =
  process.env.NEXT_PUBLIC_API_URL?.replace(/\/$/, "") ||
  "http://127.0.0.1:8000/api";

const fallbackSiteUrl = (
  process.env.NEXT_PUBLIC_SITE_URL || "http://localhost:3000"
).replace(/\/$/, "");

export type ShopSetting = {
  site_url: string;
  sitemap_url: string;
};

export async function getShopSetting(): Promise<ShopSetting> {
  try {
    const res = await fetch(`${apiBase}/shop-setting`, {
      cache: "no-store",
    });
    if (!res.ok) throw new Error(`shop-setting ${res.status}`);

    const json = (await res.json()) as {
      data?: { site_url?: string; sitemap_url?: string };
    };
    const siteUrl = json.data?.site_url?.replace(/\/$/, "") || fallbackSiteUrl;
    const sitemapUrl = json.data?.sitemap_url || `${siteUrl}/sitemap.xml`;

    return { site_url: siteUrl, sitemap_url: sitemapUrl };
  } catch {
    return {
      site_url: fallbackSiteUrl,
      sitemap_url: `${fallbackSiteUrl}/sitemap.xml`,
    };
  }
}
