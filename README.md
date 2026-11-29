# SAVRA — Smart AI-Powered Personal Finance Management System

<p align="center">
  <img src="public/images/savra-preview.png" alt="SAVRA Logo" width="120" onerror="this.style.display='none'">
</p>

<p align="center">
  <strong>Sistem Informasi Pengelolaan Keuangan Pribadi Cerdas Berbasis Web</strong><br>
  <em>Laravel 13 · Bootstrap 5.3 · MySQL · Role-Based Access Control · AI-Powered</em>
</p>

---

## 1. Latar Belakang & Masalah yang Diselesaikan

Banyak individu dan keluarga menghadapi tantangan dalam mengelola keuangan harian:
- **Pencatatan Manual yang Melelahkan:** Pencatatan di buku fisik atau spreadsheet konvensional sering terlupakan.
- **Ketiadaan Batas Harian yang Jelas:** Pengguna tidak tahu berapa uang yang *benar-benar aman* dihabiskan hari ini tanpa mengorbankan tabungan atau kewajiban bulanan.
- **Anggaran Sering Jebol:** Sulit memantau batas pengeluaran per kategori secara real-time.
- **Target Tabungan Gagal Tercapai:** Uang tabungan sering terpakai karena tercampur dengan saldo operasional harian.
- **Analisis Finansial yang Butuh Waktu:** Menghitung tren bulanan, pos paling boros, atau memproyeksikan arus kas ke depan memerlukan kalkulasi manual yang rumit.

**SAVRA** hadir sebagai solusi komprehensif, menghubungkan seluruh data keuangan ke dalam **satu sistem terpusat (One System, One Database)** dengan bantuan kecerdasan buatan (*AI-powered natural language processing*).

---

## 2. Fitur Utama Lintas Peran

### 👤 Pengguna (My Financial Space)
1. **Personal Dashboard:** 4 kartu metrik utama (Saldo Bersih, Pemasukan Bulan Ini, Pengeluaran Bulan Ini, Sisa Anggaran), Chart.js tren arus kas 6 bulan, diagram donat pengeluaran per kategori, daftar transaksi terbaru, dan progres target tabungan.
2. **Pemasukan & Pengeluaran:** CRUD transaksi lengkap dengan filter kategori, rentang tanggal, pencarian, dan pagination.
3. **Riwayat Transaksi Terpadu:** Penggabungan seluruh transaksi kas masuk dan keluar dengan filter dinamis.
4. **Manajemen Kategori:** Kategori sistem default + kategori kustom personal pengguna.
5. **Manajemen Anggaran (Budgeting):** Penetapan batas anggaran per kategori dan bulan. Dilengkapi indikator visual cerdas:
   - 🟢 Hijau: Aman (<80%)
   - 🟡 Kuning: Peringatan (80% - 100%)
   - 🔴 Merah: Overbudget (>100%)
6. **Daily Safe-to-Spend Calculator:** Kalkulator matematis otomatis yang menghitung batas belanja aman per hari berdasarkan formula:
   $$\text{Safe-to-Spend} = \frac{\text{Total Saldo} - \text{Alokasi Tabungan Target}}{\text{Sisa Hari Bulan Berjalan}}$$
7. **Target Tabungan (Savings Goals):** Penetapan target tabungan dengan histori setoran (`savings_contributions`) dan progress bar otomatis.
8. **Spending Intelligence:** Analisis 5 kategori pengeluaran terbesar, perbandingan MoM (*Month-over-Month*), serta deteksi transaksi tidak wajar (*anomalous outliers*).
9. **What-If Purchase Simulator:** Simulasi dampak pembelian barang impian terhadap likuiditas kas, batas harian aman, dan anggaran sebelum uang benar-benar dibelanjakan (tanpa mengubah saldo nyata).
10. **Financial Forecast:** Proyeksi matematis saldo kas 1–3 bulan ke depan berbasis rata-rata arus kas historis.
11. **AI Smart Recording:** Input transaksi menggunakan bahasa alami (contoh: *"Beli nasi goreng 25000 kemarin dan bayar wifi 250000"*). Dilengkapi Speech-to-Text via Web Speech API. Transaksi disimpan sebagai draft terlebih dahulu dan membutuhkan konfirmasi pengguna.
12. **AI Finance Assistant:** Chatbot interaktif berbahasa Indonesia yang memahami konteks keuangan aktual pengguna (saldo, Safe-to-Spend, kategori boros, dll).
13. **Kalender Finansial:** Visualisasi jadwal pemasukan dan pengeluaran per tanggal dalam kalender bulanan.
14. **Laporan & Ekspor CSV:** Unduh laporan keuangan berkala dalam format CSV siap olah di Excel.
15. **Pengaturan Profil:** Kelola data diri, ganti password, target pendapatan bulanan, dan saldo awal.

### 🛡️ Administrator (Admin Center)
1. **Admin Dashboard:** Statistik agregat sistem (total pengguna terdaftar, pengguna aktif, total volume transaksi agregat, tiket bantuan terbuka).
2. **User Management:** Daftar akun pengguna, aktivasi/deaktivasi akun (*toggle status*), dan pembaruan peran (*role management*).
3. **Category Management:** Pengelolaan kategori default sistem (tersedia untuk seluruh pengguna).
4. **Announcement Management:** Pembuatan dan publikasi pengumuman sistem kepada pengguna.
5. **Support Center:** Manajemen tiket keluhan/bantuan pengguna dengan fitur balas langsung.
6. **System Aggregate Reports:** Laporan performa keuangan dan penggunaan platform secara menyeluruh.
7. **Audit Log Operasional:** Pemantauan jejak aktivitas operasional pengguna dan admin.

### 💻 Developer (System Control Center)
1. **System Overview:** Pemantauan status runtime PHP, versi framework Laravel, status koneksi database, ukuran database, dan driver sistem.
2. **Server Monitoring:** Informasi detail environment, OS, memori, CPU, disk space, dan ekstensi PHP.
3. **Database Monitoring:** Statistik tabel MySQL, baris data, status collation, dan latency database.
4. **API Management:** Katalog rute web dan API aktif sistem SAVRA.
5. **AI Configuration:** Pengaturan Gemini API Key, model selection (Gemini 1.5 Flash), temperature, dan status fallback heuristik.
6. **AI Performance Monitoring:** Analisis log pemanggilan AI, token usage, dan tingkat keberhasilan prompt.
7. **Application Logs:** Log viewer real-time untuk membaca file `laravel.log` dengan fitur filter dan pembersihan log.
8. **Security Monitoring:** Pemantauan upaya login gagal, status enkripsi session, dan konfigurasi keamanan HTTP.
9. **Backup & Recovery:** Pembuatan cadangan database instan (*SQL Dump*) dan fitur unduh file `.sql`.
10. **System Configuration:** Pengaturan global aplikasi (nama sistem, mata uang default, email kontak admin).
11. **Feature Management (Feature Flags):** Tombol toggle real-time untuk mengaktifkan/menonaktifkan modul sistem (AI, Registrasi Publik, Ekspor CSV, Simulator, Forecast).
12. **Full System Audit Trail:** Jejak audit mendalam seluruh modul sistem dengan pagination dan filter aksi/modul.

---

## 3. Teknologi yang Digunakan

| Komponen | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 13.x (PHP 8.3+ / 8.4) |
| **Database** | MySQL / MariaDB (XAMPP) |
| **Frontend UI** | Blade Template Engine, Bootstrap 5.3, Bootstrap Icons |
| **Data Visualization** | Chart.js 4.4 |
| **Styling & Theme** | SAVRA Master Design System (`savra.css`) — Deep Navy (`#101D33`), Teal (`#20B8A8`), Mint (`#8CE6C0`), Glowing Blue accents |
| **Interactive Auth** | Lamp Login V3 — Animasi lampu meja dengan saklar tali (*pull-cord*), parallax koin, dan pemilih role instan |
| **AI Engine** | Google Gemini 1.5 Flash API + Advanced Heuristic Rule-based NLP Engine (Offline Fallback) |

---

## 4. Persyaratan Sistem

- **XAMPP** (Apache 2.4 + MySQL / MariaDB 10.4+)
- **PHP** versi 8.3 atau lebih baru (diuji pada PHP 8.4.28, dengan ekstensi: `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`, `zip`)
- **Web Browser** modern (Chrome, Edge, Firefox, Safari)

---

## 5. Cara Instalasi & Menjalankan di XAMPP

### Langkah 1: Penempatan Proyek
Pastikan folder proyek berada di direktori `htdocs` XAMPP:
```
C:\xampp\htdocs\SAVRA
```

### Langkah 2: Jalankan Layanan Apache & MySQL di XAMPP
Buka **XAMPP Control Panel**, lalu klik **Start** pada:
- **Apache** (Port 80)
- **MySQL** (Port 3306)

### Langkah 3: Konfigurasi Database `.env`
Buka file `C:\xampp\htdocs\SAVRA\.env` dan pastikan konfigurasi database sesuai:
```env
APP_NAME=SAVRA
APP_ENV=local
APP_KEY=base64:c0l2yGg0oV8Y+m3s+Wz8eI7kL6u6o3iL4h8n8j6h8g4=
APP_DEBUG=true
APP_URL=http://localhost/SAVRA/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=savra_db
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 4: Migrasi & Seeder Database
Buka terminal / PowerShell di direktori `C:\xampp\htdocs\SAVRA`:
```bash
php artisan migrate:fresh --seed
```
*Perintah ini akan membuat database `savra_db` (jika belum ada), membangun seluruh 19 tabel, dan mengisi data demo realistis.*

### Langkah 5: Akses Aplikasi di Browser
Buka browser dan navigasikan ke alamat:
```
http://localhost/SAVRA
```
*(Aplikasi akan secara otomatis mengarahkan ke halaman login `http://localhost/SAVRA/public/login`)*

---

## 6. Akun Demo untuk Pengujian Lokal

Gunakan akun-akun berikut untuk menguji masing-masing hak akses peran:

| Peran (Role) | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| 💻 **Developer** | `developer@savra.id` | `password` | Akses penuh ke System Control Center, Monitoring & Feature Flags |
| 🛡️ **Admin** | `admin@savra.id` | `password` | Akses ke Admin Center, User Management, Tiket & Laporan Agregat |
| 👤 **Pengguna 1** | `user@savra.id` | `password` | Budi Pratama (Saldo: Rp 21jt, transaksi lengkap, target tabungan aktif) |
| 👤 **Pengguna 2** | `siti@savra.id` | `password` | Siti Rahma (Akun pengguna sekunder untuk menguji isolasi data) |

> 💡 **Fitur Cepat:** Pada halaman login (*Lamp Login V3*), klik salah satu dari tombol pill **"User Demo"**, **"Admin Demo"**, atau **"Developer Demo"** untuk otomatis mengisi email dan password!

---

## 7. Skema Database (19 Tabel)

Aplikasi SAVRA menggunakan arsitektur relasional satu database terpusat:

```
┌────────────────────────────────────────────────────────────────────────┐
│                               SAVRA_DB                                 │
├────────────────────────────────────────────────────────────────────────┤
│ 1. users                   : Akun, role (dev/admin/user), saldo awal   │
│ 2. categories              : Kategori default (admin) & kustom (user)  │
│ 3. transactions            : Transaksi kas masuk (income) & keluar     │
│ 4. budgets                 : Batas anggaran bulanan per kategori       │
│ 5. savings_goals           : Target tabungan dan progres pencapaian    │
│ 6. savings_contributions   : Riwayat setoran untuk setiap target       │
│ 7. announcements           : Pengumuman admin kepada pengguna          │
│ 8. support_tickets         : Tiket keluhan/bantuan dan balasan admin   │
│ 9. audit_logs              : Rekam jejak aktivitas operasional/sistem  │
│ 10. ai_usage_logs          : Rekam pemanggilan dan token AI            │
│ 11. system_settings        : Konfigurasi global & feature flags        │
│ 12. sessions               : Manajemen sesi autentikasi Laravel        │
│ 13. cache & cache_locks    : Sistem cache performa tinggi              │
│ 14. jobs & failed_jobs     : Antrean pemrosesan background             │
│ 15. migrations             : Riwayat migrasi skema database            │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 8. Audit Konektivitas Antarfitur & Database

| Fitur | Tabel DB | Model | Controller / Service | Status CRUD | Otorisasi & Isolasi |
| :--- | :--- | :--- | :--- | :---: | :---: |
| **Autentikasi & Sesi** | `users`, `sessions` | `User` | `AuthController` | ✅ CRU- | ✅ Role Middleware |
| **Transaksi Pemasukan** | `transactions`, `categories` | `Transaction` | `TransactionController` / `BalanceService` | ✅ CRUD | ✅ `auth()->id()` scoped |
| **Transaksi Pengeluaran** | `transactions`, `categories` | `Transaction` | `TransactionController` / `BalanceService` | ✅ CRUD | ✅ `auth()->id()` scoped |
| **Kategori Transaksi** | `categories` | `Category` | `CategoryController` | ✅ CRUD | ✅ `availableFor()` scope |
| **Anggaran Bulanan** | `budgets`, `transactions` | `Budget` | `BudgetController` / `BudgetService` | ✅ CR-D | ✅ `auth()->id()` scoped |
| **Safe-to-Spend** | `users`, `transactions`, `savings_goals` | - | `SafeSpendController` / `SafeToSpendService` | ✅ R-- | ✅ Matematika terpusat |
| **Target Tabungan** | `savings_goals`, `savings_contributions` | `SavingsGoal` | `SavingsController` / `SavingsGoalService` | ✅ CRUD | ✅ DB Transaction safe |
| **AI Smart Recording** | `transactions`, `categories`, `ai_usage_logs`| `AiUsageLog` | `AiController` / `AiFinanceService` | ✅ CR-- | ✅ Konfirmasi manual draft |
| **AI Assistant Chat** | `ai_usage_logs` | `AiUsageLog` | `AiController` / `AiFinanceService` | ✅ CR-- | ✅ Data terisolasi pengguna |
| **What-If Simulator** | `budgets`, `transactions` | - | `SimulatorController` | ✅ R-- | ✅ Simulasi in-memory |
| **Financial Forecast** | `transactions` | - | `ForecastController` / `FinancialForecastService` | ✅ R-- | ✅ Proyeksi 3 bulan |
| **Ekspor Laporan CSV** | `transactions` | - | `ReportController` | ✅ R-- | ✅ Streaming download CSV |
| **User Mgmt (Admin)** | `users` | `User` | `UserManagementController` | ✅ CRUD | ✅ Role admin required |
| **Tiket Bantuan** | `support_tickets` | `SupportTicket` | `SupportController` / `SupportCenterController` | ✅ CRU- | ✅ Balasan admin |
| **Feature Flags (Dev)**| `system_settings` | `SystemSetting` | `FeatureManagementController` | ✅ RU- | ✅ Superuser developer |
| **Backup SQL (Dev)** | All DB tables | - | `BackupController` | ✅ CR-- | ✅ Unduh file `.sql` murni |

---

## 9. Struktur Kode Terorganisir (Service Pattern)

Logika perhitungan bisnis tidak ditumpuk di dalam controller atau view Blade, melainkan dipusatkan di dalam direktori `app/Services/`:
- `BalanceService.php`: Perhitungan saldo total, kas masuk, kas keluar, tren 6 bulan, dan distribusi kategori.
- `SafeToSpendService.php`: Logika perhitungan batas harian aman dengan proteksi tabungan dan sisa hari bulan berjalan.
- `BudgetService.php`: Perhitungan realisasi pengeluaran terhadap anggaran dan status peringatan persentase.
- `SavingsGoalService.php`: Pengelolaan target tabungan dan setoran berkala berbasis *database transaction*.
- `SpendingIntelligenceService.php`: Analisis tren pengeluaran MoM dan deteksi transaksi anomali (*outliers*).
- `FinancialForecastService.php`: Kalkulasi matematis proyeksi saldo masa depan.
- `AiFinanceService.php`: Integrasi Google Gemini API dengan fallback cerdas ke mesin *rule-based heuristic NLP*.
- `AuditLogService.php`: Pencatatan log aktivitas sistem dan operasional secara aman.

---

## 10. Lisensi & Hak Cipta

Aplikasi ini dikembangkan untuk proyek **SAVRA (Smart Personal Finance Management Platform)**. Seluruh hak cipta dilindungi.
