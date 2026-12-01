# Pathnity (Connect-11) — Job Portal & Recruitment Platform

Platform portal lowongan kerja dan rekrutmen berbasis **Laravel 11** dengan arsitektur **multi-guard authentication** untuk **Job Seeker**, **Organizer (Perusahaan)**, dan **Admin**.

> **Peran Saya:** Backend Developer & Full-Stack Polish (merancang arsitektur multi-guard, skema database & relasi, REST/web endpoints, OAuth, notifikasi, laporan PDF, serta pengujian otomatis Pest PHP).

---

## Fitur Utama

- **Multi-Guard Authentication & OAuth**
  - Pemisahan guard untuk Guest, Job Seeker (`auth:web`), Organizer (`auth:organizer`), dan Admin (`admin`).
  - Login sosial menggunakan **Google & Facebook OAuth** (`laravel/socialite`).
- **Job Seeker**
  - Pencarian & filter lowongan kerja, detail lowongan, dan pengajuan lamaran (`applications` dengan validasi duplikasi).
  - Pelacakan progres lamaran (`/careers`, `/career/{application}`).
  - Manajemen profil lengkap: pengalaman kerja (`experiences`), pendidikan (`educations`), keahlian (`skills`), serta profil publik (`/profile/{id}`).
- **Organizer (Perusahaan)**
  - Manajemen lowongan kerja (CRUD & toggle status aktif/nonaktif).
  - Peninjauan pelamar, penjadwalan interview, penerimaan/penolakan pelamar, serta manajemen daftar pekerja aktif.
- **Admin Dashboard (`/dashboard`)**
  - CRUD Users, Organizers, Vacancies, Categories, Types, dan Blogs (`eloquent-sluggable`).
  - Ekspor laporan data organizer ke **PDF** (`barryvdh/laravel-dompdf`).
- **Sistem Pendukung**
  - **Polymorphic Notifications** (`/notifications`) untuk Job Seeker & Organizer.
  - **Locations API** (`/api/locations`) dengan caching untuk autocomplete provinsi, kota/kabupaten, dan kecamatan.
  - **Automated Feature & Unit Tests** menggunakan **Pest PHP** (11 tests, 128 assertions).

---

## Tech Stack

- **Backend:** PHP `^8.2`, Laravel `^11.31`
- **Packages:** `laravel/socialite`, `barryvdh/laravel-dompdf`, `cviebrock/eloquent-sluggable`
- **Frontend:** Blade Templates, Tailwind CSS, Vite
- **Testing:** Pest PHP `^3.6`

---

## Menjalankan Secara Lokal

1. **Install dependencies:**
   ```bash
   composer install
   npm install
   ```
2. **Konfigurasi environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_*`) dan kredensial OAuth (`GOOGLE_*`, `FACEBOOK_*`) pada `.env` bila diperlukan.
3. **Migrasi & seed database:**
   ```bash
   php artisan migrate --seed
   ```
4. **Jalankan server:**
   ```bash
   php artisan serve
   npm run dev
   ```
   Akses aplikasi di `http://localhost:8000`.

5. **Jalankan test:**
   ```bash
   php artisan test
   ```

---

## Dokumentasi API & Backend

- Arsitektur guard, skema database, dan daftar lengkap route/endpoint tersedia di [docs/BACKEND.md](docs/BACKEND.md).
- Koleksi endpoint siap import tersedia di [docs/postman_collection.json](docs/postman_collection.json).
