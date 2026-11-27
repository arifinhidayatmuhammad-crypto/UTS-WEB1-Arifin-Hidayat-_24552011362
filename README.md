# UTS WEB 1 — Klinik Sehat Sentosa (PHP + MySQL)

**Nama:** Arifin Hidayat  
**NPM:** 24552011362  
**Kelas:** TIF RP 24E CNS  
**Tema:** Rumah Sakit / Klinik

Project 1 dan Project 2 berada dalam satu repository. Backend menggunakan PHP, database menggunakan MySQL, JavaScript untuk validasi/interaksi, dan Bootstrap 5 untuk tampilan. CSS buatan sendiri dipisahkan pada `assets/css/style.css`.

> JavaScript bukan database. Data disimpan di MySQL; JavaScript dipakai untuk validasi form dan komunikasi API. Gunakan data contoh saja, jangan memasukkan data pasien sungguhan.

## Kebutuhan
- XAMPP (Apache + MySQL)
- Browser
- VS Code (opsional)
- Postman atau Bruno (untuk pengujian API)

## Instalasi dari awal
1. Ekstrak folder project ke `C:\xampp\htdocs\UTS-WEB1-Klinik-PHP-Arifin-Hidayat`.
2. Jalankan XAMPP, aktifkan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, pilih file `database/klinik_sehat_sentosa.sql`, lalu klik **Go**. File SQL akan membuat database `klinik_sehat_sentosa` dan tabel beserta data contoh.
5. Periksa pengaturan database di `config/database.php` (default XAMPP: host `localhost`, user `root`, password kosong).
6. Buka `http://localhost/UTS-WEB1-Klinik-PHP-Arifin-Hidayat/project1/`.

## Akun demo
- Username: `arifin`
- Password: `123456`

Akun demo dibuat otomatis oleh SQL. Password disimpan menggunakan hash bcrypt.

## Project 1 — Halaman website
- `index.php`: halaman utama, informasi klinik, daftar layanan.
- `detail.php?id=1`: detail layanan yang dipilih.
- `login.php`: login, validasi JavaScript dan validasi server PHP.
- `register.php`: registrasi akun demo.
- `menu.php`: menu utama setelah login.
- Semua halaman memiliki footer identitas mahasiswa.
- `assets/css/style.css`: CSS terpisah.
- `assets/js/app.js`: JavaScript validasi dan interaksi.

## Project 2 — CRUD API PHP
API menggunakan MySQL yang sama dan mengelola tabel `doctors` serta `appointments`.

Base URL:
`http://localhost/UTS-WEB1-Klinik-PHP-Arifin-Hidayat/project2-api/api.php`

Kirim parameter `resource` dan `id`:
| Method | URL | Fungsi |
|---|---|---|
| GET | `?resource=doctors` | Daftar dokter |
| GET | `?resource=doctors&id=1` | Detail dokter |
| POST | `?resource=doctors` | Tambah dokter |
| PUT | `?resource=doctors&id=4` | Ganti data dokter |
| PATCH | `?resource=doctors&id=4` | Ubah sebagian data dokter |
| DELETE | `?resource=doctors&id=4` | Hapus dokter |
| GET/POST/PUT/PATCH/DELETE | `?resource=appointments` | CRUD janji konsultasi dummy |

Untuk POST/PUT/PATCH, gunakan body `raw` JSON di Postman dan header `Content-Type: application/json`.

Contoh POST dokter:
```json
{
  "name": "dr. Contoh",
  "specialty": "Dokter Umum",
  "schedule": "Senin-Jumat, 09.00-13.00",
  "room": "Ruang 4"
}
```

Contoh POST janji dummy:
```json
{
  "patient_name": "Pasien Demo",
  "doctor_id": 1,
  "service": "Konsultasi Umum",
  "appointment_date": "2026-12-10",
  "appointment_time": "09:00",
  "status": "Menunggu"
}
```

### Pengujian Postman
1. Jalankan Apache dan MySQL.
2. Import `project2-api/postman/Klinik-Sehat-Sentosa.postman_collection.json`.
3. Pastikan variable `baseUrl` sesuai URL project pada komputer.
4. Jalankan request GET terlebih dahulu.
5. Jalankan POST untuk membuat data uji, lalu PUT/PATCH/DELETE pada ID yang dikembalikan POST.
6. Simpan screenshot response untuk README/laporan.

## Upload GitHub
Buat repository GitHub bernama `UTS-WEB1-Klinik-PHP-Arifin-Hidayat`, lalu buka terminal di folder utama project:
```bash
git init
git add .
git commit -m "UTS WEB 1 Klinik PHP Project 1 dan Project 2"
git branch -M main
git remote add origin https://github.com/USERNAME/UTS-WEB1-Klinik-PHP-Arifin-Hidayat.git
git push -u origin main
```
Ganti `USERNAME` dengan username GitHub kamu.

## Screenshot yang dikumpulkan
Simpan bukti asli ke folder `screenshots/`:
- halaman utama
- detail salah satu layanan
- login gagal
- registrasi
- menu utama setelah login
- Postman GET, POST, PUT/PATCH, DELETE

Project ini merupakan prototipe akademik. Jangan gunakan untuk operasional klinik atau menyimpan data kesehatan/identitas nyata.
