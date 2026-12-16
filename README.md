# pbo-laravel-18-event
# LEXEWU — Event World Update

**Aplikasi Pengelolaan Event Berbasis Web Menggunakan Laravel**

## 1. Nama dan Deskripsi Aplikasi

**LEXEWU (Event World Update)** merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan kegiatan atau event secara terstruktur dan terintegrasi.

Aplikasi ini menyediakan fasilitas bagi peserta untuk melihat informasi event, melakukan pendaftaran, memilih jenis tiket, menentukan metode pembayaran, serta mengakses E-Ticket dengan QR Code.

Di sisi lain, Admin dapat mengelola data event, kategori, tiket, peserta, memverifikasi pembayaran, melakukan QR Check-in, dan melihat laporan penjualan.

LEXEWU dikembangkan sebagai implementasi Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO) menggunakan framework Laravel.

## 2. Identitas Mahasiswa

| Keterangan | Identitas |
|---|---|
| Nama | MUHAMMAD NAUFAL ALHABIB |
| NPM/NIM | 2025606601020 |
| Kelas | 3A |
| Program Studi | Sistem dan Teknologi Informasi |
| Mata Kuliah | Praktikum Pemrograman Berorientasi Objek |
| Nama Project | LEXEWU — Event World Update |

## 3. Teknologi yang Digunakan

Project LEXEWU dikembangkan menggunakan teknologi berikut:

| Teknologi | Versi/Keterangan |
|---|---|
| PHP | 8.2.12 |
| Laravel | 12.77.0 |
| MySQL | [ISI VERSI MYSQL DARI XAMPP] |
| Composer | 2.10.3 |
| Node.js | 26.13.0 |
| NPM | 11.20.0 |
| Bootstrap | 5.3.3 |
| Vite | 6.4.6 |
| Endroid QR Code | 6.0.9 |
| Database ORM | Laravel Eloquent ORM |

**Tools pengembangan:**
- Visual Studio Code
- XAMPP
- Git
- GitHub
- Google Chrome

## 4. Daftar Fitur Aplikasi

### A. Fitur Peserta (User)

1. Registrasi dan login akun.
2. Dashboard peserta.
3. Melihat dan mencari event.
4. Melihat detail informasi event.
5. Memilih kategori tiket Regular dan VIP.
6. Melakukan pendaftaran event.
7. Memilih metode pembayaran QRIS atau Tunai.
8. Melihat status pendaftaran dan pembayaran.
9. Melihat E-Ticket setelah pembayaran dikonfirmasi.
10. Mengunduh atau mencetak E-Ticket dalam format PDF dan Word.
11. Mengakses sertifikat apabila memenuhi persyaratan penerbitan.

### B. Fitur Admin

1. Login dan dashboard Admin.
2. Mengelola data event (Create, Read, Update, Delete).
3. Mengelola kategori event.
4. Mengelola jenis dan kuota tiket.
5. Mengelola data peserta.
6. Melihat data pendaftaran peserta.
7. Mengonfirmasi pembayaran peserta.
8. Menolak pembayaran atau pendaftaran sesuai aturan sistem.
9. Melakukan QR Check-in menggunakan kamera.
10. Melakukan QR Check-in melalui unggah file PDF berisi QR Code.
11. Melihat laporan penjualan.
12. Memfilter laporan berdasarkan bulan.

### C. Fitur Pendukung

- Autentikasi dan pembagian hak akses berdasarkan role.
- Validasi data dan aturan bisnis.
- Pengelolaan kuota tiket.
- Pencegahan check-in ganda.
- Pembuatan kode pendaftaran dan QR Code.
- Penerbitan sertifikat berdasarkan persyaratan sistem.
- Automated testing untuk proses bisnis penting.

**Catatan:** Pembayaran QRIS pada versi ini masih berupa simulasi alur pembayaran dan verifikasi dilakukan oleh Admin. Aplikasi belum terintegrasi dengan payment gateway QRIS sungguhan.

## 5. Pemetaan Implementasi 14 Materi PBO

Implementasi konsep Pemrograman Berorientasi Objek dalam LEXEWU menggunakan class buatan sendiri yang ditempatkan pada folder Domain, Services, Interfaces, Traits, dan Exceptions.

| No. | Materi PBO | Implementasi dan Lokasi File |
|---|---|---|
| 1–2 | Class & Object | `AbstractEvent.php`, `SeminarEvent.php`, `WorkshopEvent.php`, `RegistrationService.php`, `CheckInService.php`, `CertificateService.php`, `PaymentProcessor.php`, `TicketCodeGenerator.php` |
| 3 | Property & Method | Property dan method pada `app/Domain/Events/AbstractEvent.php` serta method proses bisnis pada folder `app/Services/` |
| 4 | Constructor & Destructor | `__construct()` dan `__destruct()` pada `app/Domain/Events/AbstractEvent.php` |
| 5 | Encapsulation | Property `private` dan getter pada `app/Domain/Events/AbstractEvent.php`; trait metadata pada `app/Traits/HasEventMetadata.php` |
| 6 | Inheritance | Parent `AbstractEvent.php`; child `SeminarEvent.php` dan `WorkshopEvent.php` menggunakan `extends` |
| 7 | Polymorphism | Overriding method `getEventType()` pada `SeminarEvent.php` dan `WorkshopEvent.php` |
| 8 | Abstraction | Abstract class `app/Domain/Events/AbstractEvent.php` |
| 9 | Interface | `app/Interfaces/PaymentMethodInterface.php`, diimplementasikan oleh `QrisPayment.php` dan `CashPayment.php` |
| 10 | Static, Final, & Trait | `app/Services/PaymentProcessor.php`, `app/Services/TicketCodeGenerator.php`, dan `app/Traits/HasEventMetadata.php` |
| 11 | Exception Handling | Custom exception `app/Exceptions/RegistrationException.php` serta mekanisme `try-catch` pada proses bisnis/pemanggil service |
| 12 | Relasi Objek & Database | Relasi Eloquent pada `app/Models/User.php`, `Event.php`, `Ticket.php`, dan `Registration.php` |
| 13 | MVC & Service Layer | Routing pada `routes/web.php`, Controller pada `app/Http/Controllers/`, Service pada `app/Services/`, Model pada `app/Models/`, dan View pada `resources/views/` |
| 14 | Testing & Publikasi | Pengujian pada `tests/`, dokumentasi `README.md`, serta publikasi dan riwayat commit melalui GitHub |

### Penjelasan Implementasi PBO

**1. Class dan Object**

Class digunakan sebagai cetak biru objek. LEXEWU memiliki beberapa class domain dan service yang mewakili kebutuhan bisnis pengelolaan event.

**2. Property dan Method**

Property menyimpan data objek, sedangkan method menjalankan perilaku atau proses bisnis, seperti mengelola informasi event dan pendaftaran.

**3. Constructor dan Destructor**

Constructor digunakan untuk menginisialisasi objek. Destructor merupakan method yang dijalankan ketika objek dihancurkan.

**4. Encapsulation**

Penggunaan modifier `private` dan `protected` membatasi akses terhadap data. Getter dan setter digunakan untuk mengontrol akses tersebut.

**5. Inheritance**

`SeminarEvent` dan `WorkshopEvent` mewarisi struktur dan perilaku dasar dari `AbstractEvent`.

**6. Polymorphism**

Kedua class turunan memiliki implementasi method `getEventType()` yang berbeda sesuai jenis event.

**7. Abstraction**

`AbstractEvent` menyediakan kerangka dasar event dan method abstract yang harus dilengkapi class turunannya.

**8. Interface**

`PaymentMethodInterface` menjadi kontrak perilaku untuk metode pembayaran QRIS dan Tunai.

**9. Static, Final, dan Trait**

Static digunakan untuk method yang dapat dipanggil melalui class. Final membatasi pewarisan atau overriding sesuai penerapannya. Trait digunakan untuk menggunakan kembali perilaku pada class lain.

**10. Exception Handling**

`RegistrationException` digunakan untuk merepresentasikan kesalahan proses pendaftaran. Penanganan kesalahan dilakukan menggunakan mekanisme `try-catch`.

**11. Relasi Objek dan Database**

Eloquent ORM menghubungkan objek model dengan data database, seperti hubungan peserta, event, tiket, dan pendaftaran.

**12. MVC dan Service Layer**

Aplikasi memisahkan Model, View, Controller, dan Service agar tanggung jawab setiap bagian lebih terstruktur.

**13. Testing dan Publikasi**

Pengujian otomatis digunakan untuk memeriksa proses bisnis. GitHub digunakan untuk menyimpan source code dan riwayat pengembangan.

**14. Dokumentasi dan Demonstrasi**

README ini menjadi dokumentasi project, sedangkan video demonstrasi memperlihatkan fitur dan implementasi konsep PBO secara langsung.

## 6. Panduan Instalasi dan Konfigurasi Database

### A. Persyaratan Sistem

Sebelum menjalankan project, pastikan perangkat telah memiliki:

- PHP versi 8.2 atau lebih baru yang sesuai dengan dependency project.
- Composer.
- MySQL.
- Node.js dan NPM.
- Git.
- XAMPP atau lingkungan server Laravel lainnya.

### B. Clone Repository

Buka terminal dan jalankan:

```bash
git clone [URL_REPOSITORY_GITHUB]
```

Masuk ke folder project:

```bash
cd [NAMA_FOLDER_PROJECT]
```

### C. Instalasi Dependency

Instal dependency PHP:

```bash
composer install
```

Instal dependency JavaScript:

```bash
npm install
```

### D. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### E. Konfigurasi Database MySQL

Buka XAMPP dan aktifkan Apache serta MySQL.

Buat database baru melalui phpMyAdmin dengan nama:

```text
lexewu_db
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
APP_NAME=LEXEWU
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lexewu_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

### F. Migrasi Database

Jalankan perintah:

```bash
php artisan migrate --seed
```

Perintah tersebut menjalankan migration dan seeder yang tersedia untuk menyiapkan struktur serta data awal aplikasi.

**Catatan:** Perintah ini ditujukan untuk instalasi database baru. Jangan menjalankannya pada database yang sudah berisi data penting tanpa memahami isi seeder dan kondisi migration.

### G. Build Asset Frontend

Jalankan:

```bash
npm run build
```

### H. Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

### I. Pengujian Otomatis

Untuk menjalankan automated test:

```bash
php artisan test
```

Project menggunakan database pengujian SQLite terpisah untuk pengujian otomatis agar data utama MySQL tidak terganggu.

## 7. Screenshot Tampilan Aplikasi

Tambahkan screenshot asli dari aplikasi LEXEWU yang sudah berjalan.

Simpan gambar pada folder:

```text
docs/
└── screenshots/
    ├── home.png
    ├── login.png
    ├── user-dashboard.png
    ├── event-list.png
    ├── event-detail.png
    ├── registration.png
    ├── e-ticket.png
    ├── admin-dashboard.png
    ├── event-management.png
    ├── ticket-management.png
    ├── qr-checkin.png
    └── sales-report.png
```

Contoh penulisan gambar di README:

### Halaman Utama

![Halaman Utama LEXEWU](docs/screencshoot/home.png)

### Dashboard Peserta

![Dashboard Peserta](docs/screencshoot/user-dashboard.png)

### Detail Event

![Detail Event](docs/screencshoot/event-detail.png)

### E-Ticket dan QR Code

![E-Ticket LEXEWU](docs/screencshoot/e-ticket.png)

### Dashboard Admin

![Dashboard Admin](docs/screencshoot/admin-dashboard.png)

### QR Check-in

![QR Check-in](docs/screencshoot/qr-checkin.png)

### Laporan Penjualan

![Laporan Penjualan](docs/screencshoot/sales-report.png)

## 8. Video YouTube Demonstrasi

Video demonstrasi project LEXEWU berisi penjelasan latar belakang, kebutuhan sistem, demonstrasi fitur website, penerapan 14 materi PBO, bedah source code, serta penjelasan repository GitHub dan riwayat commit.

**Link Video YouTube:**

[MASUKKAN LINK VIDEO YOUTUBE SETELAH VIDEO DIUNGGAH]

---

## Informasi Repository

**Nama Repository:**

`pbo-laravel-[nomor-urut]-lexewu`

**Link Repository GitHub:**

[MASUKKAN URL REPOSITORY GITHUB]

---

## Penutup

LEXEWU dikembangkan sebagai penerapan konsep Pemrograman Berorientasi Objek menggunakan framework Laravel dalam studi kasus pengelolaan event.

Melalui aplikasi ini, konsep PBO diterapkan pada struktur class, pewarisan, interface, service layer, exception handling, relasi database, serta pengujian proses bisnis.

Diharapkan project ini dapat menjadi contoh penerapan Laravel dan PBO dalam membangun aplikasi pengelolaan event yang terstruktur, terintegrasi, dan mudah dikembangkan lebih lanjut.

**LEXEWU — One Platform, A Thousand Experiences.**

