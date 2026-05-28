# Portfolio Website

Website portfolio ini dibangun menggunakan **Laravel 13** dan **Tailwind CSS**, dengan sistem templating **Blade**.

## Fitur Utama

- **Modern UI**: Desain minimalis dan premium menggunakan Tailwind CSS.
- **Dynamic Content**: Data profil, pengalaman, pendidikan, dan proyek dikelola melalui Filament Admin.
- **SEO Optimized**: Struktur HTML semantik dengan dukungan sitemap otomatis.
- **Fast Performance**: Templating Blade yang ringan dan aset yang dioptimalkan dengan Vite.

## Struktur Proyek

- **`resources/views`**: Template Blade untuk frontend.
- **`resources/css/app.css`**: Konfigurasi styling utama dengan Tailwind CSS.
- **`app/Filament`**: Konfigurasi admin panel untuk manajemen konten.

## Pengembangan

1. Install dependensi:
   ```bash
   composer install
   npm install
   ```
2. Jalankan server pengembangan:
   ```bash
   php artisan serve
   npm run dev
   ```
3. Bangun aset produksi:
   ```bash
   npm run build
   ```