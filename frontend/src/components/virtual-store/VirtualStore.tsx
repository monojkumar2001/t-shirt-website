"use client";

import { useCallback, useEffect, useRef, useState } from "react";
import type * as React from "react";
import "./virtual-store.css";
import demoItems from "./demo-items.json";
import { storeConfig } from "@/lib/store-config";

/** Same heuristics as engine build() — phones / low RAM skip auto WebGL. */
function isLightDevice(): boolean {
  if (typeof window === "undefined") return false;
  try {
    const narrow = window.matchMedia("(max-width: 760px)").matches;
    const cores = navigator.hardwareConcurrency || 8;
    const memory = (navigator as Navigator & { deviceMemory?: number }).deviceMemory || 8;
    return narrow || cores <= 4 || memory <= 4;
  } catch {
    return false;
  }
}

/* React/TS-ke <virtual-store> custom element chinano */
declare module "react" {
  namespace JSX {
    interface IntrinsicElements {
      "virtual-store": React.HTMLAttributes<HTMLElement> & {
        ref?: React.Ref<HTMLElement>;
        "data-brand"?: string;
        "data-slogan"?: string;
        "data-mannequin"?: string;
        "data-posters"?: string;
        "data-cart-url"?: string;
        "data-after-add"?: string;
        "data-fly"?: string;
        "data-add"?: string;
        "data-added"?: string;
        "data-sold-out"?: string;
        "data-unavailable"?: string;
        "data-one-time"?: string;
        "data-cart-icon"?: string;
        "data-count-at"?: string;
        children?: React.ReactNode;
      };
    }
  }
}

/** Site LAN IP / phone diye khulle .env-er localhost oi device-ke bojhay —
 *  tokhon API-r host current page-er host diye bodle nao, noile data asbe na. */
function resolveApiBase(base: string): string {
  try {
    const u = new URL(base);
    const host = window.location.hostname;
    if (
      (u.hostname === "localhost" || u.hostname === "127.0.0.1") &&
      host &&
      host !== "localhost" &&
      host !== "127.0.0.1"
    ) {
      u.hostname = host;
      return u.toString().replace(/\/$/, "");
    }
  } catch {
    /* ager base-i thak */
  }
  return base;
}

type StoreElement = HTMLElement & {
  _initialItems?: unknown;
  _initialWords?: string;
  built?: boolean;
};

type DemoItem = (typeof demoItems)[number];

/** WebGL na thakle / engine load hote deri hole: simple grid + list banao.
 *  Original static file-er 5333-5351 line-er fallback script-er React version. */
function setupFallback(el: HTMLElement, opts?: { forceFlat?: boolean; skipTimeout?: boolean }) {
  const list = el.querySelector<HTMLElement>("[data-list]");
  const grid = el.querySelector<HTMLElement>("[data-flat]");
  if (list) list.innerHTML = "";
  if (grid) grid.innerHTML = "";

  (demoItems as DemoItem[]).forEach((it, k) => {
    if (list) {
      const li = document.createElement("li");
      const b = document.createElement("button");
      b.type = "button";
      b.dataset.pick = String(k);
      b.textContent = it.title;
      li.appendChild(b);
      list.appendChild(li);
    }
    if (grid) {
      const a = document.createElement("a");
      a.className = "vs-card";
      a.href = it.product ? it.product.url : "#";
      const pic = document.createElement("span");
      pic.className = "vs-card-pic";
      const im = document.createElement("img");
      // Grid sudhu fallback (is-flat) holei lage — 3D room cholle ei chobi
      // load kore labh nei, room eki chobi texture hishebe abar anbe.
      if (el.classList.contains("is-flat") || opts?.forceFlat) im.src = it.thumb || it.image;
      else im.dataset.src = it.thumb || it.image;
      im.onerror = () => {
        im.style.display = "none";
      };
      im.alt = it.title;
      im.loading = "lazy";
      im.width = 480;
      im.height = 600;
      pic.appendChild(im);
      const n = document.createElement("span");
      n.className = "vs-card-name";
      n.textContent = it.title;
      a.append(pic, n);
      if (it.product) {
        const pr = document.createElement("span");
        pr.className = "vs-card-price";
        pr.textContent = it.product.price;
        a.appendChild(pr);
      }
      grid.appendChild(a);
    }
  });

  // Fallback grid active holei kebol tar chobi load koro
  if (grid && !el.classList.contains("is-flat") && !opts?.forceFlat) {
    const mo = new MutationObserver(() => {
      if (!el.classList.contains("is-flat")) return;
      mo.disconnect();
      grid.querySelectorAll<HTMLImageElement>("img[data-src]").forEach((im) => {
        im.src = im.dataset.src || "";
      });
    });
    mo.observe(el, { attributes: true, attributeFilter: ["class"] });
  }

  let gl: RenderingContext | null = null;
  try {
    const c = document.createElement("canvas");
    gl = window.WebGL2RenderingContext ? c.getContext("webgl2") : null;
  } catch {
    gl = null;
  }
  if (!gl || opts?.forceFlat) {
    el.classList.add("is-flat");
    return () => {};
  }
  if (opts?.skipTimeout) return () => {};
  const tid = window.setTimeout(() => {
    if (!(el as StoreElement).built) el.classList.add("is-flat");
  }, 25000);
  return () => window.clearTimeout(tid);
}

/** Local cart stub — Add to Cart jeno hard-fail na kore (original 6278-6292). */
function installCartStub() {
  const w = window as typeof window & { __vsCartStub?: boolean };
  if (w.__vsCartStub) return;
  w.__vsCartStub = true;
  const origFetch = window.fetch.bind(window);
  window.fetch = async (input, init) => {
    const url = String(input);
    if (url.includes("cart/add.js") || url.endsWith("cart.js") || url.includes("/cart.js")) {
      const body = { item_count: 1, items: [], currency: "INR", total_price: 4800, sections: {} };
      if (url.includes("cart/add.js")) {
        return new Response(JSON.stringify({ items: [{ id: 1 }], sections: {} }), {
          status: 200,
          headers: { "Content-Type": "application/json" },
        });
      }
      return new Response(JSON.stringify(body), {
        status: 200,
        headers: { "Content-Type": "application/json" },
      });
    }
    return origFetch(input, init);
  };
}

export default function VirtualStore({ apiBase }: { apiBase: string }) {
  const ref = useRef<HTMLElement | null>(null);
  const cfg = storeConfig;
  const [gated, setGated] = useState(false);
  const [entering, setEntering] = useState(false);
  const clearFlatTimeout = useRef<(() => void) | null>(null);

  const bootEngine = useCallback(
    (cancelled: () => boolean) => {
      return import("./engine")
        .then((m) => {
          if (!cancelled()) m.registerVirtualStore(resolveApiBase(apiBase));
        })
        .catch((e) => console.warn("virtual-store: engine load failed", e));
    },
    [apiBase],
  );

  useEffect(() => {
    const el = ref.current as StoreElement | null;
    if (!el) return;

    // Engine embedded <script> JSON na pore element property theke nebe
    el._initialItems = demoItems;
    el._initialWords = cfg.words;

    installCartStub();

    const light = isLightDevice();
    setGated(light);

    if (light) {
      el.classList.add("is-flat");
      clearFlatTimeout.current = setupFallback(el, { forceFlat: true, skipTimeout: true }) || null;
      return () => {
        clearFlatTimeout.current?.();
      };
    }

    clearFlatTimeout.current = setupFallback(el) || null;
    let cancelled = false;
    void bootEngine(() => cancelled);
    return () => {
      cancelled = true;
      clearFlatTimeout.current?.();
    };
  }, [apiBase, cfg.words, bootEngine]);

  const enterStore = useCallback(() => {
    const el = ref.current as StoreElement | null;
    if (!el || entering) return;
    setEntering(true);
    clearFlatTimeout.current?.();
    clearFlatTimeout.current = null;
    // Must clear is-flat before CE upgrade — start() bails while flat.
    el.classList.remove("is-flat");
    el.classList.add("is-entering");
    setGated(false);
    void bootEngine(() => false).finally(() => {
      el.classList.remove("is-entering");
      setEntering(false);
    });
  }, [bootEngine, entering]);

  return (
    <>
      <div id="cart-icon-bubble" hidden aria-hidden="true" />
      <section className="shopify-section section-virtual-store">
        <virtual-store
          ref={ref}
          id="vs-local"
          className="vs is-store"
          data-brand={cfg.brand}
          data-slogan={cfg.slogan}
          data-mannequin={cfg.mannequin}
          data-posters={cfg.posters.join("|")}
          data-cart-url={cfg.cartUrl}
          data-after-add={cfg.afterAdd}
          data-fly="1"
          data-add={cfg.labels.add}
          data-added={cfg.labels.added}
          data-sold-out={cfg.labels.soldOut}
          data-unavailable={cfg.labels.unavailable}
          data-one-time={cfg.labels.oneTime}
          data-cart-icon="#cart-icon-bubble"
          data-count-at="[data-cart-count]"
        >
          <canvas
            className="vs-canvas"
            role="img"
            aria-label="A virtual store you can look around"
            data-canvas
          />
          <div className="vs-vignette" aria-hidden="true" />
          <p className="vs-loading" aria-hidden="true">
            {cfg.loadingText}
          </p>
          <div className="vs-mast">
            <b>{cfg.brand}</b>
            <span>{cfg.mastSubtitle}</span>
          </div>
          {gated ? (
            <div className="vs-enter">
              <p className="vs-enter-hint">{cfg.enterStoreHint}</p>
              <button type="button" className="vs-enter-btn" onClick={enterStore} disabled={entering}>
                {entering ? cfg.loadingText : cfg.enterStore}
              </button>
            </div>
          ) : null}
          <button type="button" className="vs-cart-button" data-cart-button aria-label="Open cart" hidden>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
              <path d="M3 4h2l2.4 11.2a1.6 1.6 0 0 0 1.6 1.3h7.9a1.6 1.6 0 0 0 1.6-1.3L20.5 8H6" />
              <circle cx="10" cy="20" r="1" fill="currentColor" stroke="none" />
              <circle cx="17" cy="20" r="1" fill="currentColor" stroke="none" />
            </svg>
            <span className="vs-cart-badge" data-cart-badge hidden>
              0
            </span>
          </button>
          <p className="vs-caption" aria-hidden="true" data-caption />
          <p className="vs-hint" aria-hidden="true">
            {cfg.hint}
          </p>

          <nav className="vs-menu" aria-label="Store sections">
            {cfg.sections.map((s, i) => (
              <button key={s.id} type="button" data-go={s.id} aria-current={i === 0}>
                {s.label}
              </button>
            ))}
          </nav>

          <div className="vs-flat" data-flat />
          <ul className="vs-list" aria-label="All products" data-list />

          <aside className="vs-panel" aria-live="polite" data-panel inert>
            <span className="vs-grab" aria-hidden="true" />
            <div className="vs-top">
              <div className="vs-pager" data-pager>
                <button type="button" aria-label="Previous" data-step="-1">
                  <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" strokeWidth="2" />
                  </svg>
                </button>
                <span data-p-count />
                <button type="button" aria-label="Next" data-step="1">
                  <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" strokeWidth="2" />
                  </svg>
                </button>
              </div>
              <button type="button" className="vs-x" aria-label="Close" data-x>
                <svg width="12" height="12" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M5 5l14 14M19 5L5 19" fill="none" stroke="currentColor" strokeWidth="2.2" />
                </svg>
              </button>
            </div>
            <div className="vs-pi">
              <p className="vs-cat" data-p-cat />
              <h2 className="vs-name" data-p-name />
              <p className="vs-kind" data-p-kind hidden />
              <p className="vs-price">
                <span data-p-price />
                <s data-p-was hidden />
              </p>
              <p className="vs-brand" data-p-brand hidden />
              <a className="vs-more" href="#" data-p-link>
                Full details <span aria-hidden="true">→</span>
              </a>
            </div>
            <div className="vs-gal" role="list" aria-label="Photos" data-p-gal />
            <div data-p-opts />
            <label className="vs-plan" data-p-plan-row hidden>
              <span>Purchase options</span>
              <select data-p-plan />
            </label>
            <div className="vs-buy">
              <div className="vs-qty">
                <span>Quantity</span>
                <div className="vs-step">
                  <button type="button" data-q="-1" aria-label="One less">
                    −
                  </button>
                  <input
                    type="number"
                    inputMode="numeric"
                    defaultValue={1}
                    min={1}
                    data-p-qty
                    aria-label="Quantity"
                  />
                  <button type="button" data-q="1" aria-label="One more">
                    +
                  </button>
                </div>
              </div>
              <button type="button" className="vs-add" data-p-add>
                {cfg.labels.add}
              </button>
            </div>
            <a className="vs-view" href="#cart" data-p-view>
              View cart →
            </a>
          </aside>

          <div className="vs-toast" role="status" data-toast />

          <div className="vs-zoom" data-zoom hidden>
            <img alt="" width={900} height={1200} data-zi />
            <button type="button" className="vs-zb vs-zx" aria-label="Close" data-zx>
              <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M5 5l14 14M19 5L5 19" fill="none" stroke="currentColor" strokeWidth="2.2" />
              </svg>
            </button>
            <button type="button" className="vs-zb vs-zp" aria-label="Previous" data-zs="-1">
              <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" strokeWidth="2" />
              </svg>
            </button>
            <button type="button" className="vs-zb vs-zn" aria-label="Next" data-zs="1">
              <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" strokeWidth="2" />
              </svg>
            </button>
            <p className="vs-zc" data-zc />
          </div>

          <div className="vs-cart" data-cart hidden>
            <button type="button" className="vs-cart-backdrop" aria-label="Close cart" data-cart-close />
            <aside className="vs-cart-drawer" role="dialog" aria-modal="true" aria-label="Your cart">
              <div className="vs-cart-head">
                <div>
                  <h2>Your cart</h2>
                  <p data-cart-count>Your cart is empty</p>
                </div>
                <button type="button" className="vs-cart-x" aria-label="Close cart" data-cart-close>
                  <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 5l14 14M19 5L5 19" fill="none" stroke="currentColor" strokeWidth="2.2" />
                  </svg>
                </button>
              </div>
              <p className="vs-cart-empty" data-cart-empty>
                Your cart is empty. Add a product from the store to see it here.
              </p>
              <div className="vs-cart-items" data-cart-items />
              <div className="vs-cart-foot" data-cart-foot hidden>
                <div className="vs-cart-total">
                  <span>Subtotal</span>
                  <strong data-cart-total />
                </div>
                <p>Shipping and taxes calculated at checkout.</p>
                <button type="button" className="vs-cart-checkout" data-cart-checkout>
                  Checkout
                </button>
              </div>
            </aside>
          </div>

          <div className="vs-detail" data-detail hidden>
            <div className="vs-detail-card" role="dialog" aria-modal="true" aria-label="Product details">
              <button type="button" className="vs-zb vs-zx vs-detail-x" aria-label="Close" data-d-x>
                <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M5 5l14 14M19 5L5 19" fill="none" stroke="currentColor" strokeWidth="2.2" />
                </svg>
              </button>
              <div className="vs-detail-media">
                <img alt="" data-d-img />
                <div className="vs-detail-thumbs" data-d-thumbs />
              </div>
              <div className="vs-detail-info">
                <p className="vs-cat" data-d-cat />
                <h2 className="vs-detail-name" data-d-name />
                <p className="vs-kind" data-d-kind hidden />
                <p className="vs-price vs-detail-price">
                  <span data-d-price />
                  <s data-d-was hidden />
                </p>
                <p className="vs-brand" data-d-brand hidden />
                <div className="vs-detail-desc-wrap">
                  <div className="vs-detail-desc-box" data-d-desc-box>
                    <div className="vs-detail-desc" data-d-desc />
                  </div>
                </div>
                <p className="vs-detail-stock" data-d-stock />
                <div data-d-sizes-wrap>
                  <div className="vs-opt-top">
                    <span data-d-size-label>Select size</span>
                  </div>
                  <div className="vs-vals vs-detail-vals" data-d-sizes />
                </div>
                <div data-d-colors-wrap hidden>
                  <div className="vs-opt-top">
                    <span data-d-color-label>Select color</span>
                  </div>
                  <div className="vs-vals vs-detail-vals" data-d-colors />
                </div>
                <div className="vs-buy">
                  <div className="vs-qty">
                    <span>Quantity</span>
                    <div className="vs-step">
                      <button type="button" data-d-q="-1" aria-label="One less">
                        −
                      </button>
                      <input
                        type="number"
                        inputMode="numeric"
                        defaultValue={1}
                        min={1}
                        data-d-qty
                        aria-label="Quantity"
                      />
                      <button type="button" data-d-q="1" aria-label="One more">
                        +
                      </button>
                    </div>
                  </div>
                  <button type="button" className="vs-add" data-d-add>
                    {cfg.labels.add}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </virtual-store>
      </section>
    </>
  );
}
