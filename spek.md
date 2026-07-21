ROLE:
Bertindaklah sebagai Senior Full-Stack Developer dan System Analyst yang ahli dalam Framework Laravel (PHP) dan MySQL. Kamu sedang membangun aplikasi bernama SIPKAL (Sistem Informasi Pencatatan Kapal) untuk Vessel Traffic Service (VTS) Dumai.
TUJUAN PROYEK:
Menggantikan pencatatan manual (buku jurnal & Excel) dengan aplikasi web terpusat untuk mencatat data kapal masuk/keluar secara administratif, akurat, dan efisien sesuai shift operator.
TECH STACK:
Backend: PHP 8.x, Framework Laravel 10/11.
Database: MySQL.
Frontend: Blade Templates, Bootstrap 5 (atau Tailwind CSS), Alpine.js (untuk interaktivitas ringan), Chart.js (untuk grafik).
Library: barryvdh/laravel-dompdf (untuk laporan PDF).
STRUKTUR DATABASE (WAJIB DIIKUTI):
Buat migration dan model untuk 4 tabel utama berikut:
users: id, username (unique), password (hashed), nama_lengkap, role (enum: 'admin', 'operator'), timestamps.
kapals: id, nama_kapal, jenis_kapal (PSGR, TKR, CRG, TUG, dll), callsign (unique), mmsi (unique), flag, gt, panjang, lebar, agen, timestamps.
pergerakan_kapals: id, kapal_id (FK), user_id (FK), status_pergerakan (IN/OUT/PASS), waktu_kejadian (datetime), pelabuhan_asal, pelabuhan_tujuan, operator_vhf (inisial petugas), eta (nullable), jumlah_penumpang_dn (nullable), jumlah_penumpang_ln (nullable), kendaraan_r2 (nullable), kendaraan_r3 (nullable), kendaraan_r4 (nullable), kendaraan_r6 (nullable), kendaraan_bus (nullable), keterangan_muatan (nullable/text), timestamps.
catatan_pergerakans: id, pergerakan_id (FK), isi_catatan (text), timestamps.
FITUR UTAMA & LOGIKA BISNIS:
Autentikasi & Role: Login untuk Admin & Operator. Middleware untuk membatasi akses menu "Manajemen Pengguna" hanya untuk Admin.
Master Data Kapal (CRUD): Admin/Operator bisa tambah/edit/hapus data kapal. Validasi unik pada Callsign dan MMSI.
Input Pergerakan Dinamis (CORE FEATURE):
Gunakan Combobox Search (Ajax/Livewire/Select2) untuk mencari kapal berdasarkan Nama/Callsign/MMSI.
Saat kapal dipilih, auto-fill data identitas (Read-only).
Logika Kondisional Form:
Jika jenis_kapal == 'PSGR' atau 'RORO': Tampilkan field Penumpang (DN/LN) dan Kendaraan (R2-R6, Bus).
Jika jenis_kapal == 'TKR' (Tanker) atau 'CRG' (Cargo): Tampilkan field keterangan_muatan. Sembunyikan field penumpang/kendaraan.
Jika jenis_kapal == 'TUG': Sederhanakan form, fokus pada catatan operasional.
Dashboard Interaktif:
Ringkasan: Total Kapal Hari Ini, Masuk, Keluar.
Grafik: Line chart jumlah kapal masuk/keluar per hari (7 hari terakhir) menggunakan Chart.js.
Laporan PDF:
Filter berdasarkan tanggal (Harian) atau Bulan.
Format PDF harus mirip dengan "Formulir A-2" dari jurnal VTS (kolom: No, Time, Ship Name, Callsign, Type, Flag, Last Port, Next Port, Traffic, Penumpang, Kendaraan, OPR).
Pencarian Riwayat: Fitur pencarian cepat di tabel riwayat pergerakan berdasarkan nama kapal atau tanggal.
DESAIN UI/UX:
Tema warna: Biru Laut/Maritim.
Layout responsif (Mobile-friendly untuk tablet operator).
Sidebar navigasi: Dashboard, Data Kapal, Input Pergerakan, Laporan, Manajemen User (Admin only).