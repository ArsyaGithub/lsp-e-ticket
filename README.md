# LSP E-Ticket

Aplikasi E-Ticketing berbasis web yang dibangun menggunakan **Laravel 13**. Aplikasi ini dirancang untuk memudahkan proses pemesanan tiket dengan fitur manajemen jadwal, pemesanan (booking), dan konfirmasi pembayaran. Sistem ini mendukung dua jenis pengguna: **User** (pelanggan) dan **Admin** (pengelola).

## Fitur Utama

### 👤 Pengguna (User)
*   **Autentikasi:** Mendaftar (Register) dan Masuk (Login) ke dalam sistem.
*   **Dashboard:** Halaman utama pengguna setelah login.
*   **Pemesanan Tiket:** Melihat jadwal yang tersedia dan melakukan pemesanan (booking).
*   **Konfirmasi Pembayaran:** Mengunggah bukti pembayaran untuk pemesanan yang telah dilakukan.
*   **Riwayat Pemesanan:** Melihat status dan riwayat tiket yang sudah dipesan.

### 🛡️ Administrator (Admin)
*   **Manajemen Jadwal:** Menambahkan (Create), mengedit (Update), menghapus (Delete), dan melihat (Read) jadwal tiket.
*   **Manajemen Pemesanan:** Melihat seluruh data pemesanan tiket dari pengguna.
*   **Verifikasi Transaksi:** Menyetujui (Approve) atau menolak (Reject) bukti pembayaran yang diunggah oleh pengguna.

## Struktur Database & Model

Aplikasi ini menggunakan beberapa entitas utama:
1.  **User:** Data pengguna aplikasi (termasuk peran/role admin dan user).
2.  **Schedule:** Data jadwal (keberangkatan, harga, ketersediaan, dll).
3.  **Booking:** Data pemesanan tiket yang terhubung antara pengguna dan jadwal.
4.  **Transaction:** Data pembayaran yang terkait dengan pemesanan tiket.

## Persyaratan Sistem (Requirements)

Sebelum menjalankan aplikasi, pastikan sistem Anda memenuhi persyaratan berikut:
*   PHP ^8.3
*   Composer
*   Node.js & NPM
*   Database server (MySQL, PostgreSQL, atau SQLite)

## Cara Instalasi & Menjalankan Aplikasi

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi secara lokal:

1.  **Clone repositori ini:**
    ```bash
    git clone <repository_url>
    cd lsp-e-ticket
    ```

2.  **Install dependensi PHP via Composer:**
    ```bash
    composer install
    ```

3.  **Install dependensi Node.js via NPM:**
    ```bash
    npm install
    # kemudian jalankan build frontend
    npm run build
    ```
    *(Atau gunakan perintah otomatis dari composer: `composer run setup`)*

4.  **Siapkan file Environment:**
    Duplikat file `.env.example` menjadi `.env`.
    ```bash
    cp .env.example .env
    ```
    Buka file `.env` dan atur konfigurasi database sesuai dengan lingkungan lokal Anda:
    ```env
    DB_CONNECTION=mysql (atau sqlite, dll)
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=nama_database_anda
    DB_USERNAME=root
    DB_PASSWORD=
    ```

5.  **Generate Application Key CLI:**
    ```bash
    php artisan key:generate
    ```

6.  **Jalankan Migrasi Database:**
    ```bash
    php artisan migrate
    ```

7.  **Jalankan Development Server:**
    Untuk menjalankan server Laravel dan Vite secara bersamaan dalam mode pengembangan, Anda bisa menggunakan perintah bawaan Laravel (via concurrently) jika didukung, atau jalankan terpisah:
    ```bash
    # Terminal 1 (Backend)
    php artisan serve

    # Terminal 2 (Frontend HMR)
    npm run dev
    ```

Aplikasi kini dapat diakses di `http://127.0.0.1:8000`.

## Teknologi yang Digunakan
*   **Framework:** Laravel v13
*   **Frontend Tools:** Vite
*   **Bahasa Pemrograman:** PHP 8.3 & JavaScript.
*   **Manajemen Paket:** Composer & NPM.

## Lisensi
Laravel framework bersifat open-sourced web framework dengan lisensi [MIT license](https://opensource.org/licenses/MIT).
