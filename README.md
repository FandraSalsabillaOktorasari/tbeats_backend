# 🩺 TBeats API Backend

> Backend REST API tangguh yang menggerakkan **TBeats** — aplikasi pemantauan kepatuhan minum obat TBC (Tuberkulosis). Dibangun menggunakan Laravel, sistem ini mengelola otentikasi multi-peran, pencatatan pasien secara hierarkis oleh perawat, serta manajemen jadwal pengobatan pasien yang aman dan presisi.

---

## ✨ Fitur yang Diimplementasi

Aplikasi ini menggunakan arsitektur **2-Role (Perawat & Pasien)** dengan logika bisnis sebagai berikut:

*   **🔒 Secure API Authentication:** Menggunakan **Laravel Sanctum** untuk pengelolaan Bearer Token yang aman untuk setiap *endpoint*.
*   **👩‍⚕️ Perawat Self-Registration:** Perawat dapat mendaftarkan akun mereka sendiri ke dalam platform tanpa intervensi admin.
*   **🤝 Hierarki Pasien (One-to-Many):** Perawat bertindak sebagai PMO (Pengawas Menelan Obat). Perawat memiliki wewenang penuh untuk mendaftarkan akun Pasien baru. Setiap pasien terikat (*bind*) pada satu perawat secara otomatis.
*   **💊 Manajemen Obat Mandiri:** Pasien memiliki kontrol penuh untuk mengatur jadwal obat mereka sendiri (termasuk takaran, jam minum harian, dan instruksi aturan makan: sebelum/sesudah/bebas).

---

## 📂 Struktur Project Utama

Meskipun ini adalah project standar Laravel, fokus logika bisnis TBeats terletak pada direktori berikut:

```text
tbeats_backend/
├── app/
│   ├── Http/Controllers/Api/
│   │   ├── AuthController.php         # Handler Login universal & Register Perawat
│   │   ├── MedicationController.php   # Handler CRUD jadwal obat (Khusus Pasien)
│   │   └── PasienController.php       # Handler pendaftaran/list pasien (Khusus Perawat)
│   └── Models/
│       ├── Medication.php             # Entitas Jadwal Obat
│       └── User.php                   # Entitas User (Menampung role Perawat & Pasien)
├── database/
│   ├── migrations/                    # Skema tabel users (role, perawat_id) & medications
│   └── seeders/
│       └── DatabaseSeeder.php         # Injector data dummy (1 Perawat, 2 Pasien, 3 Obat)
└── routes/
    └── api.php                        # Registrasi endpoints API & middleware proteksi (Sanctum)
```

---

## ⚙️ Konfigurasi & Environment Variables

Pastikan Anda memiliki database MySQL yang aktif (misal: `tbeats_db`). Salin file `.env.example` menjadi `.env` dan atur variabel kredensial database berikut:

```env
APP_NAME=TBeats
APP_ENV=local
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tbeats_db      # Sesuaikan dengan nama database Anda
DB_USERNAME=root           # Sesuaikan dengan user DB Anda
DB_PASSWORD=               # Sesuaikan dengan password DB Anda (kosongkan jika default XAMPP/Laragon)
```

---

## 🚀 Cara Menjalankan Project (Local Development)

### Persyaratan Sistem
*   PHP ^8.2
*   Composer
*   MySQL / MariaDB

### Langkah Instalasi
1. **Masuk ke direktori backend:**
   ```bash
   cd tbeats_backend
   ```
2. **Install dependensi PHP melalui Composer:**
   *(Abaikan jika Anda sudah melakukannya saat `create-project`)*
   ```bash
   composer install
   ```
3. **Persiapkan file Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Jalankan Migrasi & Seeder Database:**
   Perintah ini akan membuat struktur tabel baru beserta data dummy awal.
   ```bash
   php artisan migrate:fresh --seed
   ```
   *Catatan Seeder: Akan otomatis membuat akun Perawat (`fitri@tbeats.com` | pass: `password123`) dan Pasien (`budi@pasien.com` & `siti@pasien.com` | pass: `password123`).*

5. **Nyalakan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Server API akan berjalan di `http://127.0.0.1:8000`. 
   
   *(Untuk kebutuhan integrasi dengan emulator Android / Flutter, Anda dapat menggunakan IP `http://10.0.2.2:8000/api` pada Frontend Anda).*

---
*Developed for TBeats Application.*
