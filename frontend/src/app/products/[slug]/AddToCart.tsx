"use client";

import { useMemo, useState } from "react";
import Link from "next/link";
import {
  loadCartLines,
  saveCartLines,
  type CartLine,
} from "@/lib/cart-storage";
import type { ProductVariant } from "@/lib/product";

type Props = {
  productId: number;
  title: string;
  image: string;
  priceCents: number;
  priceSample: string;
  sizes: string[];
  colors: string[];
  variants: ProductVariant[];
  inStock: boolean;
};

/**
 * Size/color beche cart-e add kore — storefront room-er sathe ekই
 * localStorage cart (vibesveste-cart-v1) share kore, tai ekhane add
 * korle checkout-eo dekha jay.
 */
export default function AddToCart({
  productId,
  title,
  image,
  priceCents,
  priceSample,
  sizes,
  colors,
  variants,
  inStock,
}: Props) {
  const firstAvailableSize = useMemo(() => {
    if (sizes.length === 0) return "";
    const available = sizes.find((size) =>
      variants.some((v) => v.available && (v.options ?? []).includes(size)),
    );
    return available ?? sizes[0];
  }, [sizes, variants]);

  const [size, setSize] = useState(firstAvailableSize);
  const [color, setColor] = useState(colors[0] ?? "");
  const [quantity, setQuantity] = useState(1);
  const [added, setAdded] = useState(false);

  const sizeUnavailable = (candidate: string) =>
    variants.length > 0 &&
    !variants.some((v) => v.available && (v.options ?? []).includes(candidate));

  const addToCart = () => {
    const variant = variants.find(
      (v) => !size || (v.options ?? []).includes(size),
    );
    const chosen = [size, color].filter(Boolean);
    const key = [productId, variant?.id ?? 0, chosen.join("|")].join(":");

    const options: CartLine["options"] = [];
    if (size) options.push({ name: "Size", value: size });
    if (color) options.push({ name: "Color", value: color });

    const lines = loadCartLines();
    const existing = lines.find((line) => line.key === key);
    if (existing) {
      existing.quantity += quantity;
    } else {
      lines.push({
        key,
        productId,
        title,
        image,
        options,
        unitPrice: Math.max(0, priceCents / 100),
        priceSample,
        quantity,
        min: 1,
        step: 1,
        max: 0,
      });
    }

    saveCartLines(lines);
    setAdded(true);
  };

  if (!inStock) {
    return (
      <button
        type="button"
        disabled
        className="w-full cursor-not-allowed rounded-full bg-neutral-300 px-6 py-3.5 font-semibold text-neutral-500"
      >
        Sold out
      </button>
    );
  }

  return (
    <div className="grid gap-4">
      {sizes.length > 0 && (
        <div>
          <p className="mb-2 text-sm font-semibold">
            Size{size ? <span className="font-normal text-neutral-500"> — {size}</span> : null}
          </p>
          <div className="flex flex-wrap gap-2">
            {sizes.map((candidate) => {
              const unavailable = sizeUnavailable(candidate);
              return (
                <button
                  key={candidate}
                  type="button"
                  disabled={unavailable}
                  onClick={() => setSize(candidate)}
                  className={
                    candidate === size
                      ? "min-w-12 rounded-[10px] bg-neutral-900 px-3 py-2.5 font-semibold text-white"
                      : "min-w-12 rounded-[10px] border border-neutral-300 bg-white px-3 py-2.5 font-semibold transition hover:border-neutral-900 disabled:cursor-not-allowed disabled:opacity-35"
                  }
                >
                  {candidate}
                </button>
              );
            })}
          </div>
        </div>
      )}

      {colors.length > 0 && (
        <div>
          <p className="mb-2 text-sm font-semibold">
            Color{color ? <span className="font-normal text-neutral-500"> — {color}</span> : null}
          </p>
          <div className="flex flex-wrap gap-2">
            {colors.map((candidate) => (
              <button
                key={candidate}
                type="button"
                onClick={() => setColor(candidate)}
                className={
                  candidate === color
                    ? "rounded-full bg-neutral-900 px-4 py-2 text-sm font-semibold text-white"
                    : "rounded-full border border-neutral-300 bg-white px-4 py-2 text-sm font-semibold transition hover:border-neutral-900"
                }
              >
                {candidate}
              </button>
            ))}
          </div>
        </div>
      )}

      <div className="flex items-center gap-3">
        <div className="flex items-center rounded-full border border-neutral-300 bg-white">
          <button
            type="button"
            aria-label="One less"
            onClick={() => setQuantity((q) => Math.max(1, q - 1))}
            className="px-4 py-3 font-bold"
          >
            −
          </button>
          <span className="min-w-8 text-center font-semibold">{quantity}</span>
          <button
            type="button"
            aria-label="One more"
            onClick={() => setQuantity((q) => q + 1)}
            className="px-4 py-3 font-bold"
          >
            +
          </button>
        </div>

        <button
          type="button"
          onClick={addToCart}
          className="flex-1 rounded-full bg-neutral-900 px-6 py-3.5 font-semibold text-white transition hover:bg-neutral-700"
        >
          {added ? "Added ✓ — add more?" : "Add to Cart"}
        </button>
      </div>

      {added && (
        <Link
          href="/checkout"
          className="rounded-full border border-neutral-900 px-6 py-3 text-center font-semibold transition hover:bg-neutral-900 hover:text-white"
        >
          Go to checkout →
        </Link>
      )}
    </div>
  );
}
