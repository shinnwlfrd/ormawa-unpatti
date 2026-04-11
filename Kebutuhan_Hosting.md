# Kebutuhan Resource Hosting untuk Aplikasi Organisasi Mahasiswa

Dokumen ini berisi spesifikasi kebutuhan resource dan perangkat lunak untuk meng-hosting aplikasi web **Organisasi Mahasiswa Unpatti** yang dibangun menggunakan **Laravel 12**.

## 1. Spesifikasi Server (Hardware)

Berikut adalah rekomendasi spesifikasi server (VPS / Dedicated Server / Cloud Hosting) untuk menjalankan aplikasi ini dengan lancar:

### Rekomendasi Minimum
*   **CPU:** 1 Core (1 GHz atau lebih tinggi)
*   **RAM:** 1 GB (minimum absolut) - *Biasanya diperlukan swap memory jika menggunakan RAM 1GB saat build/composer install.*
*   **Storage (Disk):** 10 GB SSD / NVMe
*   **Bandwidth:** 1 TB/bulan atau Unlimited

### Rekomendasi Ideal (Untuk Production & Performa Optimal)
*   **CPU:** 2 Core atau lebih tinggi (e.g., vCPU di Cloud Provider)
*   **RAM:** 2 GB - 4 GB atau lebih tinggi (Diperlukan untuk mempercepat proses database dan caching Livewire/Volt)
*   **Storage (Disk):** 20 GB - 50 GB SSD / NVMe (Menyesuaikan dengan seberapa banyak dokumen/foto yang akan diunggah oleh mahasiswa)
*   **Bandwidth:** Unlimited

## 2. Kebutuhan Perangkat Lunak (Software Server)

Aplikasi ini menggunakan **PHP 8.2+** dan **Laravel 12**. Lingkungan server harus mendukung requirements framework tersebut.

*   **Sistem Operasi:** Linux (Sangat direkomendasikan: Ubuntu 22.04 LTS atau 24.04 LTS, Debian, atau CentOS/AlmaLinux)
*   **Web Server:** Nginx (Direkomendasikan) atau Apache
*   **Database:**
    *   MySQL versi 8.0+ atau MariaDB versi 10.3+ (Aplikasi dikonfigurasi menggunakan MySQL secara default)
*   **PHP:**
    *   **Versi Minimal: PHP 8.2.0** atau yang lebih baru (Disarankan PHP 8.2 atau 8.3)
    *   **Ekstensi PHP yang Wajib Diaktifkan:**
        *   Ctype
        *   cURL
        *   DOM
        *   Fileinfo
        *   Filter
        *   Hash
        *   Mbstring
        *   OpenSSL
        *   PCRE
        *   PDO
        *   PDO_MySQL (untuk koneksi database)
        *   Session
        *   Tokenizer
        *   XML
*   **Node.js & NPM:** (Dibutuhkan jika build aset Vite (`npm run build`) dilakukan di server. Disarankan Node.js versi 18.x atau 20.x ke atas)
*   **Composer:** Versi 2.x (Untuk manajemen dependensi PHP)

## 3. Konfigurasi Tambahan (Opsional namun sangat direkomendasikan)

*   **Supervisor / Systemd:** Karena aplikasi ini menggunakan sistem Queue (Antrean) berbasis database (seperti di `.env` dengan `QUEUE_CONNECTION=database`), Anda akan memerlukan **Supervisor** untuk menjaga proses antrean (`php artisan queue:work`) berjalan terus menerus di latar belakang (background process).
*   **Sertifikat SSL (HTTPS):** Wajib menggunakan sertifikat SSL (misalnya dari Let's Encrypt / Certbot) untuk mengamankan data pengguna (terutama karena menggunakan login SSO).
*   **Redis (Opsional):** Jika traffic mulai tinggi, konfigurasi Cache dan Session bisa diubah dari `database` ke `redis` untuk performa yang jauh lebih cepat.

## 4. Rangkuman Kebutuhan Akses

Untuk melakukan instalasi dan pemeliharaan, diperlukan:
*   Akses **SSH** dengan *privilege* `root` atau `sudoer`.
*   Akses ke panel domain untuk mengatur DNS (membuat A Record yang mengarah ke IP Server).
*   Akses ke pihak yang mengelola SSO Unpatti (untuk mendaftarkan *Redirect URI* server produksi).
