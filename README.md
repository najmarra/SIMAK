# SIMAK: Sistem Informasi Manajemen Akademik Universitas

SIMAK adalah aplikasi web untuk mengelola kegiatan akademik universitas: data dosen, mahasiswa, mata kuliah, kelas, nilai, dan Kartu Hasil Studi (KHS). Aplikasi ini merupakan Final Project mata kuliah Web Framework, diadaptasi dari studi kasus **SISWAQU** dan dikembangkan untuk kebutuhan tingkat universitas.

**Demo Online:** https://youtu.be/kjTJOX2iTic

---
## Tim Pengembang Kelompok S.PBKK

| No | Nama Lengkap | NRP | Kelas | Kontribusi |
| --- | --- | --- | --- | --- |
| 1 | Rifat Qurratu Aini Irwandi | 5025241233 | PBKK D | [Authentication, Modul Dosen, dan Modul Mahasiswa] |
| 2 | Najma Lail Arazy | 5025241243 | PBKK D | [Database, UI, dan Modul Admin, ] |

---

## Fitur Utama

### Fitur Umum

- **Authentication:** login dan logout dengan `password_hash()` dan `password_verify()`.
- **Role-Based Access Control:** proteksi route melalui `AuthFilter` untuk role `admin`, `dosen`, dan `mahasiswa`.
- **Validasi Form:** validasi sisi server dengan CodeIgniter 4 beserta pesan error.
- **Dashboard:** halaman ringkasan setelah login.
- **Laporan:** KHS yang dapat dicetak dari browser.
- **Responsif:** tampilan desktop dan mobile dengan Bootstrap 5.

### Pembagian Role

| Role | Fitur |
| --- | --- |
| **Admin** | Dashboard statistik; CRUD Users, Dosen, Mahasiswa, Mata Kuliah, dan Kelas |
| **Dosen** | Dashboard; daftar kelas yang diampu; daftar mahasiswa perwalian; input dan update nilai |
| **Mahasiswa** | Dashboard; profil dan dosen wali; jadwal kelas; KHS dengan fitur cetak |

### Konversi Nilai

| Nilai Angka | Huruf | Bobot |
| --- | --- | --- |
| 85 - 100 | A | 4.0 |
| 80 - < 85 | AB | 3.5 |
| 70 - < 80 | B | 3.0 |
| 65 - < 70 | BC | 2.5 |
| 60 - < 65 | C | 2.0 |
| 50 - < 60 | D | 1.0 |
| 0 - < 50 | E | 0.0 |

**IPK** = total (bobot × SKS) ÷ total SKS.

---

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Backend | CodeIgniter 4 (instalasi manual, tanpa Composer), PHP 8.2+ |
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5 (CDN) |
| Database | MySQL / MariaDB, driver `MySQLi` |
| Server Lokal | XAMPP (Apache) |
| Arsitektur | MVC (Model, View, Controller) |

---

## Struktur Database

Nama database: `db_simak`

| Tabel | Keterangan | Relasi (Foreign Key) |
| --- | --- | --- |
| `users` | Akun login dan role | - |
| `dosen` | Profil dosen | `user_id` → `users.id` |
| `mahasiswa` | Profil mahasiswa dan dosen wali | `user_id` → `users.id`, `dosen_wali_id` → `dosen.id` |
| `mata_kuliah` | Kode, nama, SKS, dan semester | - |
| `kelas` | Jadwal perkuliahan | `mata_kuliah_id` → `mata_kuliah.id`, `dosen_id` → `dosen.id` |
| `nilai` | Nilai angka dan huruf | `mahasiswa_id` → `mahasiswa.id`, `kelas_id` → `kelas.id` |

```mermaid
erDiagram
    users ||--o| dosen : "memiliki akun"
    users ||--o| mahasiswa : "memiliki akun"
    dosen ||--o{ mahasiswa : "menjadi wali"
    dosen ||--o{ kelas : "mengampu"
    mata_kuliah ||--o{ kelas : "dibuka sebagai"
    mahasiswa ||--o{ nilai : "memperoleh"
    kelas ||--o{ nilai : "menghasilkan"
```

> **Catatan:** tidak ada tabel KRS. Tabel `nilai` sekaligus mencatat peserta kelas, sehingga kelas muncul di jadwal mahasiswa setelah nilainya diinput.

---

## Struktur Folder

```text
simak/
├── app/
│   ├── Config/
│   │   └── Routes.php
│   ├── Controllers/
│   │   ├── Admin/             # Users, Dosen, Mahasiswa, MataKuliah, Kelas
│   │   ├── Dosen/             # Kelas, Nilai, Perwalian
│   │   ├── Mahasiswa/         # Profil, Jadwal, Khs
│   │   ├── AuthController.php
│   │   └── DashboardController.php
│   ├── Filters/
│   │   └── AuthFilter.php
│   ├── Models/                # UserModel, NilaiModel, dan model lainnya
│   └── Views/
│       ├── auth/              # Halaman login
│       ├── layout/            # Template utama
│       ├── perkuliahan/       # Halaman dosen
│       ├── studi/             # Halaman mahasiswa
│       └── ...                # Halaman admin dan dashboard
├── database/
│   └── db_simak.sql           # Skema dan data awal
├── public/                    # index.php (pintu masuk aplikasi)
├── system/                    # Core CodeIgniter 4
├── writable/                  # Cache, log, session
├── env                        # Contoh konfigurasi
├── spark
└── README.md
```

---

## Akun Demo

| Role | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `admin123` |
| Dosen | `dosen1` | `dosen123` |
| Mahasiswa | `2201001` | `mhs123` |

---

**Final Project Web Framework** · Teknik Informatika · Institut Teknologi Sepuluh Nopember · 2026
