import type { Metadata } from "next";
import Link from "next/link";
import { Suspense } from "react";
import { notFound } from "next/navigation";
import {
  getProduct,
  productInStock,
  productSizes,
  type ProductDetail,
} from "@/lib/product";
import { getShopSetting } from "@/lib/shop-setting";
import { formatMoney } from "@/lib/cart-storage";
import AddToCart from "./AddToCart";

type Props = { params: Promise<{ slug: string }> };

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const product = await getProduct(slug);

  if (!product) {
    return { title: "Product not found | vibesveste" };
  }

  const { site_url } = await getShopSetting();
  const title = product.seo.title || `${product.title} | vibesveste`;
  const description =
    product.seo.description ||
    product.description?.replace(/<[^>]*>/g, "").slice(0, 160) ||
    `${product.title} — shop now at vibesveste.`;

  return {
    title,
    description,
    keywords: product.seo.keywords || undefined,
    alternates: { canonical: `${site_url}/products/${product.slug}` },
    openGraph: {
      title,
      description,
      url: `${site_url}/products/${product.slug}`,
      images: [{ url: `${site_url}${product.cutout}` }],
    },
  };
}

function MetaRow({ label, value }: { label: string; value: string }) {
  return (
    <div className="flex gap-3 border-b border-neutral-100 py-3 text-sm last:border-0">
      <span className="w-36 shrink-0 font-semibold text-neutral-500">{label}</span>
      <span className="whitespace-pre-line">{value}</span>
    </div>
  );
}

export default function ProductPage(props: Props) {
  return (
    <Suspense
      fallback={
        <main className="h-svh overflow-y-auto bg-[#f4f1ec] px-4 py-10 text-[#171717]">
          <div className="mx-auto max-w-6xl">
            <p className="text-sm text-neutral-500">Loading product…</p>
          </div>
        </main>
      }
    >
      <ProductContent {...props} />
    </Suspense>
  );
}

async function ProductContent({ params }: Props) {
  const { slug } = await params;
  const product: ProductDetail | null = await getProduct(slug);

  if (!product) notFound();

  const { site_url, show_sold_count } = await getShopSetting();
  const sizes = productSizes(product);
  const colors = product.colors.map((c) => c.name);
  // Backend /api/products in_stock-i stock niyom (variant + Maintain
  // Stock toggle) follow kore; na thakle variant theke hisab kori.
  const inStock =
    typeof product.in_stock === "boolean"
      ? product.in_stock
      : productInStock(product);
  const showSold = show_sold_count && (product.sold_count ?? 0) > 0;
  const hasOldPrice =
    product.old_price_cents !== null &&
    product.old_price_cents > product.price_cents;
  const gallery = [
    { path: product.cutout, alt_text: product.title },
    ...product.images.filter((image) => image.path !== product.cutout),
  ];

  const whatsappDigits = (product.whatsapp_number || "").replace(/[^\d]/g, "");
  const whatsappUrl = whatsappDigits
    ? `https://wa.me/${whatsappDigits}?text=${encodeURIComponent(
        `Hi, I want to order: ${product.title} (${product.price})`,
      )}`
    : null;

  const jsonLd = {
    "@context": "https://schema.org",
    "@type": "Product",
    name: product.title,
    image: [`${site_url}${product.cutout}`],
    description:
      product.seo.description ||
      product.description?.replace(/<[^>]*>/g, "") ||
      undefined,
    brand: product.brand
      ? { "@type": "Brand", name: product.brand.name }
      : undefined,
    offers: {
      "@type": "Offer",
      url: `${site_url}/products/${product.slug}`,
      priceCurrency: product.currency,
      price: (product.price_cents / 100).toFixed(2),
      availability: inStock
        ? "https://schema.org/InStock"
        : "https://schema.org/OutOfStock",
    },
  };

  return (
    <main className="h-svh overflow-y-auto bg-[#f4f1ec] text-[#171717]">
      <script
        type="application/ld+json"
        dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }}
      />

      <div className="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        <header className="mb-8 flex items-center justify-between">
          <Link href="/" className="font-black tracking-[0.22em]">
            VIBESVESTE
          </Link>
          <Link
            href="/"
            className="rounded-full border border-neutral-300 bg-white px-4 py-2 text-sm font-semibold transition hover:border-neutral-900"
          >
            ← Back to store
          </Link>
        </header>

        <div className="grid gap-8 md:grid-cols-2">
          <section className="rounded-3xl border border-neutral-200 bg-white p-6">
            {/* eslint-disable-next-line @next/next/no-img-element */}
            <img
              src={gallery[0].path}
              alt={gallery[0].alt_text || product.title}
              className="mx-auto max-h-[520px] w-auto object-contain"
            />
            {gallery.length > 1 && (
              <div className="mt-4 flex flex-wrap justify-center gap-2">
                {gallery.map((image) => (
                  // eslint-disable-next-line @next/next/no-img-element
                  <img
                    key={image.path}
                    src={image.path}
                    alt={image.alt_text || product.title}
                    className="h-16 w-14 rounded-lg border border-neutral-200 object-contain"
                  />
                ))}
              </div>
            )}
          </section>

          <section className="rounded-3xl border border-neutral-200 bg-white p-6 sm:p-8">
            <p className="text-xs font-bold uppercase tracking-[0.18em] text-neutral-400">
              {[product.category, product.brand?.name]
                .filter(Boolean)
                .join(" · ")}
            </p>
            <h1 className="mt-2 text-3xl font-black">{product.title}</h1>
            {product.kind && (
              <p className="mt-1 text-neutral-500">{product.kind}</p>
            )}

            <div className="mt-5 flex flex-wrap items-baseline gap-3">
              <span className="text-3xl font-black">{product.price}</span>
              {hasOldPrice && (
                <>
                  <span className="text-lg text-neutral-400 line-through">
                    {product.old_price}
                  </span>
                  <span className="rounded-full bg-green-100 px-2.5 py-1 text-xs font-bold text-green-700">
                    Save{" "}
                    {formatMoney(
                      (product.old_price_cents! - product.price_cents) / 100,
                      product.price,
                    )}
                  </span>
                </>
              )}
            </div>

            <p
              className={`mt-3 text-sm font-semibold ${
                inStock ? "text-green-600" : "text-red-500"
              }`}
            >
              {inStock ? "● In stock" : "● Sold out"}
              {showSold && (
                <span className="ml-2 font-normal text-neutral-500">
                  · {product.sold_count} sold
                </span>
              )}
            </p>

            <div className="mt-6">
              <AddToCart
                productId={product.id}
                title={product.title}
                image={product.cutout}
                priceCents={product.price_cents}
                priceSample={product.price}
                sizes={sizes}
                colors={colors}
                variants={product.variants}
                inStock={inStock}
              />
            </div>

            {whatsappUrl && (
              <a
                href={whatsappUrl}
                target="_blank"
                rel="noreferrer"
                className="mt-4 block rounded-full bg-[#25d366] px-6 py-3.5 text-center font-semibold text-white transition hover:brightness-95"
              >
                Order on WhatsApp
              </a>
            )}

            {(product.delivery_time ||
              product.warranty ||
              product.return_policy) && (
              <div className="mt-7 rounded-2xl bg-neutral-50 px-4 py-1">
                {product.delivery_time && (
                  <MetaRow label="Delivery time" value={product.delivery_time} />
                )}
                {product.warranty && (
                  <MetaRow label="Warranty" value={product.warranty} />
                )}
                {product.return_policy && (
                  <MetaRow label="Return policy" value={product.return_policy} />
                )}
              </div>
            )}

            {product.details.length > 0 && (
              <div className="mt-4 rounded-2xl bg-neutral-50 px-4 py-1">
                {product.details.map((detail) => (
                  <MetaRow
                    key={detail.detail_type}
                    label={detail.detail_type}
                    value={detail.description}
                  />
                ))}
              </div>
            )}
          </section>
        </div>

        {product.description && (
          <section className="mt-8 rounded-3xl border border-neutral-200 bg-white p-6 sm:p-8">
            <h2 className="mb-3 text-xl font-black">Description</h2>
            <div
              className="leading-relaxed text-neutral-600 [&_p]:mb-3"
              dangerouslySetInnerHTML={{ __html: product.description }}
            />
          </section>
        )}
      </div>
    </main>
  );
}
