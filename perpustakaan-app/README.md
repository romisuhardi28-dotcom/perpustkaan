# Sistem Perpustakaan (PHP + SQLite)

Catatan: Stack dipilih **PHP + SQLite** (lebih mudah & konsisten untuk tugas denda).

## Fitur
- Login
- Daftar buku
- Peminjaman
- Pengembalian + denda keterlambatan

## Jalankan
1. Pastikan PHP terinstall.
2. Jalankan dengan built-in server:
   ```bash
   php -S localhost:8000
   ```
3. Buka di browser: `http://localhost:8000`

## File utama
- `public/index.php`
- `public/login.php`
- `public/dashboard.php`
- `src/Database.php`
- `src/Auth.php`
- `src/LibraryService.php`
- `src/Middleware.php`

