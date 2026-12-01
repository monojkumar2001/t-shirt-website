/**
 * Homepage — exact Vitrine preview design (no restyle).
 * Loads theme colors from Laravel /api/theme into the static room.
 */
const apiBase =
  process.env.NEXT_PUBLIC_API_URL?.replace(/\/$/, "") ||
  "http://127.0.0.1:8000/api";

export default function Home() {
  const src = `/vitrine-static/index.html?api=${encodeURIComponent(apiBase)}&v=theme`;

  return (
    <main className="h-svh w-full">
      <iframe
        title="vibesveste virtual store"
        src={src}
        className="h-full w-full border-0"
        allow="fullscreen"
      />
    </main>
  );
}
