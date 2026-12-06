import VirtualStoreLoader from "@/components/virtual-store/VirtualStoreLoader";

const apiBase =
  process.env.NEXT_PUBLIC_API_URL?.replace(/\/$/, "") ||
  "http://127.0.0.1:8000/api";

export default function Home() {
  return (
    <main className="min-h-svh w-full">
      <VirtualStoreLoader apiBase={apiBase} />
    </main>
  );
}
