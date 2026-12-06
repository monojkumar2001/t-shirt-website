"use client";

import dynamic from "next/dynamic";

const VirtualStore = dynamic(() => import("./VirtualStore"), {
  ssr: false,
  loading: () => (
    <div className="grid min-h-svh w-full place-items-center bg-[#e8e1d6] text-xs uppercase tracking-[0.14em] text-black/50">
      Opening the store
    </div>
  ),
});

export default function VirtualStoreLoader({ apiBase }: { apiBase: string }) {
  return <VirtualStore apiBase={apiBase} />;
}
