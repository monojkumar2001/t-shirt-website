import type { Metadata } from "next";
import { Inter, Archivo } from "next/font/google";
import "./globals.css";

const inter = Inter({
  subsets: ["latin"],
  variable: "--font-inter",
});

const archivo = Archivo({
  subsets: ["latin"],
  style: ["normal", "italic"],
  weight: ["800", "900"],
  variable: "--font-archivo",
});

export const metadata: Metadata = {
  title: "vibesveste | Virtual Store",
  description:
    "vibesveste — a walk-in 3D storefront. Browse clothing, caps, shoes and bags in a virtual room.",
};

export default function RootLayout({ children }: LayoutProps<"/">) {
  return (
    <html
      lang="en"
      className={`${inter.variable} ${archivo.variable} h-full`}
      suppressHydrationWarning
    >
      <body
        className="h-full overflow-hidden bg-[#e8e1d6] antialiased"
        suppressHydrationWarning
      >
        {children}
      </body>
    </html>
  );
}
