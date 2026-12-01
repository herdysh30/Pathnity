# Dokumentasi Backend — Connect-11

Dokumentasi ini menjelaskan arsitektur backend, skema database, autentikasi, daftar endpoint/route, serta panduan penggunaan Postman Collection untuk proyek **Connect-11** (Laravel 11).

---

## 1. Tech Stack

- **Framework**: Laravel `^11.31` (PHP `^8.2`)
- **Packages Utama**:
  - `laravel/socialite` (`^5.16`) — OAuth login (Google & Facebook)
  - `barryvdh/laravel-dompdf` (`^3.0`) — Generate laporan PDF
  - `cviebrock/eloquent-sluggable` (`^11.0`) — Auto-generate slug (Blog)
- **Testing**: Pest PHP (`^3.6`)

---

## 2. Setup & Menjalankan Backend

1. **Install dependencies**:
   ```bash
   composer install
   ```
2. **Konfigurasi environment**:
   - Salin `.env.example` menjadi `.env` (jika belum ada) dan sesuaikan koneksi database (`DB_*`) serta kredensial OAuth (`GOOGLE_*`, `FACEBOOK_*`) jika digunakan.
   - Generate application key:
     ```bash
     php artisan key:generate
     ```
3. **Migrasi & Seeding Database**:
   ```bash
   php artisan migrate
   ```
4. **Menjalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Secara default server berjalan di `http://localhost:8000` (atau gunakan `composer run dev` untuk menjalankan server, queue, pail, dan vite sekaligus).

---

## 3. Arsitektur & Autentikasi (Multi-Guard)

Aplikasi ini menggunakan **Session/Cookie-based Authentication** dengan pembagian guard/middleware sebagai berikut:

| Role | Guard / Middleware | Keterangan |
| :--- | :--- | :--- |
| **Guest** | `guest:web`, `guest:organizer` | Halaman login, register user/organizer, dan OAuth callback |
| **User (Job Seeker)** | `auth:web` | Melamar lowongan, mengelola profil (pengalaman, pendidikan, skill), melihat status lamaran |
| **Organizer (Perusahaan)** | `auth:organizer` | Mengelola lowongan (`vacancies`), melihat pelamar, menjadwalkan interview, menerima/menolak pelamar, mengelola pekerja |
| **Admin** | `admin` | Prefix `/dashboard`. Mengelola CRUD Users, Organizers (+ PDF report), Vacancies, Categories, Types, dan Blogs |
| **Shared Auth** | `auth:web,organizer` | Logout dan manajemen notifikasi (`/notifications`) |

> **Catatan CSRF**: Semua request `POST`, `PUT`, dan `DELETE` pada route web memerlukan CSRF token (`X-CSRF-TOKEN` atau `_token`).

---

## 4. Skema Database & Relasi Model

Tabel-tabel utama yang didefinisikan di `database/migrations/`:

- **`users`**: Data pencari kerja & admin (`first_name`, `last_name`, `username`, `email`, `password`, `gender`, `phone_number`, `birth_date`, `address`, `headline`, `auth_provider`, `auth_provider_id`, `avatar`, `cover_image`, `role`).
- **`organizers`**: Data perusahaan/penyelenggara lowongan.
- **`vacancies`**: Lowongan pekerjaan, berelasi dengan `organizers` (`organizer_id`), `categories`, dan `types`.
- **`applications`**: Lamaran kerja (`user_id`, `vacancy_id`, `cover_letter`, `resume`, `status`, `interview_message`, `accept_message`), dengan constraint unik `(user_id, vacancy_id)`.
- **`experiences`**: Riwayat pengalaman kerja milik `users` (`user_id`, `title`, `company`, `location`, `start_date`, `end_date`, `is_current`, `description`).
- **`educations`**: Riwayat pendidikan milik `users` (`user_id`, `institution`, `degree`, `field_of_study`, `start_year`, `end_year`, `description`).
- **`skills`**: Keahlian milik `users` (`user_id`, `name`, `level`).
- **`categories`** & **`types`**: Kategori dan tipe lowongan pekerjaan.
- **`blogs`**: Artikel/blog dengan slug otomatis.
- **`notifications`**: Notifikasi polymorphic (`notifiable`, `type`, `data`, `read_at`).

---

## 5. Ringkasan Routes & Endpoints

Semua route didefinisikan di `routes/web.php`:

1. **Public & Search**:
   - `GET /` — Halaman utama (`HomeController@index`)
   - `GET /search`, `GET /search/vacancies` — Pencarian lowongan (`SearchController@index`)
   - `GET /search/vacancies/{id}` — Detail lowongan (`SearchController@vacancyDetails`)
   - `GET /blogs`, `GET /blog/{blog}` — Daftar & detail blog (`BlogController`)
   - `GET /profile/{id}` — Profil publik user (`UserController@ProfileUser`)
2. **Locations API (`/api/locations`)**:
   - `GET /provinces`, `GET /cities`, `GET /districts`, `GET /name`, `GET /search` (`LocationController`)
3. **Auth & Guest**:
   - `POST /login` (`LoginController@authenticate`)
   - `POST /register`, `POST /register-organizer` (`RegisterController`)
   - `GET /redirect/{provider}`, `GET /{provider}/callback` (`SocialiteController`, provider: `google` / `facebook`)
   - `POST /logout` (`LoginController@logout`)
4. **Notifications (`/notifications`)**:
   - `GET /`, `POST /read-all`, `POST /{id}/read`, `DELETE /{id}` (`NotificationController`)
5. **User (`auth:web`)**:
   - `PUT /register-complete`, `PUT /edit-setting`, `PUT /change-password` (`UserController`)
   - `POST /vacancies/{vacancy}/apply` (`VacanciesController@apply`)
   - `GET /careers`, `GET /career/{application}` (`CareerController`)
   - `POST/PUT/DELETE /profile/items/*` (`ProfileItemController` — header, experiences, educations, skills)
6. **Organizer (`auth:organizer`)**:
   - `GET /dashorg`, `/dashorg/workers`, `/dashorg/active-vacancies`, `/dashorg/waiting`, `/dashorg/see-applicants/{vacancy}`, `PUT /dashorg/workers/{application}/fire` (`DashOrgController`)
   - `POST /vacancies`, `PUT /vacancies/{vacancy}`, `DELETE /vacancies/{vacancy}`, `POST /vacancies/{vacancy}/toggle-status` (`VacanciesController`)
   - `GET /applicants/profile/{id}`, `PUT /applicant/{application}/status/{status}`, `POST /applicants/{application}/interview`, `POST /applicants/{application}/accept` (`ApplicantController`)
   - `PUT /edit-organizer`, `PUT /change-password-org` (`OrganizerController`)
7. **Admin (`/dashboard`, middleware `admin`)**:
   - Users CRUD (`/users*`), Organizers CRUD + `/pdf-report`, Vacancies CRUD, Categories CRUD, Types CRUD, Blogs CRUD (`AdminController`, `CategoryController`, `TypeController`, `BlogController`, `OrganizerController`).

---

## 6. Menggunakan Postman Collection

File Postman Collection sudah tersedia di `docs/postman_collection.json`.

### Cara Import ke Postman:
1. Buka aplikasi **Postman**.
2. Klik tombol **Import** di pojok kiri atas.
3. Pilih file `docs/postman_collection.json`.
4. Setelah ter-import, buka tab **Variables** pada collection **Connect-11 Backend API & Routes**:
   - Pastikan `base_url` sesuai dengan server lokal Anda (default: `http://localhost:8000`).
   - Untuk endpoint `POST`/`PUT`/`DELETE` yang menggunakan session web, jalankan request `GET` terlebih dahulu untuk mendapatkan cookie session dan isi variable `csrf_token` jika diperlukan.
