# Vitrine — Next.js + Laravel

Owned-data storefront: **Next.js** (`frontend/`) for the SEO-facing site, **Laravel** (`backend/`) for the API. Design is locked to the Vitrine preview (static room in the homepage iframe for now).

## Structure

| Path | Role |
|------|------|
| `frontend/` | Next.js 16 App Router + Tailwind |
| `backend/` | Laravel 13 API (Sanctum ready) + MySQL |
| `preview/` | Original design-lock HTML (reference) |
| Shopify theme files | Reference only — not the runtime stack |

## Run locally

### Backend (API on `:8000`)

```bash
cd backend
composer install
# MySQL DB `vitrine` (root@127.0.0.1, empty password by default on Laragon)
php artisan migrate --seed
php artisan serve
```

Admin login (browser):

- URL: [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)
- Email: `admin@vitrine.test`
- Password: `password`

Admin pages:

- Dashboard: `/dashboard`
- Products list / add / edit / delete: `/admin/products`
- Theme colors: `/admin/theme`

API endpoints:

- `GET /api/vitrine` — room items + theme
- `GET /api/theme` — theme colors / CSS variables
- `GET /api/products` — product list
- `GET /api/products/{slug}` — product detail

### Frontend (site on `:3000`)

```bash
cd frontend
npm install
npm run dev
```

`frontend/.env.local`:

```
NEXT_PUBLIC_API_URL=http://127.0.0.1:8000
```

Open [http://localhost:3000](http://localhost:3000) — homepage serves the design-locked Vitrine via `/vitrine-static`.

## Next steps

- Replace the iframe with a React port that fetches `/api/vitrine`
- Filament admin for products / cutouts
- Auth + cart + BD payments
