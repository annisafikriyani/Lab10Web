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




### 8.9 Routing (`index.php` dan `.htaccess`)

<img width="960" height="1023" alt="image" src="https://github.com/user-attachments/assets/6816805a-68c7-48a4-a0b1-fe388790056e" />


### 8.10 Pengujian CRUD

**a. Daftar artikel**

![Uploading Screenshot 2026-12-02 043118.png…]()

**b. Tambah artikel**

![Uploading Screenshot 2026-12-02 043558.png…]()


**c. Validasi gagal (data input tetap)**

**TARO SCREENSHOT DISINI**

**d. Ubah artikel**

**TARO SCREENSHOT DISINI**

**e. Hapus artikel**

**TARO SCREENSHOT DISINI**

### 8.11 Halaman 404 (`/admin/rahasia`)

**TARO SCREENSHOT DISINI**
<!-- ![404](screenshots/12_404.png) -->

---

