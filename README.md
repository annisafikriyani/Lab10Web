# Lab10Web - PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web: Class, Object, Class Library (Form & Database), Routing, dan struktur aplikasi modular.

- **Nama**  : Annisa Fikriyani
- **NIM**   : 312510314
- **Kelas** : I252A

---

## 1. Deskripsi Project

Aplikasi CRUD **Artikel** yang dibangun dengan konsep OOP PHP dan struktur modular:

- `class/Form.php` : class library untuk membuat form dinamis (text, password, textarea, select, radio, checkbox, date).
- `class/Database.php` : class library koneksi dan operasi database memakai MySQLi + prepared statement.
- `index.php` : front controller + router dengan whitelist route dan halaman 404.
- `module/artikel/` : halaman fitur (index, tambah, ubah, hapus).
- `template/` : header, sidebar, footer yang dipakai bersama.
- `.htaccess` : URL rewrite supaya URL tidak perlu menulis `index.php`.

## 2. Kebutuhan Perangkat

- PHP 7.4+ (disarankan 8.x) dan Apache dengan `mod_rewrite` aktif (XAMPP / Laragon)
- MySQL / MariaDB
- Browser dan Visual Studio Code

## 3. Instalasi

1. Salin folder `lab10_php_oop` ke docroot web server (`C:\xampp\htdocs\` atau `C:\laragon\www\`).
2. Jalankan **Apache** dan **MySQL**.
3. Import `database.sql` lewat phpMyAdmin (atau CLI: `mysql -u root < database.sql`).
4. Sesuaikan `config.php` bila username/password MySQL berbeda.
5. Buka `http://localhost/lab10_php_oop/`.

## 4. Konfigurasi Database

Edit `config.php`:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop",
    "base_url" => "/lab10_php_oop"
];
```

Jika nama folder project berbeda, ubah juga `base_url` di `config.php` dan `RewriteBase` di `.htaccess`.

Tabel yang dipakai: `users` dan `artikel` (lihat `database.sql`).

## 5. Struktur Folder

```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php               <- front controller / router
├── database.sql
├── assets/style.css
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       ├── hapus.php
│       └── _form.php       <- helper form & validasi artikel
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── mobil.php               <- praktik class Mobil
├── mahasiswa.php           <- Latihan 1
├── produk.php              <- Pengayaan A
├── form_input.php          <- praktik class Form (Latihan 2)
├── terima_form.php         <- penerima POST Latihan 2
├── test_koneksi.php        <- Latihan 3
├── form_user.php           <- integrasi Form + Database
└── index_latihan.html      <- menu semua latihan
```

## 6. Daftar Route

| URL | Keterangan |
|-----|------------|
| `/lab10_php_oop/artikel/index` | Daftar artikel |
| `/lab10_php_oop/artikel/tambah` | Form tambah artikel |
| `/lab10_php_oop/artikel/ubah?id=1` | Form ubah artikel |
| `/lab10_php_oop/artikel/hapus` | Hapus artikel (hanya via POST) |
| URL lain | Halaman 404 |

## 7. Langkah Pengujian

1. Buka `mobil.php`, `mahasiswa.php`, `produk.php` lalu cek output.
2. Buka `form_input.php`, isi semua field, submit, cek data di `terima_form.php`.
3. Buka `test_koneksi.php`, pastikan koneksi berhasil dan data user tampil.
4. Buka `form_user.php`, tambah user (coba juga email tidak valid).
5. Buka `/lab10_php_oop/artikel/index`, uji **Tambah**, **Ubah**, **Hapus**.
6. Uji validasi: kosongkan judul lalu submit, data lain tidak boleh hilang.
7. Uji karakter khusus: judul `Belajar "PHP" & O'Reilly`.
8. Buka `/lab10_php_oop/admin/rahasia`, harus muncul 404.

---

## 8. Hasil Praktikum 
### 8.1 Class Mobil (`mobil.php`)

<img width="1916" height="1021" alt="image" src="https://github.com/user-attachments/assets/5fa019cc-6c36-445b-b532-88449f4d659c" />

### 8.2 Latihan 1 - Class Mahasiswa (`mahasiswa.php`)

<img width="1917" height="1020" alt="image" src="https://github.com/user-attachments/assets/790a3403-9edc-4bc0-aef7-37b317f40aaf" />

### 8.3 Penggunaan Form (`form_input.php`)

<img width="1917" height="1078" alt="image" src="https://github.com/user-attachments/assets/6888d361-28f2-4d04-bd5a-917accaa13d4" />

### 8.4 Hasil Submit Form (`terima_form.php`)

<img width="1917" height="1078" alt="image" src="https://github.com/user-attachments/assets/97bd42c5-c69b-4e76-9ceb-ac7ba2828afa" />


### 8.5 Koneksi Database (`test_koneksi.php`)

<img width="567" height="432" alt="image" src="https://github.com/user-attachments/assets/d609cf1c-d077-47b9-a458-0c5bbb7d260c" />

### 8.6 Integrasi Form + Database (`form_user.php`)

<img width="1917" height="1015" alt="image" src="https://github.com/user-attachments/assets/5707004e-f080-440d-95af-f21a6e41899f" />

### 8.7 Struktur Direktori

<img width="961" height="1020" alt="image" src="https://github.com/user-attachments/assets/1b394471-b190-4c0c-9ac4-7819a09e8ecf" />

### 8.8 Template (header, sidebar, footer)

- header
  <img width="950" height="1013" alt="image" src="https://github.com/user-attachments/assets/1d3177e2-6c3b-4279-8425-6e18581b7a1b" />

- side bar
  <img width="957" height="1006" alt="image" src="https://github.com/user-attachments/assets/8f7360b8-5336-4f54-9d7f-81d29b295c0d" />

- Footer
  <img width="963" height="1018" alt="image" src="https://github.com/user-attachments/assets/dfda618f-80d0-4a22-83bc-06fd9afe8095" />

### 8.9 Routing (`index.php` dan `.htaccess`)

<img width="960" height="1023" alt="image" src="https://github.com/user-attachments/assets/6816805a-68c7-48a4-a0b1-fe388790056e" />

### 8.10 Pengujian CRUD

**a. Daftar artikel**

<img width="1917" height="1078" alt="Screenshot 2026-12-02 043118" src="https://github.com/user-attachments/assets/2ecd3561-8847-4b8d-8a8c-8dfc801764b9" />

**b. Tambah artikel**

<img width="1917" height="1078" alt="Screenshot 2026-12-02 043558" src="https://github.com/user-attachments/assets/4367e54f-eebe-488d-bf28-e16b2d0f2cac" />


**c. Validasi gagal (data input tetap)**

<img width="756" height="641" alt="image" src="https://github.com/user-attachments/assets/7c9fbfd8-b766-4cbd-afed-1326aad331b3" />

**d. Ubah artikel**

<img width="1917" height="880" alt="image" src="https://github.com/user-attachments/assets/b5c7603f-ff3d-44b7-a438-b66810462e0d" />

**e. Hapus artikel**

<img width="1917" height="1016" alt="image" src="https://github.com/user-attachments/assets/cf19850f-5c8d-49ce-8752-7ca0e63bee01" />

### 8.11 Halaman 404 (`/admin/rahasia`)

<img width="1917" height="1078" alt="image" src="https://github.com/user-attachments/assets/977e3ea7-07a4-4eca-9de4-26743f8df34a" />




## Kendala & Solusi 

| No | Kendala | Penyebab | Solusi |
|----|---------|----------|--------|
| 1 | phpMyAdmin menampilkan error "Cannot connect: invalid settings" dan "No connection could be made because the target machine actively refused it" | Service MySQL tidak berjalan, sehingga phpMyAdmin tidak bisa terhubung ke server database | Memeriksa XAMPP Control Panel dan menemukan MySQL tidak aktif, lalu menelusuri penyebabnya (lihat kendala nomor 2) |
| 2 | MySQL di XAMPP langsung berhenti sendiri setelah klik Start, dengan pesan "Error: MySQL shutdown unexpectedly" | Kemungkinan penyebab: port 3306 bentrok atau data MySQL pada instalasi XAMPP rusak | Mencoba memeriksa port lewat Netstat dan layanan MySQL lain, namun masalah tetap muncul. Akhirnya XAMPP di-uninstall lalu di-install ulang, setelah itu MySQL berjalan normal |
| 3 | Saat import `database.sql` di phpMyAdmin muncul pesan "Error: #1046 No database selected" | phpMyAdmin menampilkan peringatan ini saat membaca baris `CREATE DATABASE` dan `USE` pada file SQL | Pesan tersebut bukan kegagalan. Import tetap berhasil ("Import has been successfully finished, 5 queries executed"), dan database `latihan_oop` beserta tabel `users` dan `artikel` terbentuk. Hasilnya diverifikasi lewat sidebar phpMyAdmin |
| 4 | Pengujian validasi server tidak muncul karena field kosong langsung ditolak browser | Atribut `required` pada input membuat browser memblokir form sebelum data dikirim ke server | Mengisi field Judul dengan spasi saja. Browser menganggapnya terisi, sedangkan server menjalankan `trim()` sehingga pesan "Judul wajib diisi." tampil dan data lain tetap terisi |
| 5 | Screenshot tidak bisa di-paste langsung ke README di GitHub | Paste gambar hanya berfungsi di kotak edit pada website GitHub, tidak di VS Code | Menyimpan screenshot ke folder `screenshots/`, lalu menautkannya di README dengan path relatif (`![nama](screenshots/file.png)`) dan meng-commit ke repository |
| 6 | Beberapa instruksi pada modul kurang rinci, misalnya halaman tambah dan ubah artikel yang hanya berupa kerangka form tanpa contoh integrasi dengan class Form dan Database | Modul fokus pada konsep dan kerangka, sedangkan alur CRUD lengkap perlu disusun sendiri | Mempelajari kembali contoh integrasi Form dan Database pada bagian 6 modul, lalu menyusun alur CRUD sendiri (validasi, simpan, redirect) dan mengujinya satu per satu |
| 7 | Waktu pengerjaan yang cukup singkat dibandingkan jumlah latihan dan tugas integrasi | Tugas terdiri dari banyak tahap (latihan class, form, database, routing, serta tugas integrasi dan laporan) | Mengerjakan secara berurutan sesuai alur modul, memprioritaskan tugas utama terlebih dahulu, dan menyiapkan screenshot sambil menguji agar tidak perlu mengulang di akhir |
