<p align="center">
  <img src="brand/dikasir/dikasir-logo-horizontal.svg" alt="Dikasir — Sistem Kasir Open Source untuk UMKM" height="72">
</p>

# Dikasir

Sistem kasir (POS) open source berbasis Laravel + Inertia + React untuk retail **dan F&B**: transaksi, dine-in dengan QR menu, kitchen display, inventory multi-gudang, purchasing, finance, CRM, loyalty, dan observability operasional — lengkap dengan multi-outlet, PPN, offline mode, dan REST API v1.

> 200+ GitHub stars • Open-source • GNU AGPL-3.0 License

**Stack:** Laravel 13 · Inertia.js 3 · React 19 · TypeScript · Tailwind CSS · MySQL · Node.js · PWA

---

## Cuplikan Layar

| POS Checkout | Dashboard | Stock Opname |
|:---:|:---:|:---:|
| ![POS](public/screenshots/02-pos-checkout.png) | ![Dashboard](public/screenshots/01-dashboard.png) | ![Stock Opname](public/screenshots/06-stock-opnames.png) |
| **Sales Report** | **Receivables** | **Multi-Warehouse** |
| ![Sales Report](public/screenshots/15-sales-report.png) | ![Receivables](public/screenshots/12-receivables.png) | ![Warehouses](public/screenshots/07-warehouses.png) |

📸 **[Lihat galeri lengkap (33 screenshot)](docs/screenshots.md)**

---

## Tech Stack

- **Backend:** PHP `^8.3`, Laravel `^13.0`, Inertia.js Laravel `^3.0`, Tightenco Ziggy `^2.6.3`
- **Auth & RBAC:** Laravel Sanctum `^4.0`, Laravel Breeze `^2.0`, Spatie Laravel Permission `^8.3`
- **Dokumen, Barcode & API:** `barryvdh/laravel-dompdf` `^3.1`, `maatwebsite/excel` `^3.1.69`, `picqer/php-barcode-generator` `^3.2`, `simplesoftwareio/simple-qrcode` `^4.2`, `laravolt/indonesia` `^0.41`, `dedoc/scramble` `^0.13.40`, `sentry/sentry-laravel` `^4.27`
- **Frontend:** React `^19.0`, TypeScript `^5.9.3`, Inertia.js React `^3.0`, Vite `^5.0` (`laravel-vite-plugin` `^1.0`, mendukung SSR)
- **Styling & UI:** Tailwind CSS `^3.2.1`, Headless UI `^2.0.0`, `@tabler/icons-react` `^3.5.0`, `tailwind-merge` `^2.6.2`
- **Klien & PWA:** `idb` `^8.0.3` (IndexedDB offline mode), `chart.js` `^4.5.1`, `html5-qrcode` `^2.3.8`, `jsbarcode` `^3.12.1`, `i18next` & `react-i18next` (ID/EN), `react-hot-toast`, `sweetalert2`, `driver.js`
- **Database:** MySQL (produksi/dev) & SQLite in-memory (pengujian PHPUnit)
- **WhatsApp Gateway (`whatsapp-service/`):** Node.js, `express` `^4.21.0`, `whatsapp-web.js` `^1.25.0`, `qrcode` `^1.5.4`
- **Testing & Linting:** PHPUnit `^12.0`, Mockery `^1.6`, Laravel Pint `^1.13`, Vitest `^2.0.0`, Testing Library, ESLint, Prettier, `tsc --noEmit`

---

## Fitur Utama

### POS & Transaksi
- Pencarian produk via barcode / keyword, scan barcode lewat kamera (PWA)
- Cart multi-item, hold/resume, dan pengiriman cart POS ke bill dine-in yang sudah terbuka
- Checkout multi-metode: tunai, transfer bank, QRIS, Midtrans, Xendit, split payment, pay later
- **Menu modifiers** — grup opsi (ukuran, suhu, level gula, pilihan susu, topping) dengan harga tambahan dan override per produk
- Multi-satuan (pcs, box, liter, karton) dengan konversi stok otomatis
- Multi-price list per segmen pelanggan
- Promo engine: diskon, qty break, bundle, buy-x-get-y, diskon dengan approval workflow
- PPN 11% (exclusive/inclusive)
- Sales return (tukar/retur) dengan pengembalian stok dan store credit
- **Cashier shift** — buka/tutup shift, cash movement, rekap selisih kas per outlet
- Thermal printer ESC/POS (WebUSB, Chromium) dengan fallback `window.print()` serta mode cetak jaringan
- **Offline mode** — transaksi di-queue di IndexedDB dan disinkronkan saat online, idempoten via `client_uuid`

### F&B: Dine-in & Kitchen
- **QR menu per meja** — pelanggan memesan sendiri dari meja (bayar di kasir)
- **Sesi & bill dine-in** — beberapa ronde pesanan menumpuk ke satu bill, bisa digabung dengan cart kasir
- **Kitchen Display System (KDS)** — stasiun dapur (Bar, Hot Kitchen, Pastry) per outlet, routing kategori/produk, tiket live, tandai siap, void otomatis saat ronde dibatalkan
- Denah meja per area (indoor, teras, bar) dengan kapasitas dan posisi
- Resep produk komposit dan pelacakan batch/kedaluwarsa bahan

### Inventory & Multi-Warehouse
- Manajemen produk, kategori, barcode, dan foto
- Stok operasional per gudang/cabang dengan agregat global yang selalu sinkron
- Transfer stok antar gudang (draft → send → receive)
- Stock opname per gudang + riwayat stock mutation
- Batch/expiry tracking (FEFO)
- Composite products / kits
- Reorder point, auto-PO suggestion, dan notifikasi stok rendah

### Multi-Outlet
- Outlet penjualan dengan gudang cabang masing-masing, plus gudang pusat non-penjualan
- Outlet switcher; pengaturan per outlet (profil toko, printer, payment, bank, WhatsApp, target)
- Akses user dibatasi per outlet, dengan satu outlet default saat login
- Selector outlet terkunci selama shift kasir aktif

### Purchasing
- Purchase Order (draft → ordered → partial → completed → cancelled)
- Goods Receiving dengan input batch
- Supplier Returns
- Payables (hutang supplier) dengan aging dan pembayaran bertahap

### Finance
- Receivables (piutang pelanggan) dengan partial payment, aging, dan collection notes
- PPN/PPh tax management
- **Customer portal** — pelanggan membuka invoice dan membayar piutang via link publik bertoken

### CRM & Loyalty
- Customer management + wilayah Indonesia
- Member tiers (regular, silver, gold, platinum) dan poin loyalty (earn/redeem)
- Voucher pelanggan
- Customer segments (manual & otomatis) dan campaign automation (reminder, promo broadcast)
- **WhatsApp Gateway** — kirim pesan otomatis via `whatsapp-service/` (whatsapp-web.js, QR scan, session persistent)

### Reports & Dokumen
- Laporan penjualan, profit/margin, dan advanced insights (per jam, performa kasir, repeat customer)
- PDF invoice, struk 80mm/58mm, shipping label, receivable/payable
- Export Excel (produk, customer, transaksi)

### Admin & Keamanan
- RBAC penuh (users, roles, permissions) dengan role bawaan `manager`, `cashier`, dan `super-admin`
- Audit log dengan snapshot before/after
- Import produk & customer dari Excel
- Sanctum API token dengan ability = permission Spatie
- **Step-up auth** — endpoint sensitif (role, user, payment settings, bank account, price list, outlet) meminta konfirmasi password (`POST /api/v1/auth/confirm-password`)
- **App Versioning** — versi terpusat dari `APP_VERSION`, tampil di sidebar dan POS navbar

### Tampilan, Brand & Situs Publik
- Brand "Dikasir" (Nota Centang) dengan favicon, PWA icon, dan brand guidelines di `brand/dikasir/`
- Dark mode penuh di seluruh dashboard
- Landing page dan 4 halaman publik (fitur, dokumentasi, roadmap, kontribusi) **bilingual ID/EN** dengan toggle tema & bahasa
- SEO per halaman: title, description, canonical, `hreflang`, dan JSON-LD
- Roadmap publik dengan timeline rilis dan commit terakhir dari GitHub

### Integrasi & Developer
- **REST API v1** — modul lengkap, lihat bagian [REST API](#rest-api-openapi)
- **WhatsApp Gateway** (Node.js service terpisah)
- **Payment gateway** — Midtrans, Xendit, QRIS, transfer bank
- Dokumentasi API interaktif (Scramble) di `/docs/api`

---

## Cara Instalasi & Menjalankan Project

### 1. Yang Harus Diinstall Terlebih Dahulu
- **PHP `^8.3`** (disarankan PHP 8.3 atau 8.4) dengan ekstensi: `curl`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `pdo_sqlite`, `sqlite3`, `zip`
- **Composer** (untuk mengelola dependency PHP/Laravel)
- **Node.js & npm** (untuk build frontend Vite dan layanan WhatsApp)
- **Database MySQL 8.0** — bisa menggunakan **Docker** (via `docker-compose.yml` di repo ini) atau MySQL lokal

---

### 2. Setup Awal (Sekali Saja)

**a. Clone & siapkan file environment**
```bash
git clone https://github.com/aryadwiputra/point-of-sales.git
cd point-of-sales
cp .env.example .env
```

**b. Jalankan database Docker (opsional, jika memakai Docker)**
```bash
docker compose up -d
```
> Jika memakai `docker-compose.yml`, pastikan kredensial database di `.env` sesuai (`DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=point_of_sales`, `DB_USERNAME=dikasir`, `DB_PASSWORD=secret`). phpMyAdmin dapat diakses di `http://localhost:8080`.

**c. Install dependency backend & frontend**
```bash
composer install
PUPPETEER_SKIP_DOWNLOAD=true npm install
```
*(Di Windows PowerShell, gunakan `$env:PUPPETEER_SKIP_DOWNLOAD="true"; npm install`)*

**d. Setup aplikasi & database**
```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

**e. Isi data contoh / demo (opsional)**
```bash
php artisan seed:demo --force
```
> Perintah ini mengisi dataset **Cafeatrya** (3 cabang `TJH`, `CBN`, `BGT`, 47 menu F&B, modifier, KDS, dine-in, transaksi, purchasing, dan CRM) beserta 5 akun demo (password: `password`, misal `arya@gmail.com`) dan langsung melewati wizard `/setup`. Foto menu sudah tersedia lokal sehingga berjalan offline. **Jangan jalankan di database produksi.** Rincian: [`docs/demo-data.md`](docs/demo-data.md).

---

### 3. Menjalankan Project

**a. Pastikan database menyala** (jika memakai Docker: `docker compose up -d`).

**b. Jalankan server development** (Laravel, queue worker, logs, dan Vite sekaligus):
```bash
composer run dev
```
Setelah berjalan, buka **`http://localhost:8000`** di browser:
- **Tanpa data demo:** otomatis diarahkan ke `/setup` untuk membuat akun admin dan profil toko (tidak ada akun default).
- **Dengan data demo:** bisa langsung login (misal `arya@gmail.com` / `password`).

**c. Jalankan WhatsApp Gateway (opsional, di terminal terpisah):**
```bash
cd whatsapp-service
npm install
npm start
```

---

## Dokumentasi Detail

| Dokumen | Isi |
|---------|-----|
| [`docs/getting-started.md`](docs/getting-started.md) | Setup lengkap |
| [`docs/demo-data.md`](docs/demo-data.md) | Seeder demo lengkap + akun demo |
| [`docs/configuration.md`](docs/configuration.md) | Konfigurasi environment, payment, pajak, printer, WhatsApp |
| [`docs/architecture-overview.md`](docs/architecture-overview.md) | Arsitektur, middleware, service layer, Node service |
| [`docs/feature-index.md`](docs/feature-index.md) | Indeks semua modul (48 modul) |
| [`docs/features/`](docs/features/) | Detail per modul: POS, dine-in, kitchen, modifier, inventory, purchasing, finance, CRM, API |

---

## REST API (OpenAPI)

Dikasir menyediakan REST API v1 untuk integrasi mobile app / pihak ketiga. Dokumentasi interaktif otomatis (Scramble) tersedia di:

- **UI docs:** `/docs/api` — coba endpoint langsung dari browser (Try It)
- **OpenAPI spec:** `/docs/api.json` — untuk generate client (Postman, OpenAPI Generator, Swagger Codegen)

Semua endpoint (kecuali `auth/login`, `auth/register`, webhooks) memerlukan **Bearer token**:

```bash
# 1. Login → dapat token (ability mengikuti permission user)
curl -X POST https://dikasir.web.id/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'
# → {"token": "1|abc123...", "user": {...}}

# 2. Panggil API dengan token
curl https://dikasir.web.id/api/v1/products \
  -H "Authorization: Bearer 1|abc123..."
```

Token membawa ability yang sama dengan permission Spatie (`products-access`, `pos-access`, `receivables-pay`, dst.). Endpoint sensitif memakai middleware `api_step_up`: kirim password lewat `POST /api/v1/auth/confirm-password` sebelum memanggilnya.

**Modul yang tersedia** (`/api/v1/`):

| Modul | Endpoint | Keterangan |
|-------|----------|------------|
| Auth | `auth/login`, `auth/register`, `auth/me`, `auth/logout`, `auth/confirm-password` | Token-based (Sanctum) |
| Master data | `products`, `customers`, `categories`, `warehouses`, `suppliers` | CRUD + search |
| POS | `pos/shift`, `pos/products`, `pos/cart`, `pos/hold`, `pos/checkout`, `pos/transactions`, `pos/transactions/sync` | Alur kasir lengkap termasuk offline sync |
| Transaksi | `transactions`, `transactions/{invoice}`, `status`, `qr`, `confirm-payment` | Riwayat, status pembayaran, QR |
| Shift kasir | `cashier-shifts`, `cashier-shifts/{id}/close`, `cash-movements`, `report/{type}` | Buka/tutup shift, kas masuk-keluar, cetak rekap |
| Retur & diskon | `sales-returns`, `discount-approvals` | Retur penjualan dan approval diskon |
| Inventory | `stock-transfers`, `stock-opnames`, `stock-mutations` | Transfer, opname, mutasi stok |
| Purchasing | `purchase-orders`, `goods-receivings`, `supplier-returns` | PO → penerimaan → retur supplier |
| Finance | `receivables` (+`aging`, `customer-statement`), `payables` (+`supplier-statement`) | Piutang & hutang |
| CRM | `members`, `customer-vouchers`, `customer-segments`, `crm-campaigns`, `crm-reminders` | Member, voucher, segmen, kampanye |
| Dine-in | `dine-areas`, `dine-tables` (+`qr`), `dine-orders/{id}/accept`, `reject` | Area, meja, dan pemrosesan pesanan |
| Admin | `users`, `roles`, `permissions`, `audit-logs`, `pricing-rules`, `settings/*` | User, role, audit, harga, pengaturan |
| Reports | `reports/sales`, `reports/profits`, `reports/insights` | Laporan penjualan, profit, insight |

Base URL: `https://dikasir.web.id/api/v1` (dev: `http://localhost:8000/api/v1`)

---

## Troubleshooting Umum

1. **Permission cache stale setelah seeding** — logout lalu login lagi
2. **Webhook Midtrans/Xendit tidak bekerja** — pastikan `APP_URL` public, bukan `localhost`
3. **Gambar produk tidak tampil** — jalankan `php artisan storage:link`
4. **Route error 500** — jalankan `php artisan migrate` untuk modul baru
5. **Test gagal karena PPN** — pastikan `tax_rate=0` di test Product::create
6. **Vite tidak jalan** — pastikan `composer run dev` berjalan; command tersebut juga menjalankan Vite
7. **WhatsApp QR tidak muncul** — pastikan `whatsapp-service/` sudah jalan (`npm start`)
8. **WhatsApp terputus** — klik "Hubungkan Ulang" di Settings > WhatsApp, scan ulang QR
9. **Demo seed butuh internet?** — tidak; foto menu sudah ada di `database/seeders/assets/menu/`

---

## Kontribusi

1. Branch dari `development`: `git checkout -b feature/nama-fitur development`
2. Buat PR ke `development`
3. PR ke `main` hanya dari `development` via branching release

Pastikan `php artisan test` lulus sebelum PR.

---

## Lisensi

GNU Affero General Public License v3.0 (AGPL-3.0)
