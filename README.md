# CI4_Project_IPUL

Proyek CodeIgniter 4 + template admin AdminLTE v4 (Bootstrap 5), tema ungu.

## Menjalankan
1. Jalankan MySQL (XAMPP), buka phpMyAdmin, import `sql/db_ci4_ipul.sql`.
2. `php spark serve` lalu buka http://localhost:8080
   atau di XAMPP: `http://localhost/CI4_Project_IPUL/public/`

## Struktur
- `app/Views/layout/` : header, sidebar, topbar, footer, main
- `app/Views/dashboard/index.php`, `app/Views/profil/index.php` : extend `layout/main`
- `app/Config/Routes.php` : `/` -> Dashboard, `/profil` -> Profil (tanpa index.php)
- `app/Models/MahasiswaModel.php` : ambil data dari database
- `public/assets/` : css, js, img, vendor
