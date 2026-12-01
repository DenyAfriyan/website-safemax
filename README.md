# Safemax Indonesia

Website profil PT Safemax Indonesia, dibangun dengan Laravel, Blade, Tailwind CSS, dan Flowbite. Teks situs tersedia dalam bahasa Indonesia dan Inggris.

## Pengembangan lokal

Jalankan dari direktori proyek di PowerShell. Siapkan PHP, Composer, serta Node.js dan npm sesuai versi yang didukung dependensi proyek.

```powershell
composer install
if (!(Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate
npm.cmd ci
```

Jalankan `php artisan serve` dan `npm.cmd run dev` di terminal terpisah. Buka alamat yang ditampilkan oleh Artisan.

Gunakan `php artisan test` untuk menjalankan tes dan `npm.cmd run build` untuk membuat aset produksi.

## Struktur konten

- `resources/views` berisi halaman dan komponen Blade.
- `lang/id` dan `lang/en` berisi teks situs.
- `config/safemax.php` dan `config/service-details.php` berisi katalog dan konfigurasi aset.

Laravel menggunakan [lisensi MIT](https://opensource.org/licenses/MIT).
