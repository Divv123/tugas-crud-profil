# Profil Personil + CRUD (HTML, CSS, JS, PHP, MySQLi) — tanpa XAMPP

## Struktur
| File | Fungsi |
|---|---|
| `index.html` + `style.css` | Web profil responsive (1 HTML + 1 CSS), isi diambil dari database lewat `api.php` |
| `koneksi.php` | Hanya koneksi ke MySQL |
| `adminBiodata.php`, `adminPendidikan.php`, `adminPengalaman.php`, `adminKeahlian.php`, `adminPublikasi.php`, `adminHobi.php`, `adminSosmed.php` | CRUD all-in-one per tabel |
| `api.php` | Menyediakan data (JSON) untuk index.html |
| `database/profil_db.sql` | Struktur tabel + data contoh |

## Cara menjalankan (hanya VS Code)
1. **Install PHP** (zip dari windows.php.net, ekstrak ke `C:\php`, tambahkan ke PATH). Di `php.ini` aktifkan `extension=mysqli`. Cek: `php -v` dan `php -m` (harus ada `mysqli`).
2. **Siapkan MySQL/MariaDB tanpa XAMPP** (pilih salah satu):
   - **Docker:** `docker run -d --name mysql-profil -p 3306:3306 -e MYSQL_ALLOW_EMPTY_PASSWORD=yes mysql:8`
   - **Install MySQL Community Server / MariaDB** biasa.
3. **Import database:**
   - Docker: `docker exec -i mysql-profil mysql -uroot < database/profil_db.sql`
   - Install biasa: `mysql -uroot -p < database/profil_db.sql`
4. **Jalankan server di VS Code:** buka folder proyek → `Ctrl+Shift+B` (task "Jalankan server PHP") atau di terminal: `php -S localhost:8000`
5. Buka `http://localhost:8000/index.html` dan `http://localhost:8000/adminBiodata.php`

Kalau user/password MySQL berbeda, ubah di `koneksi.php` atau set env `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_HOST`.

## GitHub
```
git init
git add .
git commit -m "Tugas CRUD profil"
git remote add origin <url-repo-kelompok>
git push -u origin main
```
