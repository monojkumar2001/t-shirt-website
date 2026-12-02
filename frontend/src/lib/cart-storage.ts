export type CartLineOption = {
  name: string;
  value: string;
};

export type CartLine = {
  key: string;
  productId: number;
  title: string;
  image: string;
  options: CartLineOption[];
  unitPrice: number;
  priceSample: string;
  quantity: number;
  min: number;
  step: number;
  max: number;
};

export const CART_STORAGE_KEY = "vibesveste-cart-v1";

function isCartLine(value: unknown): value is CartLine {
  if (!value || typeof value !== "object") return false;
  const line = value as Partial<CartLine>;
  return (
    typeof line.key === "string" &&
    typeof line.title === "string" &&
    typeof line.unitPrice === "number" &&
    Number.isFinite(line.unitPrice) &&
    typeof line.quantity === "number" &&
    Number.isFinite(line.quantity)
  );
}

function normalizeCartLine(line: CartLine): CartLine {
  // Purono cart-e productId nai — tokhon key ("{productId}:{variantId}:...")
  // theke ber kori, jate age save kora cart diyeo order kora jay.
  const keyProductId = Number.parseInt(String(line.key).split(":")[0], 10);
  return {
    key: line.key,
    productId:
      typeof line.productId === "number" && line.productId > 0
        ? line.productId
        : Number.isFinite(keyProductId) && keyProductId > 0
          ? keyProductId
          : 0,
    title: line.title,
    image: typeof line.image === "string" ? line.image : "",
    options: Array.isArray(line.options)
      ? line.options.filter(
          (option): option is CartLineOption =>
            !!option &&
            typeof option.name === "string" &&
            typeof option.value === "string",
        )
      : [],
    unitPrice: Math.max(0, line.unitPrice),
    priceSample:
      typeof line.priceSample === "string" ? line.priceSample : "₹0.00",
    quantity: Math.max(1, Math.round(line.quantity)),
    min: typeof line.min === "number" && line.min > 0 ? line.min : 1,
    step: typeof line.step === "number" && line.step > 0 ? line.step : 1,
    max: typeof line.max === "number" && line.max > 0 ? line.max : 0,
  };
}

export function loadCartLines(): CartLine[] {
  if (typeof window === "undefined") return [];
  try {
    const raw = window.localStorage.getItem(CART_STORAGE_KEY);
    if (!raw) return [];
    const parsed: unknown = JSON.parse(raw);
    if (!Array.isArray(parsed)) return [];
    return parsed.filter(isCartLine).map(normalizeCartLine);
  } catch {
    return [];
  }
}

export function saveCartLines(lines: CartLine[]) {
  if (typeof window === "undefined") return;
  try {
    window.localStorage.setItem(
      CART_STORAGE_KEY,
      JSON.stringify(lines.map(normalizeCartLine)),
    );
  } catch {
    // Cart still works in memory if storage is unavailable.
  }
}

export function clearCartLines() {
  saveCartLines([]);
}

export function formatMoney(amount: number, sample = "₹0.00") {
  const symbol = (String(sample).match(/^[^\d\s]+/) || ["₹"])[0];
  return (
    symbol +
    amount.toLocaleString("en-IN", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    })
  );
}
