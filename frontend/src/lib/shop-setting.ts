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

export type ShopInfo = {
  name: string;
  email: string | null;
  phone: string | null;
  country: string | null;
  address: string | null;
  bio: string | null;
};

export type ShopSetting = {
  site_url: string;
  sitemap_url: string;
  shop: ShopInfo;
  vat_percentage: number | null;
  maintain_stock: boolean;
  show_sold_count: boolean;
};

const fallbackShop: ShopInfo = {
  name: "VibesVeste",
  email: null,
  phone: null,
  country: null,
  address: null,
  bio: null,
};

export async function getShopSetting(): Promise<ShopSetting> {
  try {
    const res = await fetch(`${apiBase}/shop-setting`, {
      cache: "no-store",
    });
    if (!res.ok) throw new Error(`shop-setting ${res.status}`);

    const json = (await res.json()) as {
      data?: {
        site_url?: string;
        sitemap_url?: string;
        shop?: Partial<ShopInfo>;
        vat_percentage?: number | string | null;
        maintain_stock?: boolean;
        show_sold_count?: boolean;
      };
    };
    const siteUrl = json.data?.site_url?.replace(/\/$/, "") || fallbackSiteUrl;
    const sitemapUrl = json.data?.sitemap_url || `${siteUrl}/sitemap.xml`;
    const vat = Number(json.data?.vat_percentage);

    return {
      site_url: siteUrl,
      sitemap_url: sitemapUrl,
      shop: { ...fallbackShop, ...(json.data?.shop ?? {}) },
      vat_percentage: Number.isFinite(vat) && vat > 0 ? vat : null,
      maintain_stock: json.data?.maintain_stock === true,
      show_sold_count: json.data?.show_sold_count === true,
    };
  } catch {
    return {
      site_url: fallbackSiteUrl,
      sitemap_url: `${fallbackSiteUrl}/sitemap.xml`,
      shop: fallbackShop,
      vat_percentage: null,
      maintain_stock: false,
      show_sold_count: false,
    };
  }
}
