# Perpustakaan — CRUD Data Buku (Laravel 12)

Final Project Training Web Development — Axioo Class Program
**Devin Pra Setya Kamalah**

---

## Status: SUDAH JALAN & TERUJI

Project ini **sudah terpasang dan berjalan** di Laragon, memakai **MySQL**,
dan seluruh fitur CRUD sudah diuji langsung di browser:

| Fitur | Bukti |
|---|---|
| Read — tabel + `@forelse` + `@empty` | tampil "Belum ada data buku." saat kosong |
| Create — form + validasi + `@csrf` | flash "Data buku berhasil ditambahkan!" |
| Update — form terisi + `@method('PUT')` + `unique:$id` | flash "Data buku berhasil diperbarui!" |
| Delete — `@method('DELETE')` + konfirmasi | flash "Data buku berhasil dihapus!" |
| Validasi bahasa Indonesia | "Kolom ISBN sudah digunakan, silakan pakai nilai lain." |
| `old()` menyimpan input lama | form tidak kosong setelah gagal validasi |
| TailwindCSS via CDN | tema ivory + charcoal + emas |

**Lokasi project:** `C:\laragon\www\Perpustakaan`

---

## Cara Menjalankan

### 1. Nyalakan Laragon

Buka **Laragon** → klik **Start All**
(harus hijau: Apache/Nginx **dan** MySQL)

### 2. Buka terminal

Laragon → **Terminal**, lalu:

```bash
cd C:\laragon\www\Perpustakaan
php artisan serve
```

### 3. Buka browser

```
http://127.0.0.1:8000
```

Otomatis redirect ke `/buku`.

---

## Struktur File

```
Perpustakaan/
├── app/
│   ├── Models/
│   │   └── Buku.php                                 Model + $fillable
│   └── Http/Controllers/
│       └── BukuController.php                       6 method CRUD
├── database/migrations/
│   └── 2026_12_07_000000_create_bukus_table.php     Tabel bukus
├── resources/views/
│   ├── layout.blade.php                             Template induk
│   └── buku/
│       ├── buku.blade.php                           Read
│       ├── create.blade.php                         Create
│       └── edit.blade.php                           Update
├── lang/id/validation.php                           Pesan validasi Indonesia
├── routes/web.php                                   7 route
├── Dockerfile                                       Untuk deploy Railway
├── DEPLOY-RAILWAY.md                                Panduan deploy lengkap
└── .env                                             Konfigurasi lokal
```

---

## Konfigurasi Database

Database: **MySQL 8.4** (bawaan Laragon)

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_db
DB_USERNAME=root
DB_PASSWORD=
```

Database `perpustakaan_db` sudah dibuat dan tabel `bukus` sudah dimigrasi.

### Struktur tabel `bukus`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint unsigned | primary key, auto increment |
| `judul` | varchar(255) | judul buku |
| `penulis` | varchar(255) | nama penulis |
| `penerbit` | varchar(255) | nama penerbit |
| `isbn` | varchar(20) | **unique** |
| `tahun` | year | tahun terbit |
| `stok` | int | jumlah stok |
| `created_at` | timestamp | otomatis |
| `updated_at` | timestamp | otomatis |

Kalau perlu reset database:

```bash
php artisan migrate:fresh
```

---

## Routing

| Method | URL | Controller | Fungsi |
|---|---|---|---|
| GET | `/` | redirect | ke `/buku` |
| GET | `/buku` | `index` | Read — daftar buku |
| GET | `/buku/create` | `create` | tampilkan form tambah |
| POST | `/buku` | `store` | Create — simpan |
| GET | `/buku/{id}/edit` | `edit` | tampilkan form edit |
| PUT | `/buku/{id}` | `update` | Update — simpan perubahan |
| DELETE | `/buku/{id}` | `destroy` | Delete — hapus |

Cek dengan: `php artisan route:list --except-vendor`

---

## Validasi

### Saat Create (`store`)

```php
'judul'    => 'required|max:255',
'penulis'  => 'required|max:255',
'penerbit' => 'required|max:255',
'isbn'     => 'required|max:20|unique:bukus,isbn',
'tahun'    => 'required|digits:4|numeric',
'stok'     => 'required|numeric|min:0',
```

### Saat Update (`update`)

Sama, **kecuali** `isbn` — ditambah pengecualian ID supaya ISBN milik
buku itu sendiri tidak dianggap duplikat:

```php
'isbn' => 'required|max:20|unique:bukus,isbn,' . $id,
```

### Pesan error

Sudah diterjemahkan ke bahasa Indonesia lewat `lang/id/validation.php`
dan `APP_LOCALE=id` di `.env`.

---

## Alur Kerja Aplikasi

```
Buka /buku
    ↓
index() → Buku::all() → tampil tabel (@forelse)
    ↓
Klik "+ Tambah Buku"
    ↓
create() → tampil form kosong
    ↓
Isi form → POST /buku
    ↓
store() → validate() → Buku::create() → redirect + flash
    ↓
Kembali ke /buku, data baru muncul
    ↓
Klik "Edit"
    ↓
edit($id) → findOrFail() → form terisi old($field, $buku->$field)
    ↓
Ubah → PUT /buku/{id} (@method PUT)
    ↓
update() → validate(unique:$id) → update() → redirect + flash
    ↓
Klik "Hapus" → konfirmasi → DELETE /buku/{id}
    ↓
destroy() → delete() → redirect + flash
```

---

## Deploy ke Railway

Panduan lengkap langkah demi langkah ada di **`DEPLOY-RAILWAY.md`**.

Ringkasnya:

1. Push ke GitHub
2. Railway → **New Project** → **GitHub Repository** → pilih repo
3. **+ Add** → **Database** → **MySQL**
4. Set variables:
   ```env
   APP_KEY=base64:2kQ4GCwcJhvZGOl5r2ggo7afA7IgzTTN33MmyMpEY7U=
   DB_CONNECTION=mysql
   DB_HOST=${{MySQL.MYSQLHOST}}
   DB_PORT=${{MySQL.MYSQLPORT}}
   DB_DATABASE=${{MySQL.MYSQLDATABASE}}
   DB_USERNAME=${{MySQL.MYSQLUSER}}
   DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
   APP_URL=https://<domain-railway>
   ```
5. **Settings → Networking → Generate Domain** → port **8080**
6. **Redeploy** — migration jalan otomatis dari Dockerfile

Dockerfile sudah saya buat supaya `php artisan migrate --force` jalan
otomatis saat container start, jadi tabel langsung terbentuk di Railway.

---

## Checklist Ketentuan Final Project

### Ketentuan Modul
- [x] Laravel 12
- [x] Studi kasus **Data Buku Perpustakaan** (bukan pegawai)
- [x] Routing — `routes/web.php`, 7 route
- [x] Controller — `BukuController`, 6 method
- [x] Model — `Buku` + `$fillable`
- [x] Database & Migration — tabel `bukus`
- [x] Create — form + validasi + `@csrf`
- [x] Read — tabel + `@forelse` + `@empty`
- [x] Update — `@method('PUT')` + `unique` dengan `$id`
- [x] Delete — `@method('DELETE')` + konfirmasi
- [x] Validasi form — 6 field + `@error` + `$message`
- [x] Flash message — `with('success')` + `@if(session('success'))`
- [x] Styling — TailwindCSS via CDN

### Yang Harus Anda Lakukan
- [ ] Push project ke GitHub
- [ ] Deploy ke Railway
- [ ] **Pastikan aplikasi online & CRUD jalan**
- [ ] Rekam video presentasi (7 poin)
- [ ] Submit ke https://s.id/WeBDev2026

---

## Script Video Presentasi (7 Poin Wajib)

### Poin 1 — Perkenalan Diri (15 detik)

> "Halo, saya Devin Pra Setya Kamalah, peserta Training Web Development
> Axioo Class Program. Pada kesempatan ini saya akan mempresentasikan
> Final Project saya."

### Poin 2 — Konsep Aplikasi (20 detik)

> "Aplikasi yang saya buat adalah **sistem CRUD Data Buku Perpustakaan**
> berbasis Laravel 12. Aplikasi ini mengelola koleksi buku, meliputi
> judul, penulis, penerbit, ISBN, tahun terbit, dan stok. Studi kasus ini
> saya pilih karena berbeda dari contoh modul yang menggunakan data pegawai."

### Poin 3 — Struktur Project (40 detik)

Buka VS Code, tunjukkan file satu per satu:

> "Berikut struktur project saya.
>
> Pertama, **Model** di `app/Models/Buku.php` yang berisi `$fillable`
> untuk kolom yang boleh diisi.
>
> Kedua, **Migration** di `database/migrations/` yang mendefinisikan
> struktur tabel `bukus`.
>
> Ketiga, **Controller** di `app/Http/Controllers/BukuController.php`
> yang berisi enam method: index, create, store, edit, update, destroy.
>
> Keempat, **Routing** di `routes/web.php` yang menghubungkan URL ke
> method controller.
>
> Kelima, **View** di `resources/views/buku/` berisi tiga file Blade."

### Poin 4 — Demo CRUD (90 detik)

> "Sekarang saya jalankan aplikasinya."

**Read:**
> "Ini halaman daftar buku. Data yang sudah ada tampil di tabel dengan
> nomor urut dari `{{ $index + 1 }}`."

**Create:**
> "Saya klik Tambah Buku. Saya isi judul 'Negeri 5 Menara', penulis
> 'Ahmad Fuadi', penerbit 'Gramedia Pustaka Utama', ISBN
> '9789792248939', tahun '2009', stok '12'. Lalu Simpan."
>
> "Data berhasil masuk, dan muncul **flash message** hijau:
> 'Data buku berhasil ditambahkan!'"

**Update:**
> "Saya klik Edit pada baris tadi. Form sudah terisi otomatis dengan
> data sebelumnya — ini karena helper `old()` dengan nilai default dari
> database. Saya ubah stok menjadi 20, lalu Perbarui. Muncul flash
> 'Data buku berhasil diperbarui!'"

**Delete:**
> "Saya klik Hapus, muncul konfirmasi, saya OK. Data terhapus dan
> muncul flash 'Data buku berhasil dihapus!'"

### Poin 5 — Validasi Form (40 detik)

> "Aplikasi ini menerapkan validasi form. Saya akan coba submit form
> kosong, dan mengisi ISBN yang sudah ada."

> "Muncul pesan error di bawah masing-masing field dalam bahasa
> Indonesia, dan border input jadi merah. Ini dihasilkan oleh direktif
> `@error` dengan variabel `$message`. Aturan validasinya ada di method
> `store()` dan `update()` pada controller."

> "Perhatikan saat update — aturan `unique` untuk ISBN saya beri
> pengecualian `$id`, supaya ISBN milik buku itu sendiri tidak dianggap
> duplikat."

### Poin 6 — Flash Message (20 detik)

> "Setiap aksi berhasil selalu menampilkan notifikasi. Ini dibuat dengan
> method `with('success', ...)` di controller, lalu ditangkap di layout
> dengan `@if(session('success'))`."

### Poin 7 — Alur Kerja & Hosting (30 detik)

> "Alur kerjanya: user membuka halaman, request masuk ke route,
> diteruskan ke controller, controller mengambil data lewat Model, lalu
> mengirim data ke View untuk ditampilkan."
>
> "Aplikasi ini sudah saya **hosting di Railway** dan bisa diakses
> online di [sebutkan domain]. Semua fitur CRUD berjalan normal di
> hosting."

**Total durasi: ±4 menit**

---

## Troubleshooting

| Masalah | Penyebab | Solusi |
|---|---|---|
| `could not find driver` | ekstensi pdo_mysql mati | aktifkan di `php.ini` Laragon |
| `Access denied for user 'root'` | password DB salah | kosongkan `DB_PASSWORD` |
| `Class "App\Models\Buku" not found` | salah namespace | pastikan `namespace App\Models;` |
| `View [buku.buku] not found` | file view salah lokasi | harus di `resources/views/buku/buku.blade.php` |
| `419 Page Expired` | `@csrf` tidak ada | sudah ada di semua form |
| `Base table or view not found` | migration belum jalan | `php artisan migrate` |
| CSS tidak muncul di Railway | `ASSET_URL` belum diset | tambahkan variabel `ASSET_URL` |
| 502 Bad Gateway di Railway | port tidak cocok | Generate Domain harus port **8080** |
| `SQLSTATE connection refused` | `DB_HOST` masih 127.0.0.1 | ganti ke `${{MySQL.MYSQLHOST}}` |
| Halaman putih di Railway | `APP_DEBUG=false` | sementara set `APP_DEBUG=true` untuk lihat error |
