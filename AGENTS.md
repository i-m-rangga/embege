# AGENTS.md — MBG Insights Hub (Laravel 12)

> **Product Requirements Document** untuk porting aplikasi **MBG (Makan Bergizi Gratis) Insights Hub**
> dari React/TanStack Router ke **Laravel 12** dengan arsitektur modular.
> Dokumen ini menjadi sumber kebenaran tunggal bagi semua AI agent yang mengerjakan codebase ini.

---

## Daftar Isi

1. [Konteks & Tujuan](#1-konteks--tujuan)
2. [Stack Teknologi](#2-stack-teknologi)
3. [Arsitektur Modular Laravel](#3-arsitektur-modular-laravel)
4. [Struktur Direktori](#4-struktur-direktori)
5. [Modul & Fitur](#5-modul--fitur)
   - [5.1 Core / Shared](#51-core--shared)
   - [5.2 Beranda (Landing)](#52-beranda-landing)
   - [5.3 Menu & Gizi](#53-menu--gizi)
   - [5.4 Resep Dapur](#54-resep-dapur)
   - [5.5 Inventaris](#55-inventaris)
   - [5.6 Dashboard](#56-dashboard)
   - [5.7 Tentang Program](#57-tentang-program)
   - [5.8 Kontak & Kemitraan](#58-kontak--kemitraan)
   - [5.9 Autentikasi & Admin](#59-autentikasi--admin)
6. [Database Schema](#6-database-schema)
7. [API Routes & Controllers](#7-api-routes--controllers)
8. [UI/UX System](#8-uiux-system)
9. [Konvensi Kode](#9-konvensi-kode)
10. [Pengujian](#10-pengujian)
11. [Deployment & Checklist](#11-deployment--checklist)

---

## 1. Konteks & Tujuan

**MBG Insights Hub** adalah platform informasi dan manajemen operasional untuk program **Makan Bergizi Gratis** — program nasional yang menjamin akses gizi seimbang bagi siswa Indonesia.

### Tujuan bisnis
| Tujuan | Metrik Sukses |
|--------|--------------|
| Transparansi program ke publik | Halaman publik load < 1.5 detik (LCP) |
| Manajemen menu & resep terpusat | Admin dapat CRUD menu dalam < 3 klik |
| Monitoring stok bahan baku real-time | Alert otomatis saat stok < reorder point |
| Dashboard dampak program | Data diperbarui minimal 1× sehari |
| Penerimaan mitra baru | Form kontak terkirim & masuk DB dalam < 2 detik |

### Pengguna
- **Publik** — orang tua siswa, jurnalis, masyarakat umum (baca saja)
- **Admin Dapur** — staf dapur mitra (CRUD inventaris & resep)
- **Admin Program** — tim pusat MBG (CRUD semua data, lihat dashboard)
- **Super Admin** — devops/developer (akses penuh)

---

## 2. Stack Teknologi

```
Backend   : Laravel 12 (PHP 8.3+)
Frontend  : Blade + Alpine.js 3 + Livewire 3
Styling   : Tailwind CSS 4 (utility-first, design tokens)
Database  : MySQL 8+ (production) / SQLite (lokal dev)
Cache     : Redis (queue, session, cache)
Queue     : Laravel Queue (Redis driver)
Storage   : Laravel Storage (S3 atau local disk)
Auth      : Laravel Breeze (session-based) + Spatie Permission
Testing   : Pest 3 (unit + feature) + Laravel Dusk (E2E opsional)
Build     : Vite 6 (assets bundler)
```

> **Larangan agent**: Jangan gunakan Inertia.js — aplikasi ini full Blade + Livewire.
> Jangan gunakan Laravel Jetstream (terlalu berat).

---

## 3. Arsitektur Modular Laravel

Gunakan pola **Domain-Driven Modules** di dalam `app/Modules/`. Setiap modul mandiri: memiliki Model, Service, Controller, Livewire Component, dan View sendiri.

```
app/
└── Modules/
    ├── Core/           # Shared: Layout, Navbar, Footer, SEO
    ├── Beranda/        # Landing page publik
    ├── Menu/           # Menu & info gizi
    ├── Resep/          # Resep dapur standar
    ├── Inventaris/     # Stok bahan baku
    ├── Dashboard/      # KPI & grafik dampak
    ├── Tentang/        # Info program (statis + CMS ringan)
    ├── Kontak/         # Form kontak & kemitraan
    └── Admin/          # Panel admin (autentikasi diperlukan)
```

Setiap modul **wajib** mendaftarkan dirinya via `ServiceProvider` di `config/modules.php`.

---

## 4. Struktur Direktori

```
mbg-insights-hub/
├── app/
│   ├── Modules/
│   │   ├── Core/
│   │   │   ├── Providers/CoreServiceProvider.php
│   │   │   ├── Http/Middleware/SetLocale.php
│   │   │   └── View/Components/
│   │   │       ├── AppLayout.php
│   │   │       ├── Navbar.php
│   │   │       └── Footer.php
│   │   ├── Beranda/
│   │   │   ├── Providers/BerandaServiceProvider.php
│   │   │   ├── Http/Controllers/BerandaController.php
│   │   │   └── routes.php
│   │   ├── Menu/
│   │   │   ├── Providers/MenuServiceProvider.php
│   │   │   ├── Models/MenuItem.php
│   │   │   ├── Http/Controllers/MenuController.php
│   │   │   ├── Livewire/MenuFilter.php
│   │   │   ├── Services/MenuService.php
│   │   │   └── routes.php
│   │   ├── Resep/
│   │   │   ├── Models/Recipe.php
│   │   │   ├── Models/RecipeIngredient.php
│   │   │   ├── Models/RecipeStep.php
│   │   │   ├── Http/Controllers/ResepController.php
│   │   │   ├── Services/ResepService.php
│   │   │   └── routes.php
│   │   ├── Inventaris/
│   │   │   ├── Models/InventoryItem.php
│   │   │   ├── Http/Controllers/InventarisController.php
│   │   │   ├── Livewire/InventarisTable.php
│   │   │   ├── Services/InventarisService.php
│   │   │   ├── Notifications/LowStockAlert.php
│   │   │   └── routes.php
│   │   ├── Dashboard/
│   │   │   ├── Http/Controllers/DashboardController.php
│   │   │   ├── Livewire/KpiCards.php
│   │   │   ├── Livewire/WeeklyChart.php
│   │   │   ├── Services/DashboardService.php
│   │   │   └── routes.php
│   │   ├── Tentang/
│   │   │   ├── Http/Controllers/TentangController.php
│   │   │   └── routes.php
│   │   ├── Kontak/
│   │   │   ├── Models/ContactMessage.php
│   │   │   ├── Http/Controllers/KontakController.php
│   │   │   ├── Livewire/ContactForm.php
│   │   │   ├── Services/KontakService.php
│   │   │   ├── Mail/ContactReceived.php
│   │   │   └── routes.php
│   │   └── Admin/
│   │       ├── Http/Controllers/
│   │       │   ├── AdminMenuController.php
│   │       │   ├── AdminResepController.php
│   │       │   ├── AdminInventarisController.php
│   │       │   └── AdminKontakController.php
│   │       ├── Livewire/
│   │       │   ├── MenuCrudTable.php
│   │       │   └── InventarisCrudTable.php
│   │       └── routes.php
├── database/
│   ├── migrations/
│   │   ├── 0001_create_menu_items_table.php
│   │   ├── 0002_create_recipes_table.php
│   │   ├── 0003_create_recipe_ingredients_table.php
│   │   ├── 0004_create_recipe_steps_table.php
│   │   ├── 0005_create_inventory_items_table.php
│   │   ├── 0006_create_contact_messages_table.php
│   │   └── 0007_create_program_stats_table.php
│   └── seeders/
│       ├── MenuItemSeeder.php
│       ├── RecipeSeeder.php
│       └── InventorySeeder.php
├── resources/
│   ├── views/
│   │   ├── components/
│   │   │   ├── app-layout.blade.php
│   │   │   ├── navbar.blade.php
│   │   │   └── footer.blade.php
│   │   └── modules/
│   │       ├── beranda/index.blade.php
│   │       ├── menu/index.blade.php
│   │       ├── resep/index.blade.php
│   │       ├── inventaris/index.blade.php
│   │       ├── dashboard/index.blade.php
│   │       ├── tentang/index.blade.php
│   │       ├── kontak/index.blade.php
│   │       └── admin/
│   │           ├── menu/index.blade.php
│   │           ├── resep/index.blade.php
│   │           └── inventaris/index.blade.php
│   ├── css/app.css          # Tailwind + custom tokens
│   └── js/app.js            # Alpine.js bootstrap
├── routes/
│   └── web.php              # Aggregates semua module routes
├── config/
│   └── modules.php          # Daftar modul aktif
└── tests/
    ├── Feature/
    └── Unit/
```

---

## 5. Modul & Fitur

### 5.1 Core / Shared

**Tujuan**: Layout utama, navigasi, footer, SEO helper, dan design tokens yang dipakai semua modul.

#### Komponen Blade

**`<x-navbar>`**
- Logo MBG + teks "Makan Bergizi Gratis" (ikon Sprout)
- Nav links: Beranda, Menu & Gizi, Resep Dapur, Inventaris, Dashboard, Kontak
- Dropdown "Info Program": Tentang MBG, Kebijakan & Standar, Mitra & Supplier, Keberlanjutan
- Tombol CTA "Jadi Mitra" (link ke `/kontak`)
- Mobile: hamburger menu dengan Alpine.js `x-show` + `x-transition`
- Active state: link aktif mendapat `bg-primary/10 text-primary`
- Sticky + `backdrop-blur-xl` + `bg-background/80`

**`<x-footer>`**
- 4 kolom: branding, Program (Menu, Resep, Inventaris, Dashboard), Informasi (Tentang, Kontak), Kontak (alamat, email)
- Copyright dinamis dengan `{{ date('Y') }}`

**`<x-app-layout>`**
- Slot `$head` untuk SEO meta per halaman
- Wrap Navbar + `{{ $slot }}` + Footer
- Alpine.js CDN + Livewire scripts di-inject otomatis

**SEO Helper** (`Core\Services\SeoService`)
```php
// Dipakai di semua controller
SeoService::set(title: 'Menu & Gizi — MBG', description: '...');
```

---

### 5.2 Beranda (Landing)

**Route**: `GET /`
**Controller**: `BerandaController@index`
**View**: `modules/beranda/index.blade.php`

#### Sections yang wajib ada

**Hero Section**
- Background `bg-gradient-warm` + blur orbs dekoratif
- Badge "Program Nasional Gizi Anak"
- H1: "Setiap Anak Berhak Makan Bergizi" dengan gradient text di kata kedua
- Subheading deskripsi program
- 2 CTA: "Lihat Menu Hari Ini" → `/menu`, "Dampak Program" → `/dashboard`
- Card floating kiri-bawah: total porsi tersaji (dari `ProgramStat`)
- Card floating kanan-atas: badge "Gizi Seimbang / 4 Sehat 5 Sempurna"
- Gambar hero (meal photo) dengan `aspect-[4/3]` rounded

**Stats Bar** (4 KPI card)
| Label | Sumber Data |
|-------|-------------|
| Sekolah | `program_stats.schools` |
| Siswa / hari | `program_stats.students_per_day` |
| Mitra Dapur | `program_stats.partners` |
| Porsi Tersaji | `program_stats.meals_served` |

**Tiga Pilar** (3 card)
- Gizi Seimbang (ikon Apple, warna leaf)
- Sumber Lokal (ikon Sprout, warna primary)
- Aman & Higienis (ikon ShieldCheck, warna tomato)

**Cuplikan Menu** (3 card pertama dari `menu_items`, ordered by `created_at`)
- Emoji, kategori badge, nama, deskripsi
- Chip kalori & protein
- Link "Semua menu →" ke `/menu`

**Data source**: Controller memanggil `MenuService::preview(3)` dan `ProgramStatService::get()`.
Cache TTL: 1 jam (`Cache::remember`).

---

### 5.3 Menu & Gizi

**Routes**:
```
GET  /menu           MenuController@index  (publik)
GET  /menu/{id}      MenuController@show   (publik, detail)
```

**Admin routes** (protected, prefix `/admin`):
```
GET|POST         /admin/menu          AdminMenuController@index / store
GET|POST|DELETE  /admin/menu/{id}     AdminMenuController@show / update / destroy
```

#### Model: `MenuItem`

```php
// Kolom tabel menu_items
id, name, category, calories, protein, fat, carbs, fiber,
description, emoji, is_active, created_at, updated_at
```

#### Livewire: `MenuFilter`

State:
- `$category` — filter aktif (`'Semua'` | `'Menu Utama'` | `'Pelengkap'`)
- `$search` — pencarian teks (debounce 300ms)

Computed: `filteredItems()` — query Builder dengan where clause dinamis.

View:
- Tombol filter kategori (pill style, active = `bg-gradient-hero text-white`)
- Grid 3 kolom (responsive: 1 → 2 → 3)
- Setiap card: emoji, badge kategori, nama, deskripsi
- 4 nutrisi pill: kalori (Flame), protein (Beef), karbo (Wheat), serat (Leaf)

#### Halaman Detail (`/menu/{id}`)
- Semua info nutrisi lengkap + tabel perbandingan AKG
- Breadcrumb: Beranda > Menu & Gizi > {nama}

---

### 5.4 Resep Dapur

**Routes**:
```
GET  /resep          ResepController@index
GET  /resep/{id}     ResepController@show
```

**Admin routes**:
```
GET|POST             /admin/resep
GET|PUT|DELETE       /admin/resep/{id}
```

#### Models

**`Recipe`**
```php
id, name, time_minutes, servings, description, created_at, updated_at
// Relations: hasMany RecipeIngredient, hasMany RecipeStep
```

**`RecipeIngredient`**
```php
id, recipe_id, name, order
```

**`RecipeStep`**
```php
id, recipe_id, instruction, order
```

#### View: Daftar Resep

- Grid 2 kolom (lg: 2, sm: 1)
- Setiap card:
  - Ikon ChefHat dalam kotak `bg-primary/10`
  - Header row: nama + waktu (Clock icon) + porsi (Users icon)
  - Seksi "Bahan": chip-chip `rounded-full bg-muted`
  - Seksi "Langkah": ordered list dengan numbered circle `bg-primary text-white`

#### Catatan implementasi
- Resep skala default = 50 porsi
- Admin dapat edit jumlah porsi default per resep
- Di halaman detail (`/resep/{id}`): tampilkan konversi porsi (Alpine.js multiplier sederhana)

---

### 5.5 Inventaris

**Routes**:
```
GET  /inventaris     InventarisController@index    (auth: admin)
```

**Admin routes**:
```
GET|POST             /admin/inventaris
GET|PUT|DELETE       /admin/inventaris/{id}
POST                 /admin/inventaris/{id}/restock
```

#### Model: `InventoryItem`

```php
id, sku, name, category, supplier, stock, reorder_point,
unit_price, currency, status (enum: active|backordered|discontinued),
created_at, updated_at
```

Status badge styling:
| Status | Warna |
|--------|-------|
| active | `text-leaf bg-leaf/10` + ikon CheckCircle2 |
| backordered | `text-amber-700 bg-amber-100` + ikon AlertTriangle |
| discontinued | `text-tomato bg-tomato/10` + ikon XCircle |

#### Livewire: `InventarisTable`

State:
- `$search` — filter nama atau supplier (debounce 300ms)
- `$sortBy` — kolom sort (`name`, `stock`, `unit_price`)
- `$sortDir` — `asc` | `desc`
- `$perPage` — 10 | 25 | 50

Features:
- Tabel dengan header sortable (klik kolom toggle asc/desc)
- Search bar dengan Search icon
- Stat cards di atas tabel: "Total SKU" dan "Perlu Reorder" (highlight kuning jika > 0)
- Row highlight merah jika `stock < reorder_point`
- Pagination Livewire

#### Low-Stock Alert (Background Job)
- `CheckLowStockJob` dijalankan via scheduler setiap jam
- Jika `stock < reorder_point`, kirim `LowStockAlert` notification ke admin (mail + database)

---

### 5.6 Dashboard

**Routes**:
```
GET  /dashboard      DashboardController@index    (auth: admin)
```

#### Livewire: `KpiCards`

4 KPI card (sama dengan Stats Bar beranda tapi real-time dari DB):
- Sekolah aktif
- Siswa harian  
- Stok bahan (total sum `inventory_items.stock`)
- Rata-rata kalori menu

#### Livewire: `WeeklyChart`

- Bar chart native CSS (flex items, height proportional)
- Data: porsi tersaji 7 hari terakhir dari `program_stats` atau `DashboardService::weeklyPortions()`
- Label hari: Sen, Sel, Rab, Kam, Jum, Sab, Min
- Refresh otomatis setiap 5 menit (`wire:poll.300000ms`)

#### Distribusi Kategori Inventaris
- Progress bar list per kategori
- Persentase dihitung dari `InventarisService::categoryDistribution()`

#### `DashboardService`
```php
public function weeklyPortions(): array    // 7 angka untuk chart
public function kpiSummary(): array        // schools, students, stock, avgCal
public function categoryDistribution(): array  // ['Sayur & Buah' => 38, ...]
```

---

### 5.7 Tentang Program

**Routes**:
```
GET  /tentang                   TentangController@index
GET  /tentang#kebijakan         (anchor, same page)
GET  /tentang#mitra             (anchor, same page)
GET  /tentang#keberlanjutan     (anchor, same page)
```

Halaman statis (tidak butuh DB), tapi teks dapat dikelola via `config/tentang.php` atau `storage/app/content/tentang.json` untuk kemudahan update tanpa deploy.

#### Sections

1. **Hero Tentang** — judul + deskripsi program MBG
2. **Visi & Misi** — 2 card (Target icon = Misi, Eye icon = Visi)
3. **Kebijakan & Standar Gizi** — 3 card: Standar AKG, Higiene Dapur, Rantai Dingin
4. **Mitra & Supplier** — grid 4 kolom nama-nama mitra (dari `inventory_items.supplier` DISTINCT atau seeder)
5. **Keberlanjutan** — 3 card: Sumber Lokal, Kemasan Ramah, Sisa Makanan

---

### 5.8 Kontak & Kemitraan

**Routes**:
```
GET   /kontak     KontakController@index
POST  /kontak     KontakController@store
```

#### Model: `ContactMessage`

```php
id, name, email, organization, type (enum: school|supplier|other),
message, status (enum: new|read|replied), created_at, updated_at
```

#### Livewire: `ContactForm`

Fields:
- Nama (required, text)
- Email (required, email)
- Organisasi (opsional, text)
- Jenis kemitraan (select: Sekolah, Supplier/Petani, Lainnya)
- Pesan (required, textarea 4 baris)
- Submit button dengan ikon Send

Validasi:
```php
'name'    => 'required|string|max:100',
'email'   => 'required|email|max:150',
'message' => 'required|string|min:10|max:2000',
```

Post-submit:
- Simpan ke DB
- Dispatch `SendContactNotification` job (queue `notifications`)
- Job kirim `ContactReceived` Mailable ke `config('mbg.admin_email')`
- Tampilkan pesan sukses inline: "Terima kasih, pesan Anda diterima. Tim kami akan segera menghubungi."

Info kontak statik (kiri form):
- Email: halo@mbg.id
- Telepon: (021) 1234-5678
- Alamat: Jl. Gizi Sehat No. 1, Jakarta

---

### 5.9 Autentikasi & Admin

**Auth** menggunakan Laravel Breeze (Blade stack).

Routes auth:
```
GET|POST  /login     (guest)
POST      /logout    (auth)
```

Admin prefix `/admin` — semua route dilindungi middleware `auth` + `role:admin`.

#### Role & Permission (Spatie)

| Role | Permissions |
|------|-------------|
| `super-admin` | semua |
| `admin-program` | read/write semua modul |
| `admin-dapur` | write inventaris & resep; read menu & dashboard |
| `viewer` | read-only semua |

#### Admin Panel Pages

Setiap halaman admin menggunakan layout `admin.blade.php` dengan sidebar nav.

**Admin Menu** — Livewire `MenuCrudTable`:
- Tabel dengan semua `menu_items`
- Inline edit (nama, kalori, protein, lemak, karbo, serat, deskripsi, emoji, is_active)
- Tombol Tambah (modal create)
- Tombol Hapus dengan konfirmasi Alpine.js dialog

**Admin Resep** — form lengkap create/edit resep:
- Input dinamis untuk ingredients (add/remove row)
- Input dinamis untuk steps (sortable, add/remove row)
- Simpan relasi `recipe_ingredients` & `recipe_steps`

**Admin Inventaris** — Livewire `InventarisCrudTable`:
- CRUD penuh dengan inline edit
- Tombol "Restock" → modal input jumlah tambah stok
- Export CSV button (`InventarisService::exportCsv()`)

**Admin Kontak** — tabel `contact_messages`:
- Filter by status (new/read/replied)
- Klik row → detail pesan
- Tombol "Tandai Selesai" ubah status → replied

---

## 6. Database Schema

### `menu_items`
```sql
id          BIGINT UNSIGNED PK AUTO_INCREMENT
name        VARCHAR(150) NOT NULL
category    ENUM('Menu Utama','Pelengkap') NOT NULL
calories    SMALLINT UNSIGNED NOT NULL
protein     DECIMAL(5,1) NOT NULL
fat         DECIMAL(5,1) NOT NULL
carbs       DECIMAL(5,1) NOT NULL
fiber       DECIMAL(5,1) NOT NULL
description TEXT
emoji       VARCHAR(10)
is_active   BOOLEAN DEFAULT true
created_at  TIMESTAMP
updated_at  TIMESTAMP
```

### `recipes`
```sql
id           BIGINT UNSIGNED PK AUTO_INCREMENT
name         VARCHAR(150) NOT NULL
time_minutes SMALLINT UNSIGNED NOT NULL
servings     SMALLINT UNSIGNED NOT NULL DEFAULT 50
description  TEXT
created_at   TIMESTAMP
updated_at   TIMESTAMP
```

### `recipe_ingredients`
```sql
id         BIGINT UNSIGNED PK AUTO_INCREMENT
recipe_id  BIGINT UNSIGNED FK recipes.id ON DELETE CASCADE
name       VARCHAR(100) NOT NULL
order      TINYINT UNSIGNED DEFAULT 0
```

### `recipe_steps`
```sql
id         BIGINT UNSIGNED PK AUTO_INCREMENT
recipe_id  BIGINT UNSIGNED FK recipes.id ON DELETE CASCADE
instruction TEXT NOT NULL
order      TINYINT UNSIGNED DEFAULT 0
```

### `inventory_items`
```sql
id            BIGINT UNSIGNED PK AUTO_INCREMENT
sku           VARCHAR(20) UNIQUE NOT NULL
name          VARCHAR(150) NOT NULL
category      VARCHAR(80) NOT NULL
supplier      VARCHAR(150) NOT NULL
stock         INT UNSIGNED NOT NULL DEFAULT 0
reorder_point INT UNSIGNED NOT NULL DEFAULT 0
unit_price    DECIMAL(10,2) NOT NULL
currency      CHAR(3) DEFAULT 'IDR'
status        ENUM('active','backordered','discontinued') DEFAULT 'active'
created_at    TIMESTAMP
updated_at    TIMESTAMP
INDEX (category)
INDEX (status)
```

### `contact_messages`
```sql
id           BIGINT UNSIGNED PK AUTO_INCREMENT
name         VARCHAR(100) NOT NULL
email        VARCHAR(150) NOT NULL
organization VARCHAR(150)
type         ENUM('school','supplier','other') DEFAULT 'other'
message      TEXT NOT NULL
status       ENUM('new','read','replied') DEFAULT 'new'
created_at   TIMESTAMP
updated_at   TIMESTAMP
INDEX (status)
```

### `program_stats`
```sql
id               BIGINT UNSIGNED PK AUTO_INCREMENT
recorded_date    DATE UNIQUE NOT NULL
schools          INT UNSIGNED NOT NULL DEFAULT 0
students_per_day INT UNSIGNED NOT NULL DEFAULT 0
partners         SMALLINT UNSIGNED NOT NULL DEFAULT 0
meals_served     BIGINT UNSIGNED NOT NULL DEFAULT 0
portions_today   INT UNSIGNED NOT NULL DEFAULT 0
created_at       TIMESTAMP
updated_at       TIMESTAMP
```

---

## 7. API Routes & Controllers

Semua route web ada di `routes/web.php`. Setiap modul mendaftarkan routenya sendiri:

```php
// routes/web.php
require base_path('app/Modules/Beranda/routes.php');
require base_path('app/Modules/Menu/routes.php');
require base_path('app/Modules/Resep/routes.php');
require base_path('app/Modules/Inventaris/routes.php');
require base_path('app/Modules/Dashboard/routes.php');
require base_path('app/Modules/Tentang/routes.php');
require base_path('app/Modules/Kontak/routes.php');
require base_path('app/Modules/Admin/routes.php');
```

Contoh `app/Modules/Menu/routes.php`:
```php
<?php
use App\Modules\Menu\Http\Controllers\MenuController;

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{menuItem}', [MenuController::class, 'show'])->name('menu.show');
```

### Controller Pattern

Semua controller **wajib**:
- Type-hint model via Route Model Binding
- Return `view()` dengan data minimal (delegate logika ke Service)
- Tidak boleh ada query Eloquent langsung di controller (gunakan Service)

```php
// Contoh baik
class MenuController extends Controller
{
    public function __construct(private MenuService $service) {}

    public function index()
    {
        SeoService::set('Menu & Gizi — MBG', 'Daftar menu...');
        return view('modules.menu.index', [
            'stats' => $this->service->stats(),
        ]);
    }
}
```

---

## 8. UI/UX System

### Design Tokens (CSS Custom Properties)

Definisikan di `resources/css/app.css`:

```css
:root {
  /* Colors — sesuai gradasi brand MBG */
  --primary:           27 94% 44%;   /* hijau tua */
  --primary-foreground: 0 0% 98%;
  --background:        0 0% 100%;
  --foreground:        20 14% 10%;
  --muted:             60 4.8% 95.9%;
  --muted-foreground:  25 5.3% 44.7%;
  --card:              0 0% 100%;
  --border:            20 5.9% 90%;
  --ring:              27 94% 44%;

  /* Semantic accents */
  --leaf:   120 45% 40%;   /* hijau daun */
  --tomato: 8 84% 52%;     /* merah tomat */
  --sun:    48 96% 53%;    /* kuning matahari */

  /* Gradients */
  --gradient-hero: linear-gradient(135deg, hsl(27 94% 44%), hsl(120 45% 40%));
  --gradient-warm: linear-gradient(160deg, hsl(48 96% 97%), hsl(120 45% 97%));
  --gradient-card: linear-gradient(145deg, hsl(0 0% 100%), hsl(48 96% 98%));

  /* Shadows */
  --shadow-soft:     0 2px 12px -2px rgba(0,0,0,.08);
  --shadow-elevated: 0 8px 32px -4px rgba(0,0,0,.12);
}
```

### Tailwind Config

```js
// tailwind.config.js
export default {
  content: ['./resources/**/*.blade.php', './app/Modules/**/*.php'],
  theme: {
    extend: {
      colors: {
        primary: 'hsl(var(--primary) / <alpha-value>)',
        leaf:    'hsl(var(--leaf) / <alpha-value>)',
        tomato:  'hsl(var(--tomato) / <alpha-value>)',
        sun:     'hsl(var(--sun) / <alpha-value>)',
      },
    },
  },
}
```

### Komponen UI Reusable

Buat Blade anonymous components di `resources/views/components/`:

| Komponen | Penggunaan |
|----------|------------|
| `<x-kpi-card :icon :label :value>` | Dashboard & Beranda stats |
| `<x-menu-card :item>` | Card menu dengan nutrisi pills |
| `<x-recipe-card :recipe>` | Card resep |
| `<x-inventory-badge :status>` | Badge status inventaris |
| `<x-section-heading :tag :eyebrow :title :subtitle>` | Judul section konsisten |
| `<x-cta-button :href :variant>` | Tombol CTA (variant: primary/outline) |
| `<x-info-card :icon :title>` | Card info pada halaman Tentang |

### Aturan UI yang Wajib Diikuti

1. **Grid system**: gunakan `grid` Tailwind, bukan `flex` untuk multi-kolom layout.
2. **Card style**: semua card gunakan `rounded-2xl border border-border bg-card p-6 shadow-soft`.
3. **Hover effect**: `hover:shadow-elevated transition` (bukan scale).
4. **Rounded**: gunakan `rounded-xl` untuk input/button, `rounded-2xl` untuk card besar, `rounded-full` untuk pill/badge.
5. **Typography**: heading H1 `text-4xl md:text-5xl font-bold`, section heading `text-3xl md:text-4xl font-bold`, body `text-sm text-muted-foreground`.
6. **Warna teks**: hindari warna teks hardcoded, selalu pakai token (`text-foreground`, `text-muted-foreground`, `text-primary`).
7. **Responsive**: mobile-first. Breakpoint: `sm` (640px), `md` (768px), `lg` (1024px).
8. **Max width**: `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` pada semua section.

### Animasi & Transisi Alpine.js

Gunakan `x-transition` bawaan Alpine untuk dropdown/modal:
```html
<div x-show="open"
     x-transition:enter="transition ease-out duration-150"
     x-transition:enter-start="opacity-0 translate-y-1"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-100"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-1">
```

---

## 9. Konvensi Kode

### PHP / Laravel

- **PSR-12** strict
- **Strict types**: `declare(strict_types=1);` di semua file PHP
- **Return types**: semua method public wajib punya return type
- **Docblock**: wajib pada Service method dan Model relationship
- **Naming**:
  - Model: `PascalCase` singular (`MenuItem`, tidak `MenuItems`)
  - Controller: `PascalCase` + sufiks `Controller`
  - Service: `PascalCase` + sufiks `Service`
  - Livewire: `PascalCase`, nama yang deskriptif (`MenuFilter`, bukan `Filter`)
  - View: `snake_case` sesuai route (`menu/index.blade.php`)
  - Route name: `{modul}.{action}` (`menu.index`, `menu.show`, `admin.menu.store`)

### Blade

- Jangan taruh logika PHP dalam `@php` di view — semua logika di controller/service/component
- Gunakan `{{ }}` untuk escaped output, `{!! !!}` hanya untuk HTML yang sudah trusted
- Loop dengan `@foreach` + `@empty` selalu
- Semua string user-facing dalam bahasa Indonesia

### Livewire

- Semua state `public` di Livewire `$property` wajib punya default value
- Validasi dalam `rules()` method, bukan di-inline
- Gunakan `#[Computed]` attribute untuk data computed (Livewire 3 style)
- Emitting events antar komponen: gunakan `$dispatch` (Livewire 3 style)

### Alpine.js

- Gunakan `x-data`, `x-show`, `x-bind`, `x-on` — hindari `x-html` kecuali trusted
- State lokal UI (dropdown, accordion) cukup di Alpine, tidak perlu Livewire

---

## 10. Pengujian

### Feature Tests (Pest)

Setiap modul wajib punya feature test minimal:

```
tests/Feature/
├── BerandaTest.php          # GET / returns 200, ada stat KPI
├── MenuTest.php             # GET /menu, filter kategori, show detail
├── ResepTest.php            # GET /resep, show detail
├── InventarisTest.php       # Auth required, search, sort
├── DashboardTest.php        # Auth required, KPI present
├── TentangTest.php          # GET /tentang, anchor sections
├── KontakTest.php           # GET form, POST valid, POST invalid
└── Admin/
    ├── MenuCrudTest.php
    ├── ResepCrudTest.php
    └── InventarisCrudTest.php
```

Contoh test wajib:
```php
it('shows beranda with stats', function () {
    get('/')->assertOk()->assertSee('Makan Bergizi');
});

it('requires auth for inventaris', function () {
    get('/inventaris')->assertRedirect('/login');
});

it('stores contact message', function () {
    post('/kontak', [
        'name' => 'Budi', 'email' => 'budi@test.id', 'message' => 'Saya ingin bermitra.'
    ])->assertRedirect();
    assertDatabaseHas('contact_messages', ['email' => 'budi@test.id']);
});
```

### Unit Tests

- `MenuService` — test `preview()`, `stats()`
- `InventarisService` — test `categoryDistribution()`, `exportCsv()`
- `DashboardService` — test `weeklyPortions()`, `kpiSummary()`

### Coverage Target

- Feature: minimal **80%** coverage
- Unit: minimal **90%** untuk Service classes

---

## 11. Deployment & Checklist

### Environment Variables

```env
APP_NAME="MBG Insights Hub"
APP_ENV=production
APP_URL=https://mbg.id

DB_CONNECTION=mysql
DB_DATABASE=mbg_hub

REDIS_HOST=127.0.0.1
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

MAIL_MAILER=smtp
MAIL_FROM_ADDRESS=noreply@mbg.id
MAIL_FROM_NAME="MBG Insights Hub"

MBG_ADMIN_EMAIL=admin@mbg.id
MBG_LOW_STOCK_EMAIL=dapur@mbg.id
```

### Pre-deploy Checklist

- [ ] `php artisan migrate --force`
- [ ] `php artisan db:seed --class=MenuItemSeeder`
- [ ] `php artisan db:seed --class=RecipeSeeder`
- [ ] `php artisan db:seed --class=InventorySeeder`
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] `php artisan view:cache`
- [ ] `npm run build` (Vite production build)
- [ ] `php artisan queue:restart` (setelah deploy)
- [ ] Pastikan scheduler (`* * * * * php artisan schedule:run`) terdaftar di cron

### Scheduled Commands

```php
// app/Console/Kernel.php (atau routes/console.php di L12)
Schedule::job(CheckLowStockJob::class)->hourly();
Schedule::command('mbg:update-daily-stats')->dailyAt('23:55');
```

### Cache Strategy

| Data | TTL | Driver |
|------|-----|--------|
| Stats beranda (KPI) | 1 jam | Redis |
| Menu items list | 30 menit | Redis |
| Category distribution | 6 jam | Redis |
| Weekly portions chart | 1 jam | Redis |
| Halaman tentang | 24 jam | Redis |

Invalidate cache on: setiap write operation di Admin (gunakan Observer atau `cache()->forget()` di Service).

---

## Catatan untuk AI Agent

1. **Selalu baca file ini sebelum mulai mengerjakan task apapun.**
2. Setiap modul adalah unit independen — jangan import class lintas modul secara langsung; gunakan Service atau Events.
3. Jika butuh menambah kolom DB, **selalu buat migration baru**, jangan edit migration lama.
4. Semua string yang terlihat user **dalam bahasa Indonesia**.
5. Jangan hapus atau rename route yang sudah ada — tambahkan saja yang baru.
6. Seluruh halaman publik harus bisa diakses tanpa login. Halaman `/inventaris` dan `/dashboard` memerlukan auth.
7. Gunakan `php artisan make:livewire Modules/NamaModul/NamaKomponen` untuk scaffold Livewire.
8. Untuk icons: gunakan [Lucide Blade Icons](https://github.com/mallardduck/blade-lucide-icons) (`composer require mallardduck/blade-lucide-icons`).

---

*Dokumen ini diperbarui terakhir: {{ tanggal deploy }}. Versi: 1.0.0*
