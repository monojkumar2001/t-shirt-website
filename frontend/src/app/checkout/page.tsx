import type { Metadata } from "next";
import CheckoutClient from "./CheckoutClient";

export const metadata: Metadata = {
  title: "Checkout | vibesveste",
  description: "Review your cart and place your vibesveste order.",
};

export default function CheckoutPage() {
  return <CheckoutClient />;
}
