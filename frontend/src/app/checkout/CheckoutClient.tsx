"use client";

import Link from "next/link";
import { FormEvent, useEffect, useMemo, useState } from "react";
import {
  CartLine,
  clearCartLines,
  formatMoney,
  loadCartLines,
  saveCartLines,
} from "@/lib/cart-storage";

type CheckoutForm = {
  fullName: string;
  phone: string;
  email: string;
  address: string;
  city: string;
  postalCode: string;
  notes: string;
};

type PlacedOrder = {
  id: string;
  name: string;
  phone: string;
  itemCount: number;
  subtotal: number;
  deliveryCharge: number;
  total: number;
  priceSample: string;
  invoiceUrl: string;
  invoiceDownloadUrl: string;
};

type DeliveryDistrict = {
  id: number;
  name: string;
  state: string | null;
  charge: number | null;
};

type DeliverySettings = {
  mode: "regular" | "specific" | "free";
  insideCharge: number | null;
  outsideCharge: number | null;
  freeAbove: number | null;
  defaultCharge: number | null;
  note: string | null;
  districts: DeliveryDistrict[];
};

function toAmount(value: unknown): number | null {
  if (value === null || value === undefined || value === "") return null;
  const amount = Number(value);
  return Number.isFinite(amount) ? amount : null;
}

const apiBase =
  process.env.NEXT_PUBLIC_API_URL?.replace(/\/$/, "") ||
  "http://127.0.0.1:8000/api";

const initialForm: CheckoutForm = {
  fullName: "",
  phone: "",
  email: "",
  address: "",
  city: "",
  postalCode: "",
  notes: "",
};

function clampQuantity(line: CartLine, quantity: number) {
  const min = line.min || 1;
  const step = line.step || 1;
  let next = Math.max(min, Math.round(quantity));
  if (step > 1) next = Math.max(min, Math.round((next - min) / step) * step + min);
  if (line.max) next = Math.min(next, line.max);
  return next;
}

export default function CheckoutClient() {
  const [ready, setReady] = useState(false);
  const [lines, setLines] = useState<CartLine[]>([]);
  const [form, setForm] = useState<CheckoutForm>(initialForm);
  const [errors, setErrors] = useState<Partial<Record<keyof CheckoutForm, string>>>({});
  const [placedOrder, setPlacedOrder] = useState<PlacedOrder | null>(null);
  const [submitting, setSubmitting] = useState(false);
  const [submitError, setSubmitError] = useState("");
  const [delivery, setDelivery] = useState<DeliverySettings | null>(null);
  const [vatPercentage, setVatPercentage] = useState<number | null>(null);
  const [deliveryLoaded, setDeliveryLoaded] = useState(false);
  const [deliveryArea, setDeliveryArea] = useState<"inside" | "outside">("inside");
  const [districtId, setDistrictId] = useState("");
  const [deliveryFieldError, setDeliveryFieldError] = useState("");

  useEffect(() => {
    const frame = requestAnimationFrame(() => {
      setLines(loadCartLines());
      setReady(true);
    });
    return () => cancelAnimationFrame(frame);
  }, []);

  // Delivery charge admin settings theke ashe — frontend-e hardcode na.
  useEffect(() => {
    let cancelled = false;

    fetch(`${apiBase}/shop-setting`, { headers: { Accept: "application/json" } })
      .then((res) => (res.ok ? res.json() : null))
      .then((payload) => {
        if (cancelled) return;
        // VAT % o ekই settings theke ashe (Admin → Shop Setting).
        setVatPercentage(toAmount(payload?.data?.vat_percentage));
        const raw = payload?.data?.delivery as Record<string, unknown> | undefined;
        if (!raw) return;

        const mode =
          raw.mode === "specific" || raw.mode === "free" ? raw.mode : "regular";
        const districts: DeliveryDistrict[] = Array.isArray(raw.districts)
          ? raw.districts
              .filter(
                (district): district is Record<string, unknown> =>
                  !!district && typeof district === "object",
              )
              .map((district) => ({
                id: Number(district.id),
                name: String(district.name ?? ""),
                state:
                  typeof district.state === "string" ? district.state : null,
                charge: toAmount(district.charge),
              }))
              .filter((district) => district.id > 0 && district.name !== "")
          : [];

        setDelivery({
          mode,
          insideCharge: toAmount(raw.inside_charge),
          outsideCharge: toAmount(raw.outside_charge),
          freeAbove: toAmount(raw.free_above),
          defaultCharge: toAmount(raw.default_charge),
          note: typeof raw.note === "string" && raw.note.trim() ? raw.note : null,
          districts,
        });

        // Ekta-i district thakle seta age thekei select kore di.
        if (mode === "specific" && districts.length === 1) {
          setDistrictId(String(districts[0].id));
        }
      })
      .catch(() => {
        // Settings na eleo order place hobe — backend-i final charge hisab kore.
      })
      .finally(() => {
        if (!cancelled) setDeliveryLoaded(true);
      });

    return () => {
      cancelled = true;
    };
  }, []);

  const itemCount = useMemo(
    () => lines.reduce((sum, line) => sum + line.quantity, 0),
    [lines],
  );
  const subtotal = useMemo(
    () => lines.reduce((sum, line) => sum + line.unitPrice * line.quantity, 0),
    [lines],
  );
  const priceSample = lines[0]?.priceSample || "₹0.00";

  // Admin delivery settings onujayi charge — order place korar somoy
  // backend abar ek-i hisab kore, tai browser price pathaleo labh nai.
  const selectedDistrict =
    delivery?.districts.find((district) => String(district.id) === districtId) ||
    null;
  const qualifiesForFreeDelivery =
    !!delivery &&
    delivery.mode === "regular" &&
    delivery.freeAbove !== null &&
    delivery.freeAbove > 0 &&
    subtotal >= delivery.freeAbove;
  const deliveryCharge = !delivery
    ? 0
    : delivery.mode === "free"
      ? 0
      : delivery.mode === "regular"
        ? qualifiesForFreeDelivery
          ? 0
          : deliveryArea === "inside"
            ? (delivery.insideCharge ?? 0)
            : (delivery.outsideCharge ?? 0)
        : selectedDistrict
          ? (selectedDistrict.charge ?? delivery.defaultCharge ?? 0)
          : (delivery.defaultCharge ?? 0);
  // VAT admin setting theke; backend order place korar somoy ek-i hisab kore.
  const vatAmount = vatPercentage
    ? Math.round(subtotal * vatPercentage) / 100
    : 0;
  const total = subtotal + vatAmount + deliveryCharge;

  const updateLines = (nextLines: CartLine[]) => {
    setLines(nextLines);
    saveCartLines(nextLines);
  };

  const changeQuantity = (key: string, delta: number) => {
    updateLines(
      lines.map((line) =>
        line.key === key
          ? { ...line, quantity: clampQuantity(line, line.quantity + delta) }
          : line,
      ),
    );
  };

  const removeLine = (key: string) => {
    updateLines(lines.filter((line) => line.key !== key));
  };

  const setField = (field: keyof CheckoutForm, value: string) => {
    setForm((current) => ({ ...current, [field]: value }));
    setErrors((current) => ({ ...current, [field]: undefined }));
  };

  const placeOrder = async (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    const nextErrors: Partial<Record<keyof CheckoutForm, string>> = {};

    if (form.fullName.trim().length < 3) nextErrors.fullName = "Enter your full name.";
    if (form.phone.replace(/\D/g, "").length < 10)
      nextErrors.phone = "Enter a valid phone number.";
    if (form.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim()))
      nextErrors.email = "Enter a valid email address.";
    if (form.address.trim().length < 8) nextErrors.address = "Enter your full address.";
    if (form.city.trim().length < 2) nextErrors.city = "Enter your city.";
    if (form.postalCode.trim().length < 3)
      nextErrors.postalCode = "Enter your postal code.";

    const needsDistrict =
      delivery?.mode === "specific" && delivery.districts.length > 0 && !districtId;
    setDeliveryFieldError(needsDistrict ? "Select your district." : "");

    setErrors(nextErrors);
    if (
      Object.keys(nextErrors).length > 0 ||
      needsDistrict ||
      lines.length === 0 ||
      submitting
    )
      return;

    // Backend-e real order create kori — oi order number-er invoice-i
    // customer download korte parbe (age local-e fake number banto).
    setSubmitting(true);
    setSubmitError("");

    try {
      const res = await fetch(`${apiBase}/orders`, {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json" },
        body: JSON.stringify({
          customer_name: form.fullName.trim(),
          phone: form.phone.trim(),
          email: form.email.trim() || null,
          address: form.address.trim(),
          city: form.city.trim(),
          postal_code: form.postalCode.trim(),
          notes: form.notes.trim() || null,
          payment_method: "Cash on Delivery",
          ...(delivery?.mode === "regular"
            ? { delivery_area: deliveryArea }
            : {}),
          ...(delivery?.mode === "specific" && districtId
            ? { district_id: Number(districtId) }
            : {}),
          items: lines.map((line) => ({
            product_id: line.productId,
            quantity: line.quantity,
            variant:
              line.options.map((option) => `${option.name}: ${option.value}`).join(" · ") ||
              null,
          })),
        }),
      });

      const payload = (await res.json().catch(() => null)) as {
        data?: {
          order_number: string;
          item_count: number;
          subtotal: number;
          delivery_charge: number;
          total: number;
          invoice_url: string;
          invoice_download_url: string;
        };
        message?: string;
        errors?: Record<string, string[]>;
      } | null;

      if (!res.ok || !payload?.data) {
        const firstError = payload?.errors
          ? Object.values(payload.errors).flat()[0]
          : undefined;
        throw new Error(
          firstError || payload?.message || "We could not place your order. Please try again.",
        );
      }

      const order: PlacedOrder = {
        id: payload.data.order_number,
        name: form.fullName.trim(),
        phone: form.phone.trim(),
        itemCount: payload.data.item_count,
        subtotal: payload.data.subtotal ?? subtotal,
        deliveryCharge: payload.data.delivery_charge ?? deliveryCharge,
        total: payload.data.total,
        priceSample,
        invoiceUrl: payload.data.invoice_url,
        invoiceDownloadUrl: payload.data.invoice_download_url,
      };

      try {
        window.localStorage.setItem("vibesveste-last-order", JSON.stringify(order));
      } catch {
        // The confirmation still works if storage is unavailable.
      }

      clearCartLines();
      setLines([]);
      setPlacedOrder(order);
      window.scrollTo({ top: 0, behavior: "smooth" });
    } catch (error) {
      // Order hoy ni — cart rekhe dilam, customer abar try korte parbe.
      setSubmitError(
        error instanceof Error
          ? error.message
          : "We could not place your order. Please try again.",
      );
    } finally {
      setSubmitting(false);
    }
  };

  if (!ready) {
    return (
      <main className="h-svh overflow-y-auto bg-[#f4f1ec] px-4 py-10 text-[#171717]">
        <div className="mx-auto max-w-6xl">
          <p className="text-sm text-neutral-500">Loading checkout…</p>
        </div>
      </main>
    );
  }

  if (placedOrder) {
    return (
      <main className="h-svh overflow-y-auto bg-[#f4f1ec] px-4 py-10 text-[#171717] sm:px-6">
        <div className="mx-auto flex min-h-full max-w-2xl items-center justify-center">
          <section className="w-full rounded-[18px] sm:rounded-[28px] bg-white p-8 text-center shadow-[0_24px_70px_rgba(23,23,23,0.10)] sm:p-12">
            <div className="mx-auto grid h-16 w-16 place-items-center rounded-full bg-green-100 text-3xl text-green-700">
              ✓
            </div>
            <p className="mt-6 text-xs font-bold uppercase tracking-[0.18em] text-green-700">
              Order placed
            </p>
            <h1 className="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">
              {`Thank you, ${placedOrder.name.split(" ")[0]}!`}
            </h1>
            <p className="mx-auto mt-4 max-w-md leading-7 text-neutral-600">
              Your order <strong className="text-neutral-900">{placedOrder.id}</strong> has
              been received. We will contact you at {placedOrder.phone} to confirm
              delivery.
            </p>
            <div className="mx-auto mt-8 grid max-w-lg grid-cols-3 gap-3 text-left">
              <div className="rounded-[14px] sm:rounded-2xl bg-neutral-50 p-4">
                <p className="text-xs text-neutral-500">Items</p>
                <p className="mt-1 font-bold">{placedOrder.itemCount}</p>
              </div>
              <div className="rounded-[14px] sm:rounded-2xl bg-neutral-50 p-4">
                <p className="text-xs text-neutral-500">Delivery</p>
                <p className="mt-1 font-bold">
                  {placedOrder.deliveryCharge === 0
                    ? "Free"
                    : formatMoney(placedOrder.deliveryCharge, placedOrder.priceSample)}
                </p>
              </div>
              <div className="rounded-[14px] sm:rounded-2xl bg-neutral-50 p-4">
                <p className="text-xs text-neutral-500">Total</p>
                <p className="mt-1 font-bold">
                  {formatMoney(placedOrder.total, placedOrder.priceSample)}
                </p>
              </div>
            </div>
            <div className="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
              <a
                href={placedOrder.invoiceDownloadUrl}
                download
                className="inline-flex h-12 w-full items-center justify-center gap-2 rounded-full bg-neutral-900 px-8 text-sm font-semibold text-white transition hover:bg-neutral-700 sm:w-auto"
              >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true"><path d="M12 3v12m0 0 4.5-4.5M12 15 7.5 10.5M4 19h16" strokeLinecap="round" strokeLinejoin="round" /></svg>
                Download Invoice
              </a>
              <Link
                href="/"
                className="inline-flex h-12 w-full items-center justify-center rounded-full border border-neutral-300 bg-white px-8 text-sm font-semibold text-neutral-900 transition hover:bg-neutral-50 sm:w-auto"
              >
                Return to store
              </Link>
            </div>
            <p className="mt-4 text-xs text-neutral-400">
              Your invoice PDF will download directly.
            </p>
          </section>
        </div>
      </main>
    );
  }

  return (
    <main className="h-svh overflow-y-auto bg-[#f4f1ec] text-[#171717]">
      <header className="sticky top-0 z-10 border-b border-black/5 bg-[#f4f1ec]/90 backdrop-blur">
        <div className="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
          <Link href="/" className="text-lg font-black tracking-[0.18em]">
            VIBESVESTE
          </Link>
          <Link href="/" className="text-sm font-medium text-neutral-600 hover:text-black">
            ← Back to store
          </Link>
        </div>
      </header>

      <div className="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:py-12">
        <div className="max-w-2xl">
          <p className="text-xs font-bold uppercase tracking-[0.18em] text-neutral-500">
            Secure checkout
          </p>
          <h1 className="mt-2 text-4xl font-bold tracking-tight">Checkout</h1>
          <p className="mt-3 leading-7 text-neutral-600">
            Review your items, add your delivery details, and place your order.
          </p>
        </div>

        {lines.length === 0 ? (
          <section className="mt-10 rounded-[18px] sm:rounded-[28px] bg-white p-8 text-center shadow-[0_24px_70px_rgba(23,23,23,0.08)] sm:p-12">
            <div className="mx-auto grid h-16 w-16 place-items-center rounded-full bg-neutral-100 text-neutral-700">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M5.5 8h13l-1.1 12.1a1.6 1.6 0 0 1-1.6 1.4H8.2a1.6 1.6 0 0 1-1.6-1.4L5.5 8Z" />
                <path d="M8.5 10.5V6.8a3.5 3.5 0 0 1 7 0v3.7" />
              </svg>
            </div>
            <h2 className="mt-5 text-2xl font-bold">Your cart is empty</h2>
            <p className="mx-auto mt-3 max-w-md leading-7 text-neutral-600">
              Add a product from the virtual store first, then come back to checkout.
            </p>
            <Link
              href="/"
              className="mt-7 inline-flex h-12 items-center justify-center rounded-full bg-neutral-900 px-8 text-sm font-semibold text-white transition hover:bg-neutral-700"
            >
              Return to store
            </Link>
          </section>
        ) : (
          <form
            onSubmit={placeOrder}
            className="mt-10 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_390px]"
            noValidate
          >
            <section className="rounded-[18px] sm:rounded-[28px] bg-white p-6 shadow-[0_24px_70px_rgba(23,23,23,0.08)] sm:p-8">
              <h2 className="text-xl font-bold">Delivery details</h2>

              <div className="mt-6 grid gap-5 sm:grid-cols-2">
                <label className="grid gap-2 text-sm font-medium">
                  Full name *
                  <input
                    value={form.fullName}
                    onChange={(event) => setField("fullName", event.target.value)}
                    className="h-12 rounded-[10px] sm:rounded-xl border border-neutral-200 bg-white px-4 font-normal outline-none transition focus:border-neutral-900 focus:ring-4 focus:ring-black/5"
                    placeholder="Your full name"
                    autoComplete="name"
                  />
                  {errors.fullName && <span className="text-xs text-red-600">{errors.fullName}</span>}
                </label>

                <label className="grid gap-2 text-sm font-medium">
                  Phone *
                  <input
                    value={form.phone}
                    onChange={(event) => setField("phone", event.target.value)}
                    className="h-12 rounded-[10px] sm:rounded-xl border border-neutral-200 bg-white px-4 font-normal outline-none transition focus:border-neutral-900 focus:ring-4 focus:ring-black/5"
                    placeholder="01XXXXXXXXX"
                    autoComplete="tel"
                    inputMode="tel"
                  />
                  {errors.phone && <span className="text-xs text-red-600">{errors.phone}</span>}
                </label>

                <label className="grid gap-2 text-sm font-medium sm:col-span-2">
                  Email <span className="font-normal text-neutral-400">(optional)</span>
                  <input
                    value={form.email}
                    onChange={(event) => setField("email", event.target.value)}
                    className="h-12 rounded-[10px] sm:rounded-xl border border-neutral-200 bg-white px-4 font-normal outline-none transition focus:border-neutral-900 focus:ring-4 focus:ring-black/5"
                    placeholder="you@example.com"
                    autoComplete="email"
                    inputMode="email"
                  />
                  {errors.email && <span className="text-xs text-red-600">{errors.email}</span>}
                </label>

                <label className="grid gap-2 text-sm font-medium sm:col-span-2">
                  Full address *
                  <textarea
                    value={form.address}
                    onChange={(event) => setField("address", event.target.value)}
                    className="min-h-24 rounded-[10px] sm:rounded-xl border border-neutral-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-neutral-900 focus:ring-4 focus:ring-black/5"
                    placeholder="House, road, area"
                    autoComplete="street-address"
                  />
                  {errors.address && <span className="text-xs text-red-600">{errors.address}</span>}
                </label>

                <label className="grid gap-2 text-sm font-medium">
                  City *
                  <input
                    value={form.city}
                    onChange={(event) => setField("city", event.target.value)}
                    className="h-12 rounded-[10px] sm:rounded-xl border border-neutral-200 bg-white px-4 font-normal outline-none transition focus:border-neutral-900 focus:ring-4 focus:ring-black/5"
                    placeholder="City"
                    autoComplete="address-level2"
                  />
                  {errors.city && <span className="text-xs text-red-600">{errors.city}</span>}
                </label>

                <label className="grid gap-2 text-sm font-medium">
                  Postal code *
                  <input
                    value={form.postalCode}
                    onChange={(event) => setField("postalCode", event.target.value)}
                    className="h-12 rounded-[10px] sm:rounded-xl border border-neutral-200 bg-white px-4 font-normal outline-none transition focus:border-neutral-900 focus:ring-4 focus:ring-black/5"
                    placeholder="Postal code"
                    autoComplete="postal-code"
                  />
                  {errors.postalCode && (
                    <span className="text-xs text-red-600">{errors.postalCode}</span>
                  )}
                </label>

                <label className="grid gap-2 text-sm font-medium sm:col-span-2">
                  Order notes <span className="font-normal text-neutral-400">(optional)</span>
                  <textarea
                    value={form.notes}
                    onChange={(event) => setField("notes", event.target.value)}
                    className="min-h-20 rounded-[10px] sm:rounded-xl border border-neutral-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-neutral-900 focus:ring-4 focus:ring-black/5"
                    placeholder="Any delivery instruction"
                  />
                </label>
              </div>

              <h2 className="mt-10 text-xl font-bold">Delivery</h2>

              {!deliveryLoaded ? (
                <p className="mt-5 text-sm text-neutral-500">
                  Loading delivery options…
                </p>
              ) : !delivery ? (
                <p className="mt-5 text-sm text-neutral-500">
                  Delivery charge will be calculated when your order is placed.
                </p>
              ) : delivery.mode === "free" ? (
                <div className="mt-5 rounded-[14px] sm:rounded-2xl border border-green-200 bg-green-50 p-5">
                  <p className="font-semibold text-green-800">Free delivery</p>
                  <p className="mt-1 text-sm leading-6 text-green-700">
                    No delivery charge on any order.
                  </p>
                </div>
              ) : delivery.mode === "regular" ? (
                <div className="mt-5">
                  <div className="grid gap-3 sm:grid-cols-2">
                    {(
                      [
                        {
                          value: "inside" as const,
                          label: "Inside Kolkata",
                          charge: delivery.insideCharge ?? 0,
                        },
                        {
                          value: "outside" as const,
                          label: "Outside Kolkata",
                          charge: delivery.outsideCharge ?? 0,
                        },
                      ]
                    ).map((option) => (
                      <label
                        key={option.value}
                        className={`flex cursor-pointer items-start gap-3 rounded-[14px] sm:rounded-2xl border p-4 transition ${
                          deliveryArea === option.value
                            ? "border-neutral-900 bg-neutral-50"
                            : "border-neutral-200 hover:border-neutral-300"
                        }`}
                      >
                        <input
                          type="radio"
                          name="delivery-area"
                          checked={deliveryArea === option.value}
                          onChange={() => setDeliveryArea(option.value)}
                          className="mt-1 h-4 w-4 accent-black"
                        />
                        <span>
                          <span className="block font-semibold">{option.label}</span>
                          <span className="mt-1 block text-sm text-neutral-500">
                            {qualifiesForFreeDelivery
                              ? "Free"
                              : option.charge === 0
                                ? "Free"
                                : formatMoney(option.charge, priceSample)}
                          </span>
                        </span>
                      </label>
                    ))}
                  </div>
                  {delivery.freeAbove !== null && delivery.freeAbove > 0 && (
                    <p
                      className={`mt-3 text-sm ${
                        qualifiesForFreeDelivery
                          ? "font-medium text-green-700"
                          : "text-neutral-500"
                      }`}
                    >
                      {qualifiesForFreeDelivery
                        ? `Your order qualifies for free delivery (above ${formatMoney(delivery.freeAbove, priceSample)}).`
                        : `Free delivery on orders above ${formatMoney(delivery.freeAbove, priceSample)}.`}
                    </p>
                  )}
                </div>
              ) : (
                <div className="mt-5">
                  <label className="grid gap-2 text-sm font-medium">
                    District *
                    <select
                      value={districtId}
                      onChange={(event) => {
                        setDistrictId(event.target.value);
                        setDeliveryFieldError("");
                      }}
                      className="h-12 rounded-[10px] sm:rounded-xl border border-neutral-200 bg-white px-4 font-normal outline-none transition focus:border-neutral-900 focus:ring-4 focus:ring-black/5"
                    >
                      <option value="">Select district</option>
                      {delivery.districts.map((district) => (
                        <option key={district.id} value={district.id}>
                          {district.name}
                          {district.state ? ` (${district.state})` : ""} —{" "}
                          {formatMoney(
                            district.charge ?? delivery.defaultCharge ?? 0,
                            priceSample,
                          )}
                        </option>
                      ))}
                    </select>
                    {deliveryFieldError && (
                      <span className="text-xs text-red-600">
                        {deliveryFieldError}
                      </span>
                    )}
                  </label>
                  {delivery.districts.length === 0 && (
                    <p className="mt-3 text-sm text-neutral-500">
                      Delivery charge{" "}
                      {formatMoney(delivery.defaultCharge ?? 0, priceSample)}{" "}
                      applies to all areas.
                    </p>
                  )}
                </div>
              )}

              {delivery?.note && (
                <p className="mt-4 text-sm leading-6 text-neutral-500">
                  {delivery.note}
                </p>
              )}

              <h2 className="mt-10 text-xl font-bold">Payment method</h2>
              <label className="mt-5 flex cursor-pointer items-start gap-4 rounded-[14px] sm:rounded-2xl border border-neutral-900 bg-neutral-50 p-5">
                <input type="radio" name="payment" checked readOnly className="mt-1 h-4 w-4 accent-black" />
                <span>
                  <span className="block font-semibold">Cash on Delivery</span>
                  <span className="mt-1 block text-sm leading-6 text-neutral-500">
                    Pay when your order arrives at your address.
                  </span>
                </span>
              </label>
              <div className="mt-3 flex items-start gap-4 rounded-[14px] sm:rounded-2xl border border-neutral-200 p-5 opacity-55">
                <input type="radio" name="payment" disabled className="mt-1 h-4 w-4" />
                <span>
                  <span className="block font-semibold">Card / UPI</span>
                  <span className="mt-1 block text-sm text-neutral-500">Coming soon</span>
                </span>
              </div>
            </section>

            <aside className="rounded-[18px] sm:rounded-[28px] bg-white p-6 shadow-[0_24px_70px_rgba(23,23,23,0.08)] sm:p-7 lg:sticky lg:top-24">
              <div className="flex items-center justify-between gap-4">
                <h2 className="text-xl font-bold">Order summary</h2>
                <span className="rounded-full bg-neutral-100 px-3 py-1 text-xs font-semibold">
                  {itemCount} item{itemCount === 1 ? "" : "s"}
                </span>
              </div>

              <div className="mt-6 grid gap-5">
                {lines.map((line) => (
                  <article key={line.key} className="grid grid-cols-[64px_minmax(0,1fr)_auto] gap-3">
                    {line.image ? (
                      // eslint-disable-next-line @next/next/no-img-element
                      <img
                        src={line.image}
                        alt={line.title}
                        className="h-[76px] w-16 rounded-[10px] sm:rounded-xl bg-neutral-100 object-cover"
                      />
                    ) : (
                      <div className="h-[76px] w-16 rounded-[10px] sm:rounded-xl bg-neutral-100" />
                    )}
                    <div className="min-w-0">
                      <h3 className="truncate text-sm font-bold">{line.title}</h3>
                      {line.options.length > 0 && (
                        <p className="mt-1 text-xs leading-5 text-neutral-500">
                          {line.options.map((option) => `${option.name}: ${option.value}`).join(" · ")}
                        </p>
                      )}
                      <div className="mt-3 flex flex-wrap items-center gap-3">
                        <div className="flex items-center rounded-full border border-neutral-200">
                          <button
                            type="button"
                            onClick={() => changeQuantity(line.key, -(line.step || 1))}
                            className="grid h-8 w-8 place-items-center rounded-full hover:bg-neutral-100"
                            aria-label={`One less ${line.title}`}
                          >
                            −
                          </button>
                          <span className="w-7 text-center text-sm font-bold">{line.quantity}</span>
                          <button
                            type="button"
                            onClick={() => changeQuantity(line.key, line.step || 1)}
                            className="grid h-8 w-8 place-items-center rounded-full hover:bg-neutral-100"
                            aria-label={`One more ${line.title}`}
                          >
                            +
                          </button>
                        </div>
                        <button
                          type="button"
                          onClick={() => removeLine(line.key)}
                          className="text-xs text-neutral-500 underline underline-offset-4 hover:text-black"
                        >
                          Remove
                        </button>
                      </div>
                    </div>
                    <strong className="text-sm">
                      {formatMoney(line.unitPrice * line.quantity, line.priceSample)}
                    </strong>
                  </article>
                ))}
              </div>

              <div className="mt-7 grid gap-3 border-t border-neutral-100 pt-5 text-sm">
                <div className="flex justify-between text-neutral-600">
                  <span>Subtotal</span>
                  <span>{formatMoney(subtotal, priceSample)}</span>
                </div>
                <div className="flex justify-between text-neutral-600">
                  <span>
                    Delivery
                    {delivery?.mode === "regular"
                      ? deliveryArea === "inside"
                        ? " (Inside Kolkata)"
                        : " (Outside Kolkata)"
                      : delivery?.mode === "specific" && selectedDistrict
                        ? ` (${selectedDistrict.name})`
                        : ""}
                  </span>
                  {!deliveryLoaded ? (
                    <span className="text-neutral-400">Loading…</span>
                  ) : deliveryCharge === 0 ? (
                    <span className="font-semibold text-green-700">Free</span>
                  ) : (
                    <span>{formatMoney(deliveryCharge, priceSample)}</span>
                  )}
                </div>
                {qualifiesForFreeDelivery && (
                  <p className="text-xs text-green-700">
                    Free delivery applied — your order is above{" "}
                    {formatMoney(delivery?.freeAbove ?? 0, priceSample)}.
                  </p>
                )}
                {vatAmount > 0 && (
                  <div className="flex justify-between text-neutral-600">
                    <span>VAT ({vatPercentage}%)</span>
                    <span>{formatMoney(vatAmount, priceSample)}</span>
                  </div>
                )}
                <div className="flex justify-between border-t border-neutral-100 pt-4 text-base font-bold">
                  <span>Total</span>
                  <span>{formatMoney(total, priceSample)}</span>
                </div>
              </div>

              {submitError && (
                <p className="mt-6 rounded-[10px] sm:rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                  {submitError}
                </p>
              )}
              <button
                type="submit"
                disabled={submitting}
                className="mt-6 h-[52px] w-full rounded-full bg-neutral-900 text-sm font-bold text-white transition hover:bg-neutral-700 disabled:cursor-not-allowed disabled:opacity-60"
              >
                {submitting
                  ? "Placing your order…"
                  : `Place order · ${formatMoney(total, priceSample)}`}
              </button>
              <p className="mt-3 text-center text-xs leading-5 text-neutral-400">
                By placing this order, you confirm your delivery details are correct.
              </p>
            </aside>
          </form>
        )}
      </div>
    </main>
  );
}
