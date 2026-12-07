"use client";

import dynamic from "next/dynamic";
import "./virtual-store.css";

/** Chunk load + 3D boot — same text+dots until the room is ready. */
function OpeningStoreFallback() {
  return (
    <div className="grid min-h-svh w-full place-items-center bg-[var(--vs-wall,#e8e1d6)]">
      <div className="vs-loading" style={{ position: "relative", inset: "auto" }}>
        <span>Opening the store</span>
        <div className="vs-bounce-loader" aria-hidden="true">
          <span />
          <span />
          <span />
          <span />
        </div>
      </div>
    </div>
  );
}

const VirtualStore = dynamic(() => import("./VirtualStore"), {
  ssr: false,
  loading: () => <OpeningStoreFallback />,
});

export default function VirtualStoreLoader({ apiBase }: { apiBase: string }) {
  return <VirtualStore apiBase={apiBase} />;
}
