/**
 * Virtual Store — chhoto change ekhan thekei hobe.
 * Brand, menu, label, chobi bodlate VirtualStore.tsx / engine.ts khulte hobe na.
 */
export const storeConfig = {
  brand: "vibesveste",
  slogan: "Made to be worn · since 2026",
  mastSubtitle: "Virtual store",
  hint: "Drag to look around · pick a section below",
  loadingText: "Opening the store",
  enterStore: "Enter the 3D store",
  enterStoreHint: "Browse the catalog below, or open the walk-in room",

  mannequin: "/cutouts/vs-mannequin.webp",
  posters: [
    "/cutouts/vs-poster-1.webp",
    "/cutouts/vs-poster-2.webp",
    "/cutouts/vs-poster-3.webp",
    "/cutouts/vs-poster-4.webp",
  ],

  cartUrl: "#cart",
  afterAdd: "notice",

  labels: {
    add: "Add to Cart",
    added: "Added to cart",
    soldOut: "Sold out",
    unavailable: "Unavailable",
    oneTime: "One-time purchase",
  },

  /** Bottom menu — prothomta holo puro store view */
  sections: [
    { id: "store", label: "Store" },
    { id: "clothing", label: "Clothing" },
    { id: "caps", label: "Caps" },
    { id: "bags", label: "Bags" },
    { id: "shoes", label: "Shoes" },
  ],

  /** Category-r display name (engine catWord hishebe use kore) */
  words: "Clothing|Caps|Bags|Shoes",
} as const;
