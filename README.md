# A3 Meuble — Web Furniture Laravel

Website katalog furniture dengan Laravel 10. Menampilkan produk ke publik dan panel admin untuk mengelola kategori serta produk.

## Fitur

- Halaman beranda dengan produk unggulan
- Katalog produk dengan filter kategori dan pencarian
- Halaman detail produk + keranjang belanja
- Checkout & **payment gateway Midtrans** (Snap: bank, e-wallet, QRIS, kartu)
- Transfer bank manual (fallback)
- Panel admin: dashboard, CRUD kategori/produk, kelola pesanan
- Login admin (URL tersembunyi dari halaman publik)

## Persyaratan

- PHP 8.1+
- Composer
- MySQL (Laragon)
- Extension PHP: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML

## Instalasi (Laragon)

1. Buat database MySQL bernama `webkelompok` (phpMyAdmin atau HeidiSQL).
2. Pastikan file `.env` sudah benar:
   ```
   DB_DATABASE=webkelompok
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan perintah di folder proyek:

```bash
composer install
php artisan migrate --seed
php artisan storage:link
```

4. Jalankan website (pilih salah satu):

| Cara | URL |
|------|-----|
| **Paling mudah** — double-click `start-server.bat` | http://127.0.0.1:8000 |
| Via Laragon Apache (tanpa setup domain) | http://127.0.0.1/webkelompok/public/ |
| Domain `webkelompok.test` | Jalankan `setup-hosts.bat` **sebagai Administrator**, restart Apache di Laragon, lalu buka http://webkelompok.test |

> **Penting:** Jangan buka `http://localhost/webkelompok` saja (tanpa `/public/`) — itu akan error. Gunakan salah satu URL di atas.

## Payment Gateway (Midtrans)

1. Daftar di [Midtrans Sandbox](https://dashboard.sandbox.midtrans.com/)
2. Salin **Server Key** dan **Client Key** ke file `.env`:

```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxx
MIDTRANS_IS_PRODUCTION=false
SHIPPING_COST=25000

BANK_NAME=BCA
BANK_ACCOUNT=1234567890
BANK_HOLDER=A3 Meuble
```

3. Di dashboard Midtrans, set **Payment Notification URL** ke:
   `http://webkelompok.test/pembayaran/midtrans/notification`
   (sesuaikan dengan URL situs Anda)

### Mode simulasi (langsung bisa bayar tanpa API key)

Dengan `MIDTRANS_SIMULATION=true` (default di local jika key kosong):

1. Checkout → pilih **Payment Gateway (Midtrans)**
2. Klik **Simulasikan Pembayaran Berhasil**
3. Pesanan status **Lunas** — cek di Admin → Pesanan

### Midtrans Sandbox (pembayaran asli)

1. Isi API key di `.env`, set `MIDTRANS_SIMULATION=false`
2. Jalankan `php artisan midtrans:test` untuk cek koneksi
3. Saat popup Midtrans, gunakan kartu uji: `4811 1111 1111 1114`, CVV `123`, OTP `112233`
4. Setelah bayar, status otomatis disinkronkan (tanpa webhook di localhost)

Tanpa kunci Midtrans, checkout tetap berjalan dengan **simulasi** atau **transfer bank manual**.

## Akun Admin

| Email | Password |
|-------|----------|
| admin@furnishop.test | password |

## Struktur URL

| URL | Keterangan |
|-----|------------|
| `/` | Beranda |
| `/produk` | Katalog |
| `/produk/{slug}` | Detail produk |
| `/keranjang` | Keranjang belanja |
| `/checkout` | Checkout |
| `/login` | Login admin (akses langsung) |
| `/admin` | Dashboard admin |
| `/admin/orders` | Kelola pesanan |

## Perintah Berguna

```bash
php artisan serve          # Development server
php artisan migrate:fresh --seed   # Reset database + data contoh
```
