/**
 * Product detail — backend (Laravel) GET /api/products/{slug} theke dynamic.
 * Admin panel-e product edit korlei ei page change hoy; kichu hard-coded na.
 */
const apiBase =
  process.env.NEXT_PUBLIC_API_URL?.replace(/\/$/, "") ||
  "http://127.0.0.1:8000/api";

export type ProductVariant = {
  id: number;
  sku?: string | null;
  options: string[];
  price_cents: number;
  available: boolean;
};

export type ProductDetail = {
  id: number;
  slug: string;
  product_code: string | null;
  title: string;
  kind: string | null;
  category: string | null;
  brand: { id: number; name: string; slug: string } | null;
  colors: { id: number; name: string; slug: string; hex_code: string | null }[];
  sizes: { id: number; name: string; slug: string }[];
  price: string;
  price_cents: number;
  old_price: string | null;
  old_price_cents: number | null;
  stock_quantity: number;
  sold_count: number;
  in_stock?: boolean;
  currency: string;
  cutout: string;
  description: string | null;
  warranty: string | null;
  return_policy: string | null;
  whatsapp_number: string | null;
  delivery_time: string | null;
  details: { detail_type: string; description: string }[];
  images: { path: string; alt_text: string | null }[];
  seo: {
    title: string | null;
    description: string | null;
    keywords: string | null;
  };
  variants: ProductVariant[];
};

export async function getProduct(slug: string): Promise<ProductDetail | null> {
  try {
    const res = await fetch(`${apiBase}/products/${encodeURIComponent(slug)}`, {
      cache: "no-store",
    });
    if (!res.ok) return null;

    const json = (await res.json()) as { data?: ProductDetail };
    return json.data ?? null;
  } catch {
    return null;
  }
}

export type ProductListItem = {
  id: number;
  slug: string;
  title: string;
  kind: string | null;
  category: string | null;
  brand: { id: number; name: string; slug: string } | null;
  colors: { id: number; name: string; slug: string; hex_code: string | null }[];
  sizes: { id: number; name: string; slug: string }[];
  price: string;
  price_cents: number;
  old_price: string | null;
  old_price_cents: number | null;
  currency: string;
  cutout: string;
  in_stock: boolean;
};

/** Catalog feed (facebook-catalog.xml, llms.txt) er jonno product list. */
export async function getProducts(): Promise<ProductListItem[]> {
  try {
    const res = await fetch(`${apiBase}/products`, { cache: "no-store" });
    if (!res.ok) return [];

    const json = (await res.json()) as { data?: ProductListItem[] };
    return json.data ?? [];
  } catch {
    return [];
  }
}

/** Feed-er (llms-full, facebook-catalog) jonno ek call-ei shob detail. */
export async function getProductsDetailed(): Promise<ProductDetail[]> {
  try {
    const res = await fetch(`${apiBase}/products?detailed=1`, {
      cache: "no-store",
    });
    if (!res.ok) return [];

    const json = (await res.json()) as { data?: ProductDetail[] };
    return json.data ?? [];
  } catch {
    return [];
  }
}

/** Sitemap-er jonno shudhu slug list (inactive product API-te ashe na). */
export async function getProductSlugs(): Promise<string[]> {
  const products = await getProducts();
  return products.map((p) => p.slug).filter((slug) => slug !== "");
}

/** Product-er size list: admin-assigned sizes, na thakle variant options theke. */
export function productSizes(product: ProductDetail): string[] {
  if (product.sizes.length > 0) {
    return product.sizes.map((s) => s.name);
  }

  const fromVariants = product.variants.flatMap((v) => v.options ?? []);
  return [...new Set(fromVariants)];
}

/** Kono variant available thaklei in stock (storefront room-er motoi niyom). */
export function productInStock(product: ProductDetail): boolean {
  if (product.variants.length === 0) return true;
  return product.variants.some((v) => v.available);
}
