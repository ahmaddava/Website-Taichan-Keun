# Taichan Keun 🍢

Website pemesanan sate taichan (full-stack) yang dibuat simpel tapi tetep kelihatan premium. Fokusnya di kemudahan user buat pesen dan admin buat kelola transaksi.

### Tech Stack
*   **Framework**: Laravel (Backend)
*   **Styling**: Tailwind CSS v4 (Modern & fast)
*   **Database**: MySQL
*   **Build Tool**: Vite

### Fitur Utama
*   **Menu Dinamis**: Kategorisasiy menu sate, mie, dan paket.
*   **Admin Dashboard**: Kelola menu, kategori, pesanan, sampai laporan harian.
*   **Setting Kontak**: No. WA dan IG bisa diubah langsung dari panel admin (sudah dinamis).
*   **Metode Pembayaran**: Support Bank Transfer & E-Wallet dengan instruksi otomatis ke pembeli.

---

### Cara Install di Lokal (Laragon/XAMPP)

1.  **Clone repo ini** ke folder `www` atau `htdocs` kamu.
2.  **Install dependencies**:
    ```bash
    composer install
    npm install
    ```
3.  **Setup .env**: 
    Copy file `.env.example` jadi `.env`, lalu sesuaikan database-nya (default: `taichan_keun`).
4.  **Migrasi & Seed**:
    ```bash
    php artisan key:generate
    php artisan migrate --seed
    ```
5.  **Jalankan aplikasi**:
    ```bash
    php artisan serve
    npm run dev
    ```

---

### Akun Admin (Default)
Buat login ke dashboard:
*   **URL**: `/login`
*   **Email**: `admin@taichankeun.com`
*   **Password**: `password`

---

### Catatan
*   Kalau mau build CSS buat production, jalankan `npm run build`.
*   Semua aset logo & sate ada di folder `public/images`.

*Dibuat dengan ❤️ buat pecinta sate taichan.*
