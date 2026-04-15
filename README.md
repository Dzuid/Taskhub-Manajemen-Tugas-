# TaskHub — Aplikasi Manajemen Tugas

Aplikasi web manajemen tugas berbasis PHP Native dan MySQL yang dirancang untuk lingkungan kerja tim. Admin dapat membuat dan mendistribusikan tugas kepada karyawan, sementara karyawan dapat memperbarui status pengerjaan dan mengunggah file laporan hasilnya.

---

## Fitur Utama

### Untuk Admin
- Dashboard dengan statistik tugas secara real-time
- Tambah, edit, dan hapus tugas
- Filter daftar tugas berdasarkan status: Open, In Progress, Done, Overdue
- Melihat file laporan dan catatan yang dikirim karyawan
- Mengganti file laporan karyawan jika diperlukan

### Untuk Karyawan (User)
- Papan Kanban personal dengan 3 kolom status
- Memperbarui status tugas secara bertahap: Open → In Progress → Done
- Mengunggah file laporan saat menyelesaikan tugas
- Menambahkan catatan untuk Admin
- Tugas yang melewati tenggat waktu otomatis terkunci (Overdue)

### Keamanan
- Autentikasi dengan password ter-hash menggunakan bcrypt
- Proteksi halaman berdasarkan role (RBAC)
- Pencegahan SQL Injection dengan PDO Prepared Statement
- Pencegahan XSS dengan `htmlspecialchars()`
- Validasi format file yang diunggah

---

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | PHP Native |
| Database | MySQL (via PDO) |
| Frontend | HTML + Vanilla CSS |
| Font | Google Fonts — Inter |
| Server | Laragon / XAMPP |

---

## Cara Instalasi

### Prasyarat
- Laragon atau XAMPP (PHP >= 7.4, MySQL)

### Langkah Instalasi

1. Clone atau salin folder proyek
```
Laragon  →  C:\laragon\www\taskhub\
XAMPP    →  C:\xampp\htdocs\taskhub\
```

2. Import database
- Buka `http://localhost/phpmyadmin`
- Klik tab **SQL**
- Salin seluruh isi file `config/database.sql` lalu tempelkan dan klik **Go**

3. Sesuaikan konfigurasi database

Buka `config/config.php` dan sesuaikan jika perlu:
```php
$host   = 'localhost';
$user   = 'root';
$pass   = '';           
$dbname = 'taskhub_db';
```

4. Buka aplikasi
```
http://localhost/taskhub
```

5. Daftarkan akun
- Klik *Daftar di sini* untuk membuat akun Administrator
- Daftar kembali untuk membuat akun User (karyawan)

---

## Struktur Folder

```
taskhub/
├── index.php                   # Halaman utama, redirect otomatis
├── README.md
├── CATATAN.txt                 # Catatan pengerjaan & panduan ujian
│
├── config/
│   ├── config.php              # Koneksi database PDO
│   └── database.sql            # Skema tabel users dan tasks
│
├── components/
│   ├── header.php              # Navbar + head HTML
│   └── footer.php              # Penutup tag HTML
│
├── assets/
│   └── css/
│       └── style.css           # Semua styling aplikasi
│
├── pages/
│   ├── auth/
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── proses_login.php
│   │   ├── proses_register.php
│   │   └── logout.php
│   │
│   ├── admin/
│   │   ├── index.php           # Dashboard admin
│   │   ├── tambah_tugas.php
│   │   ├── edit_tugas.php
│   │   ├── proses_edit.php
│   │   └── hapus_tugas.php
│   │
│   └── user/
│       ├── index.php           # Kanban board karyawan
│       └── update_status.php
│
└── uploads/
    └── index.php               # Proteksi akses langsung ke folder
```

---

## Alur Penggunaan

```
Admin login
    │
    ├── Tambah tugas → pilih karyawan → set tenggat waktu
    │
    └── Pantau dari dashboard (statistik + tabel + filter)

Karyawan login
    │
    ├── Lihat tugas di kanban → klik "Mulai Kerjakan" (Open → In Progress)
    │
    └── Klik "Selesaikan Tugas" → upload file laporan → tugas pindah ke Done

Admin login kembali
    │
    └── Lihat hasil: file laporan + catatan karyawan di tabel
```

---

## Skema Database

### Tabel `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT AUTO_INCREMENT PK | ID unik pengguna |
| username | VARCHAR(50) UNIQUE | Nama login |
| password | VARCHAR(255) | Hash bcrypt |
| role | ENUM('Admin','User') | Menentukan hak akses |
| created_at | TIMESTAMP | Waktu akun dibuat |

### Tabel `tasks`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT AUTO_INCREMENT PK | ID unik tugas |
| title | VARCHAR(100) | Judul tugas |
| description | TEXT | Penjelasan tugas |
| due_date | DATE | Tenggat waktu |
| status | ENUM('Open','In Progress','Done') | Status pengerjaan |
| file_name | VARCHAR(255) NULL | Nama file laporan karyawan |
| user_note | TEXT NULL | Catatan dari karyawan |
| user_id | INT FK | ID karyawan yang ditugaskan |
| created_by | INT FK | ID Admin pembuat tugas |
| created_at | TIMESTAMP | Waktu tugas dibuat |
| updated_at | TIMESTAMP NULL | Waktu terakhir diperbarui |

---

## Format File yang Didukung

File laporan yang dapat diunggah karyawan:

```
Dokumen  : .pdf  .doc  .docx  .xls  .xlsx
Gambar   : .jpg  .jpeg  .png
```

---

## Logika Bisnis

- **Status tugas hanya bisa maju**, tidak bisa mundur (Open → In Progress → Done)
- **Tugas Overdue** = status belum Done dan tanggal sudah melewati tenggat
- Tugas Overdue **dikunci** — karyawan tidak bisa mengubah statusnya
- File laporan diberi **nama unik** berbasis timestamp agar tidak saling menimpa
- **Admin bisa mengubah status secara bebas** dari halaman edit, termasuk mengganti file laporan
