import VirtualStore from "@/components/virtual-store/VirtualStore";

const apiBase =
  process.env.NEXT_PUBLIC_API_URL?.replace(/\/$/, "") ||
  "http://127.0.0.1:8000/api";

export default function Home() {
  return (
    <main className="h-svh w-full">
      <VirtualStore apiBase={apiBase} />
    </main>
  );
}
