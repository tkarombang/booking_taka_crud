# Aplikasi Web Booking Sederhana

Aplikasi ini adalah sebuah platform web sederhana untuk **booking online**, dikembangkan menggunakan **Laravel 12** dengan konsep **CRUD (Create, Read, Update, Delete)** dan arsitektur **MVC (Model-View-Controller)**.

---

## 🚀 Fitur Utama

-   **CRUD Booking:** Pengguna dapat membuat, melihat, memperbarui, dan menghapus data booking.
-   **Validasi Data:** Formulir dilengkapi dengan validasi untuk memastikan data yang diinput valid dan konsisten.
-   **Tampilan Responsif:** Antarmuka aplikasi dibuat responsif sehingga dapat diakses dengan baik di berbagai perangkat.

---

## 🛠️ Teknologi yang Digunakan

| Teknologi       | Keterangan                                  | Ikon                                                                                                                                                                                            |
|-----------------|---------------------------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **LARAVEL 12** | PHP Framework untuk pengembangan backend.   | ![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)                                                                                   |
| **LARAGON** | Lingkungan pengembangan lokal (WAMP/LAMP). | ![Laragon](https://img.shields.io/badge/Laragon-19962D?style=for-the-badge&logo=laragon&logoColor=white)                                                                                     |
| **MYSQL** | Sistem manajemen database relasional.       | ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)                                                                                           |
| **NGINX** | Web server yang efisien.                    | ![Nginx](https://img.shields.io/badge/Nginx-009639?style=for-the-badge&logo=nginx&logoColor=white)                                                                                           |
| **PHP 8** | Bahasa pemrograman untuk sisi server.       | ![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)                                                                                                 |
| **TAILWINDCSS** | Framework CSS untuk styling antarmuka.      | ![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)                                                                    |
| **ALPINJS** | JavaScript Framework yang ringan dan reaktif. | ![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)                                                                               |

---

## 📂 Struktur Folder

Berikut adalah penjelasan singkat mengenai struktur folder utama yang relevan dalam aplikasi ini, sesuai dengan konsep MVC yang diimplementasikan:
```
├── app/
│   ├── Http/
│   │   ├── Controllers/    # Berisi semua file Controller yang mengelola logika aplikasi.
│   │   │   └── BookingController.php
│   │   └── Middleware/
│   │       └── ...
│   ├── Models/             # Berisi file Model yang berinteraksi langsung dengan database.
│   │   └── Booking.php
│   └── Providers/
│       └── ...
├── public/                 # Folder publik yang dapat diakses oleh browser.
│   ├── css/
│   └── js/
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/              # Berisi file-file View (Blade) yang menampilkan antarmuka.
│       ├── bookings/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       └── layouts/
│           └── app.blade.php
├── routes/                 # Berisi definisi rute aplikasi.
│   └── web.php
├── storage/
│   └── ...
├── vendor/                 # Berisi library-library yang diinstal oleh Composer.
└── .env                    # File konfigurasi lingkungan.
```

---

## 🔧 Panduan Instalasi

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi secara lokal:

1.  **Clone repositori:**
    ```bash
    git clone [https://github.com/tkarombang/booking_taka_crud](https://github.com/USERNAME/NAMA_REPO.git)
    cd NAMA_REPO
    ```

2.  **Konfigurasi & Instalasi Laragon:**
    -   Pastikan Laragon sudah terinstal dan berjalan.
    -   Tambahkan `NAMA_REPO.test` ke Laragon.
    -   Buka Laragon Jalankan - Klik Kanan - Qiuck App - Laravel

3.  **Instalasi Laravel:**
    -   Buka Laragon Jalankan 
    -   Klik Kanan 
    -   Qiuck App - Laravel


4.  **Konfigurasi `.env`:**
    -   Salin file `.env.example` ke `.env`.
    -   Sesuaikan konfigurasi database di file `.env`.
    ```bash
    DB_DATABASE=nama_database_anda
    DB_USERNAME=user_mysql_anda
    DB_PASSWORD=kosongkan_saja_dulu
    ```

5.  **Jalankan Migrasi Database:**
    ```bash
    php artisan migrate
    ```

6.  **Jalankan aplikasi:**
    -   Akses aplikasi melalui `http://NAMA_REPO.test` di browser Anda.

---

## 🤝 Kontribusi

Kontribusi terhadap proyek ini sangat dipersilakan! Silakan buka *pull request* atau *issue* jika Anda menemukan bug atau memiliki ide fitur baru.

---
