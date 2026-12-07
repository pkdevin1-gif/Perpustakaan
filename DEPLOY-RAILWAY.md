# ============================================
# PANDUAN DEPLOY FINAL PROJECT KE RAILWAY
# ============================================
# Project : Perpustakaan (CRUD Data Buku)
# Stack   : Laravel 12 + TailwindCSS CDN + MySQL
# Lokasi  : C:\laragon\www\Perpustakaan
# ============================================


## STATUS SAAT INI

Semua sudah jalan di lokal dan SUDAH DITES:

| Fitur | Status |
|---|---|
| Read (daftar buku + @empty) | OK - terbukti |
| Create (form + validasi + @csrf) | OK - terbukti |
| Update (form terisi + @method PUT + unique $id) | OK - terbukti |
| Delete (@method DELETE + konfirmasi) | OK - terbukti |
| Validasi bahasa Indonesia | OK - terbukti |
| Flash message | OK - terbukti |
| TailwindCSS CDN | OK - terbukti |


## LANGKAH 1 - BUAT REPO GITHUB

1. Buka https://github.com/new
2. Repository name: `Perpustakaan`
3. Pilih **Public** (supaya Railway gratis bisa akses)
4. JANGAN centang "Add a README file"
5. Klik **Create repository**
6. Copy URL yang muncul, contoh:
   `https://github.com/USERNAME/Perpustakaan.git`


## LANGKAH 2 - PUSH PROJECT DARI LARAGON

Buka **Terminal Laragon** (bukan CMD biasa), lalu jalankan:

```bash
cd C:\laragon\www\Perpustakaan

git init
git add .
git commit -m "Final Project CRUD Data Buku Perpustakaan"
git branch -M main
git remote add origin https://github.com/USERNAME/Perpustakaan.git
git push -u origin main
```

Ganti `USERNAME` dengan username GitHub Anda.

Kalau diminta login, masukkan username + **Personal Access Token**
(bukan password). Buat token di:
https://github.com/settings/tokens/new
centang scope **repo**, lalu copy token-nya.

Cek berhasil: refresh halaman repo GitHub, semua file harus muncul.


## LANGKAH 3 - BUAT PROJECT DI RAILWAY

1. Buka https://railway.app
2. Login pakai **GitHub**
3. Klik **New Project**
4. Pilih **Deploy from GitHub repo**
5. Kalau repo `Perpustakaan` tidak muncul, klik **Configure GitHub App**
   lalu beri akses ke repo tersebut
6. Pilih repo `Perpustakaan`
7. Railway otomatis mendeteksi `Dockerfile` dan mulai build
   (biarkan saja, nanti error dulu karena DB belum ada)


## LANGKAH 4 - TAMBAH DATABASE MYSQL

1. Di halaman project, klik tombol **+ Add** (pojok kanan atas canvas)
2. Pilih **Database**
3. Pilih **MySQL**
4. Tunggu sampai service MySQL berstatus aktif (ikon hijau)


## LANGKAH 5 - SET ENVIRONMENT VARIABLES

1. Klik service **Perpustakaan** (kotak aplikasi, bukan MySQL)
2. Buka tab **Variables**
3. Klik **Raw Editor** (pojok kanan)
4. Paste semua baris di bawah ini, lalu **Update Variables**:

```env
APP_NAME=Perpustakaan
APP_ENV=production
APP_KEY=base64:2kQ4GCwcJhvZGOl5r2ggo7afA7IgzTTN33MmyMpEY7U=
APP_DEBUG=false
APP_URL=https://GANTI-DENGAN-DOMAIN-RAILWAY

LOG_CHANNEL=stderr
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}

SESSION_DRIVER=file
SESSION_LIFETIME=120
CACHE_STORE=file
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=local
```

CATATAN PENTING:
- `APP_KEY` di atas sudah saya generate khusus untuk project ini.
  Boleh dipakai langsung.
- `${{MySQL.MYSQLHOST}}` dan kawan-kawan itu sintaks referensi
  variabel Railway. JANGAN diganti angka. Nama `MySQL` harus sama
  dengan nama service database Anda (default-nya memang `MySQL`).
- JANGAN pakai `127.0.0.1` untuk DB_HOST. Itu penyebab error
  `SQLSTATE[HY000] [2002] Connection refused`.


## LANGKAH 6 - GENERATE DOMAIN

1. Klik service **Perpustakaan**
2. Tab **Settings**
3. Bagian **Networking** -> klik **Generate Domain**
4. Isi port: **8080**  (WAJIB 8080, sama dengan Dockerfile)
5. Copy domain yang muncul, contoh:
   `perpustakaan-production-a1b2.up.railway.app`

Setelah dapat domain:
1. Balik ke tab **Variables**
2. Ganti baris `APP_URL` menjadi domain lengkap dengan `https://`
3. Klik **Update Variables**


## LANGKAH 7 - REDEPLOY

Setelah semua variabel masuk:

1. Tab **Deployments**
2. Klik titik tiga pada deployment terakhir
3. Pilih **Redeploy**

Tunggu sampai status **Success**.

Migration otomatis dijalankan oleh Dockerfile:
`php artisan migrate --force`

Jadi tabel `bukus` langsung dibuat di MySQL Railway.


## LANGKAH 8 - TES ONLINE

Buka domain Railway di browser:

```
https://DOMAIN-RAILWAY-ANDA/buku
```

Yang harus muncul:
- Halaman "Daftar Buku"
- Pesan "Belum ada data buku."
- Tema ivory + charcoal + emas, Tailwind termuat

Kalau tampil seperti itu = BERHASIL.

Sekarang tes CRUD:
1. Klik **+ Tambah Buku**
2. Isi form, klik **Simpan**
3. Harus muncul flash hijau "Data buku berhasil ditambahkan!"
4. Klik **Edit**, ubah stok, klik **Perbarui**
5. Harus muncul "Data buku berhasil diperbarui!"
6. Klik **Hapus**, konfirmasi
7. Harus muncul "Data buku berhasil dihapus!"
8. Coba submit form kosong -> harus muncul error bahasa Indonesia


## TROUBLESHOOTING

| Gejala | Penyebab | Solusi |
|---|---|---|
| Build gagal "composer: not found" | Dockerfile rusak | pastikan baris COPY --from=composer:2 ada |
| 502 Bad Gateway | port tidak cocok | Generate Domain harus port 8080 |
| 500 SQLSTATE connection refused | DB_HOST masih 127.0.0.1 | ganti ke ${{MySQL.MYSQLHOST}} |
| 500 "No application encryption key" | APP_KEY kosong | isi APP_KEY dari panduan ini |
| 419 Page Expired | @csrf hilang | sudah ada di semua form |
| CSS tidak muncul | Tailwind CDN diblokir | cek koneksi, CDN butuh internet |
| Table not found | migration belum jalan | cek log deploy, pastikan CMD migrate ada |
| Halaman putih | APP_DEBUG=false menyembunyikan error | sementara set APP_DEBUG=true untuk lihat error |

Untuk lihat log: tab **Deployments** -> klik deployment -> tab **Logs**.


## CHECKLIST VIDEO PRESENTASI (7 POIN WAJIB)

| No | Poin | Yang ditampilkan |
|---|---|---|
| 1 | Perkenalan diri | Nama + program |
| 2 | Konsep aplikasi | Sistem CRUD data buku perpustakaan |
| 3 | Struktur project | Model, Migration, Controller, Routing, View |
| 4 | Demo CRUD | Tambah, lihat, edit, hapus - semua live |
| 5 | Validasi form | Submit form kosong, tunjukkan error |
| 6 | Flash message | Tunjukkan notifikasi hijau tiap aksi |
| 7 | Alur kerja + hosting | Sebut domain Railway yang online |

PENTING: rekam saat aplikasi sudah ONLINE di Railway,
bukan localhost. Ketentuan modul: "Aplikasi WAJIB bisa diakses
online (bukan localhost menggunakan php artisan serve)."


## SUBMIT

Upload video ke YouTube (unlisted) atau Google Drive,
lalu submit ke:

https://s.id/WeBDev2026
