# PRD Logistik_RSMM

**Sistem Informasi Pengajuan dan Inventaris Logistik — RS Muhammadiyah Mardhatillah Randudongkal**

Versi 1.0 · Oktober 2026 · Status: Draft untuk review · Pemilik produk: Kepala Logistik & Tim IT RSMM

## 1. Ringkasan & Latar Belakang

Logistik_RSMM adalah aplikasi web manajemen logistik terpadu untuk mendigitalkan proses pengajuan permintaan barang internal dan pengelolaan inventaris di RS Muhammadiyah Mardhatillah Randudongkal.

Saat ini proses berjalan manual melalui buku ekspedisi fisik dan lembar spreadsheet. Akibatnya rekonsiliasi data lambat, riwayat transaksi berisiko hilang, tidak ada visibilitas status pesanan bagi ruangan, dan pencatatan aset belum selaras dengan standar ASPAK Kemenkes.

### 1.1 Masalah yang Diselesaikan

| No | Masalah Saat Ini | Dampak |
| --- | --- | --- |
| 1 | Pengajuan via buku ekspedisi fisik | Data tercecer, sulit dilacak dan diaudit |
| 2 | Rekap stok di spreadsheet terpisah | Rekonsiliasi lambat, rawan selisih |
| 3 | Ruangan tidak tahu status pesanan | Perawat bolak-balik ke gudang |
| 4 | Tidak ada pembatasan jadwal & kuota yang terotomasi | Pengajuan tidak teratur, pemborosan (mis. tisu) |
| 5 | Pengeluaran darurat tidak terdokumentasi rapi | Stok keluar tanpa jejak |
| 6 | Pencatatan aset belum standar ASPAK | Sulit pelaporan dan akreditasi |

### 1.2 Profil Sistem

| Parameter | Spesifikasi |
| --- | --- |
| Nama sistem | Logistik_RSMM |
| Platform | Web application, mobile-optimized untuk sisi ruangan |
| Akses ruangan | Scan QR Code meja, tanpa login (zero-authentication) |
| Integrasi eksternal | WhatsApp Gateway API (Fonnte / Wablas) |
| Standar inventaris | ASPAK Kemenkes RI |
| Cakupan | 31 unit ruangan |

## 2. Goals

### 2.1 Tujuan Produk

1. **Digitalisasi penuh** alur pengajuan barang dari ruangan ke gudang, menggantikan buku ekspedisi fisik.
2. **Mempercepat pelayanan gudang** dengan target SLA penyiapan barang ±10 menit per pesanan.
3. **Transparansi status** — ruangan dapat memantau tiket secara live dan menerima notifikasi WhatsApp saat barang siap.
4. **Disiplin pengajuan** melalui aturan jadwal (Senin & Kamis), kuota, dan jalur CITO yang terdokumentasi.
5. **Akurasi stok & aset** dengan pencatatan mutasi otomatis dan data inventaris sesuai 9 parameter ASPAK.
6. **Pelaporan instan** — laporan mutasi harian/bulanan diekspor ke Excel tanpa rekap manual.

### 2.2 Indikator Keberhasilan (Success Metrics)

Target berikut adalah usulan awal dan perlu divalidasi bersama manajemen logistik.

| Metrik | Target |
| --- | --- |
| Unit ruangan yang menggunakan sistem | 31 dari 31 unit dalam 1 bulan setelah go-live |
| Pesanan disiapkan dalam ≤ 10 menit | ≥ 90% dari seluruh pesanan |
| Pengajuan yang tercatat digital (bukan buku fisik) | 100% |
| Selisih stok sistem vs fisik saat stock opname | ≤ 2% |
| Waktu pembuatan laporan mutasi bulanan | < 5 menit (sebelumnya manual) |
| Pengajuan di luar aturan tanpa alasan CITO | 0 |

### 2.3 Non-Goals

Tidak termasuk dalam versi 1.0: integrasi dengan SIMRS/e-Procurement, modul pembelian (purchase order), pengelolaan keuangan/anggaran

## 3. Pengguna & Hak Akses

| Peran | Profil | Metode Akses | Fungsi Utama |
| --- | --- | --- | --- |
| Staf Unit Ruangan | Perawat, bidan, penunjang medis, staf administrasi (31 unit) | Scan QR Code meja, tanpa login | Mengajukan barang, memantau tiket, menyimpan kontak lokal |
| Petugas Gudang | Operator & staf pelaksana Gudang Logistik | Login username & password di PC Gudang | Mengelola antrean, SLA, notifikasi WA, pengeluaran darurat, serah terima |
| Super Admin | Kepala Logistik & Tim IT | Login akun administrator terenkripsi | Master data, QR meja, barang masuk, konfigurasi WA, laporan |

### 3.1 Daftar 31 Unit Ruangan

| Kelompok | Unit |
| --- | --- |
| Medis & Rawat Inap (11) | IGD, ICU, VK (Kamar Bersalin), Marwah, Arrohmah, Roudhoh, Arafah 1, Arafah 2, Prima, IBS (Bedah Sentral), Perinatologi |
| Penunjang Medis (9) | Radiologi, Laboratorium, Farmasi, Gizi, CSSD, Rekam Medis, Poliklinik, Kesling, PPI |
| Manajemen & Operasional (11) | Fastco, Laundry, Keuangan, Kasir, SDI (HRD), Casemix, IT, Teknisi, Elektromedis, Logistik, AIK |

## 4. Fitur

### 4.1 Aturan Bisnis

| Kode | Aturan |
| --- | --- |
| BR-01 | Pengajuan rutin hanya dibuka **Senin dan Kamis**. Di luar hari tersebut form terkunci otomatis. |
| BR-02 | Item **Tisu** hanya muncul pada hari **Senin**. Kuota maksimal **1 pcs** per pengajuan untuk 30 unit. |
| BR-03 | Unit **Radiologi** boleh mengajukan Tisu hingga maksimal **3 pcs per minggu** (kebutuhan USG). |
| BR-04 | Pengajuan di luar jadwal atau melebihi kuota wajib melalui **jalur CITO**: centang opsi darurat, isi alasan mendesak, dan isi nama Kepala Ruangan (Karu) yang menyetujui. |
| BR-05 | Setiap pesanan masuk memicu timer **SLA ±10 menit**. |
| BR-06 | Perubahan status menjadi **Siap Diambil** otomatis mengirim pesan WhatsApp ke nomor pemohon. |
| BR-07 | Setiap perubahan stok (masuk, keluar) harus tercatat sebagai mutasi yang tidak dapat dihapus. |

### 4.2 Portal Pengajuan Barang (Ruangan, Zero-Login)

| ID | Fitur | Deskripsi | Prioritas |
| --- | --- | --- | --- |
| F-01 | Kunci lokasi otomatis | QR Code membawa token unit; identitas unit terkunci tanpa pilih manual | Must |
| F-02 | Penyimpanan kontak | Nama dan No. WhatsApp pemohon disimpan di LocalStorage browser | Must |
| F-03 | Katalog multi-item | Memilih beberapa barang habis pakai dan mengisi jumlah dalam satu tiket | Must |
| F-04 | Validasi jadwal & kuota | Form terkunci di luar Senin/Kamis; Tisu hanya Senin; kuota dicek otomatis | Must |
| F-05 | Mode CITO | Opsi darurat dengan alasan dan nama Karu penyetuju | Must |
| F-06 | Live tracking | Status tiket (Diajukan, Diproses, Siap Diambil, Selesai) terlihat real-time | Must |
| F-07 | Riwayat tiket | Daftar tiket terakhir milik perangkat/kontak yang sama | Should |

### 4.3 Dashboard Petugas Gudang (Live Queue Board)

| ID | Fitur | Deskripsi | Prioritas |
| --- | --- | --- | --- |
| F-08 | Antrean real-time | Papan pesanan masuk berbasis Livewire tanpa reload halaman | Must |
| F-09 | Indikator SLA | Timer visual hitung mundur 10 menit; berubah merah saat batas terlewati | Must |
| F-10 | Update status | Alur Diajukan → Diproses → Siap Diambil → Selesai | Must |
| F-11 | Trigger WhatsApp | Satu klik "Siap Diambil" mengirim pesan ke pemohon | Must |
| F-12 | Serah terima digital | Konfirmasi penerimaan barang satu klik, menggantikan logbook fisik | Must |
| F-13 | Penanda tiket | Badge Oranye untuk luar jadwal, Merah untuk CITO | Must |

### 4.4 Pengeluaran Barang Darurat (Walk-In / CITO)

| ID | Fitur | Deskripsi | Prioritas |
| --- | --- | --- | --- |
| F-14 | Modal pengeluaran kilat | Form 3 isian: Unit Ruangan, Barang, Jumlah Pengeluaran; langsung memotong stok dan mencatat mutasi | Must |

### 4.5 Input & Manajemen Barang Masuk

| ID | Fitur | Deskripsi | Prioritas |
| --- | --- | --- | --- |
| F-15 | Barang habis pakai (BMHP & ATK) | Nama barang, kategori, satuan, jumlah masuk, tanggal penerimaan | Must |
| F-16 | Barang inventaris (ASPAK) | Pencatatan aset dengan 9 parameter wajib (lihat 4.6) | Must |

### 4.6 Sembilan Parameter Inventaris ASPAK

| No | Parameter | Keterangan |
| --- | --- | --- |
| 1 | Nomor Urut | Urutan pencatatan |
| 2 | Nama Alat | Nama aset/alat |
| 3 | Nomor Inventaris | Registrasi internal RS |
| 4 | Nomor Seri / SN | Serial number pabrik fisik |
| 5 | Merk | Merek produsen |
| 6 | Tipe / Model | Tipe atau model alat |
| 7 | Tahun Pengadaan | Tahun alat diperoleh |
| 8 | Distributor Rekanan | Vendor penyedia |
| 9 | Izin Edar Kemenkes | Nomor AKL / AKD |

### 4.7 Administrasi & Pelaporan

| ID | Fitur | Deskripsi | Prioritas |
| --- | --- | --- | --- |
| F-17 | Master 31 unit & cetak QR | CRUD unit, generate dan cetak stiker QR meja per unit | Must |
| F-18 | Konfigurasi WhatsApp Gateway | Pengaturan token/API Fonnte atau Wablas, template pesan, tes kirim | Must |
| F-19 | Laporan mutasi | Ekspor mutasi stok harian dan bulanan ke Excel (.xlsx) siap cetak | Must |
| F-20 | Manajemen akun | Kelola akun petugas gudang dan admin | Must |
| F-21 | Master barang & kuota | Kelola katalog barang, aturan hari tampil, dan kuota per unit | Should |
| F-22 | Peringatan stok minimum | Notifikasi di dashboard bila stok di bawah batas | Could |

### 4.8 Alur Utama (Ringkas)

1. Staf scan QR meja → form terbuka dengan unit terkunci.
2. Sistem cek hari dan kuota; jika di luar aturan, staf harus mengaktifkan jalur CITO.
3. Staf memilih barang, jumlah, mengisi nama & WhatsApp, lalu mengirim.
4. Tiket muncul di Live Queue Board gudang dan timer SLA 10 menit mulai.
5. Petugas menyiapkan barang dan menekan "Siap Diambil"; WhatsApp terkirim ke pemohon.
6. Pemohon mengambil barang; petugas menekan konfirmasi serah terima; stok terpotong dan mutasi tercatat.

## 5. UI/UX

### 5.1 Prinsip Desain

| Sisi | Prinsip |
| --- | --- |
| Ruangan | Mobile-first, clean UI, tombol minimal 48 px agar nyaman disentuh, alur sependek mungkin (tanpa login) |
| Gudang & Admin | Dashboard desktop berkerapatan informasi tinggi, status terbaca sekilas dari warna badge |

### 5.2 Identitas Visual

| Elemen | Spesifikasi |
| --- | --- |
| Warna utama | Hijau Medis / Muhammadiyah modern: #0D7A5F dan #059669 |
| Latar | Slate netral #F8FAFC |
| Font | Plus Jakarta Sans atau Inter |

### 5.3 Sistem Badge Status

| Warna | Makna |
| --- | --- |
| Hijau | Siap Diambil / Selesai |
| Oranye | Pengajuan Luar Jadwal |
| Merah | Darurat CITO / Batas SLA terlewati |

### 5.4 Daftar Layar

| Area | Layar |
| --- | --- |
| Ruangan | Form pengajuan (unit terkunci) · Katalog & keranjang · Konfirmasi tiket · Live tracking & riwayat · Halaman form terkunci (informasi jadwal) · Mode CITO |
| Gudang | Login · Live Queue Board · Detail tiket & serah terima · Modal pengeluaran darurat |
| Admin | Dashboard ringkasan · Master unit & cetak QR · Master barang · Input barang masuk (BMHP/ATK) · Input aset ASPAK · Konfigurasi WhatsApp · Laporan mutasi · Manajemen akun |

### 5.5 Pertimbangan UX

- Pesan terkunci di luar jadwal menjelaskan kapan form dibuka berikutnya dan menawarkan jalur CITO.
- Nomor WhatsApp divalidasi formatnya (awalan 08/62) sebelum kirim.
- Notifikasi suara/visual pada Live Queue Board saat tiket baru masuk.
- Konfirmasi dua langkah untuk aksi yang memotong stok (serah terima, pengeluaran darurat).
- Teks berbahasa Indonesia, kontras warna memadai, dan ukuran font terbaca di layar kecil.

## 6. Database Overview

Database menggunakan MySQL. Berikut gambaran entitas utama; skema detail (tipe data, index, constraint) disusun pada fase desain teknis.

### 6.1 Daftar Tabel

| Tabel | Fungsi | Kolom Kunci |
| --- | --- | --- |
| users | Akun petugas gudang dan super admin | id, name, username, password, role, is_active |
| units | Master 31 unit ruangan | id, name, group, qr_token, is_active |
| item_categories | Kategori barang habis pakai | id, name |
| items | Master barang habis pakai (BMHP & ATK) | id, category_id, name, unit_of_measure, stock, min_stock, available_days, is_active |
| item_quotas | Aturan kuota per barang per unit | id, item_id, unit_id (nullable), max_qty, period (per_request / per_week) |
| requests | Header tiket pengajuan | id, ticket_no, unit_id, requester_name, requester_phone, is_cito, is_off_schedule, cito_reason, approved_by_karu, status, submitted_at, sla_due_at, ready_at, handed_over_at, handled_by |
| request_items | Detail barang per tiket | id, request_id, item_id, qty |
| request_status_logs | Riwayat perubahan status tiket | id, request_id, status, changed_by, created_at |
| stock_movements | Ledger mutasi stok (masuk/keluar) | id, item_id, type (in / out / walk_in), qty, unit_id, request_id (nullable), reference, created_by, created_at |
| stock_receipts | Penerimaan barang masuk | id, item_id, qty, received_date, supplier, created_by |
| assets | Inventaris ASPAK | id, seq_no, name, inventory_no, serial_no, brand, model, procurement_year, vendor, kemenkes_permit_no |
| whatsapp_logs | Log pengiriman notifikasi | id, request_id, phone, message, status, response, sent_at |
| settings | Konfigurasi sistem (WA gateway, template pesan, SLA menit) | key, value |

### 6.2 Relasi Utama

- units 1—N requests; requests 1—N request_items; items 1—N request_items.
- requests 1—N request_status_logs dan 1—N whatsapp_logs.
- items 1—N stock_movements dan 1—N stock_receipts; stock_movements dapat merujuk ke requests (pengeluaran dari tiket) atau berdiri sendiri (walk-in).
- users 1—N requests (handled_by), stock_movements, dan stock_receipts (created_by).
- assets berdiri mandiri dan dapat dikembangkan menjadi relasi ke units (lokasi alat) pada versi lanjut.

### 6.3 Catatan Desain Data

- Stok pada items dihitung dan diperbarui melalui stock_movements agar dapat diaudit; mutasi tidak boleh dihapus, hanya dikoreksi dengan mutasi baru.
- Nomor inventaris dan nomor seri pada assets bersifat unik.
- qr_token pada units berupa string acak yang sulit ditebak, dan dapat diregenerasi bila stiker QR bocor atau rusak.
- Seluruh tabel transaksi memakai timestamp dan soft delete bila diperlukan.

## 7. Technical Requirements

### 7.1 Tech Stack

| Lapisan | Teknologi |
| --- | --- |
| Backend | PHP 8.2+ dan Laravel Framework |
| Frontend & reaktivitas | Laravel Livewire, Blade, Tailwind CSS |
| Database | MySQL (lingkungan pengembangan Laragon) |
| Integrasi | WhatsApp Gateway REST API (Fonnte / Wablas) |
| Library | SimpleSoftwareIO QR Code, Maatwebsite Laravel Excel (.xlsx) |

### 7.2 Kebutuhan Fungsional Teknis

- Autentikasi berbasis session untuk gudang dan admin; role-based access control (gudang vs super admin).
- Akses ruangan via URL berisi qr_token; middleware memvalidasi token dan mengunci unit.
- Real-time antrean menggunakan Livewire polling (mis. interval 5 detik) atau broadcasting bila server mendukung.
- Pengiriman WhatsApp melalui queue job agar tidak memblokir UI, dengan retry dan pencatatan ke whatsapp_logs.
- Validasi jadwal, kuota, dan aturan Tisu dijalankan di sisi server (bukan hanya di UI).
- Pemotongan stok dan pencatatan mutasi dalam satu database transaction untuk mencegah data tidak konsisten.
- Generate QR Code per unit dalam format siap cetak (PDF/PNG) dengan nama unit.
- Ekspor laporan mutasi harian/bulanan ke .xlsx dengan filter tanggal, unit, dan barang.

### 7.3 Kebutuhan Non-Fungsional

| Kategori | Kebutuhan |
| --- | --- |
| Kinerja | Halaman utama termuat < 3 detik di jaringan Wi-Fi rumah sakit; antrean ter-refresh ≤ 5 detik |
| Ketersediaan | Target ≥ 99% pada jam operasional; backup database harian otomatis |
| Keamanan | Password di-hash (bcrypt/argon), proteksi CSRF, validasi input, rate limiting pada form QR, HTTPS bila diakses lewat jaringan |
| Privasi | Data kontak pemohon hanya dipakai untuk notifikasi; token API WhatsApp disimpan terenkripsi |
| Audit | Seluruh perubahan status dan stok tercatat beserta pelaku dan waktu |
| Kompatibilitas | Browser mobile modern (Chrome/Safari Android & iOS) dan desktop (Chrome/Edge) |
| Skalabilitas | Mampu melayani 31 unit dengan beban puncak Senin/Kamis pagi |
| Maintainability | Kode mengikuti konvensi Laravel, ada migrasi dan seeder (31 unit, katalog awal) |

### 7.4 Infrastruktur

- Server aplikasi lokal rumah sakit (LAN/intranet) atau hosting terkelola; PHP 8.2+, MySQL, Composer, Node.js untuk build aset.
- PC Gudang dengan akses jaringan stabil dan browser modern.
- Koneksi internet pada server untuk mengakses API WhatsApp Gateway.
- Pengembangan lokal menggunakan Laragon.

### 7.5 Risiko & Mitigasi

| Risiko | Mitigasi |
| --- | --- |
| QR meja difoto/dibagikan ke pihak luar | Akses hanya dari jaringan RS (opsional), token dapat diregenerasi, rate limit |
| Gateway WhatsApp gagal atau nomor diblokir | Queue dengan retry, log status, tampilan status di dashboard sebagai cadangan notifikasi |
| Nama/nomor pemohon salah | Validasi format dan tampilan konfirmasi sebelum kirim |
| Resistensi pengguna terhadap perubahan | Sosialisasi, panduan singkat di stiker QR, masa transisi paralel dengan buku fisik |
| Koneksi internet/jaringan terputus | Backup prosedur manual sementara dan input susulan oleh petugas gudang |
| Penyalahgunaan jalur CITO | Laporan frekuensi CITO per unit untuk evaluasi berkala |

## 8. Scope Project

### 8.1 In Scope (Versi 1.0)

- Portal pengajuan barang via QR untuk 31 unit (zero-login, LocalStorage kontak, katalog multi-item, live tracking).
- Validasi aturan Senin/Kamis, aturan Tisu, kuota Radiologi, dan jalur CITO.
- Live Queue Board gudang dengan timer SLA 10 menit, update status, dan serah terima digital.
- Notifikasi WhatsApp otomatis saat status Siap Diambil.
- Pengeluaran darurat walk-in/CITO (3 isian).
- Input barang masuk: BMHP & ATK dan inventaris ASPAK (9 parameter).
- Master data 31 unit, generate dan cetak QR meja.
- Konfigurasi WhatsApp Gateway dan manajemen akun.
- Laporan mutasi harian/bulanan ekspor Excel (.xlsx).

### 8.2 Out of Scope

- Integrasi dengan SIMRS atau sistem keuangan.
- Modul pengadaan/purchase order dan manajemen vendor lanjutan.
- Pelaporan langsung ke sistem ASPAK Kemenkes melalui API (versi ini hanya menyiapkan data sesuai format).
- Pelacakan lokasi dan pemeliharaan alat (maintenance/kalibrasi) per aset.
- Persetujuan berjenjang multi-level di dalam aplikasi (persetujuan Karu pada CITO hanya dicatat sebagai nama).

### 8.3 Fase Pengembangan yang Disarankan

| Fase | Cakupan | Estimasi |
| --- | --- | --- |
| 1. Fondasi | Setup Laravel, database, master 31 unit, autentikasi, generate QR | 1–2 minggu |
| 2. Portal ruangan | Form pengajuan, validasi aturan bisnis, CITO, live tracking | 2 minggu |
| 3. Gudang | Live Queue Board, SLA, status, serah terima, integrasi WhatsApp, walk-in | 2 minggu |
| 4. Admin & laporan | Barang masuk, aset ASPAK, konfigurasi WA, ekspor Excel | 1–2 minggu |
| 5. UAT & go-live | Uji bersama gudang dan ruangan perwakilan, perbaikan, sosialisasi, pendampingan | 1–2 minggu |

Estimasi waktu bersifat indikatif dan bergantung pada ukuran tim.

### 8.4 Asumsi & Dependensi

- Jaringan Wi-Fi/intranet tersedia di seluruh unit dan dapat diakses dari ponsel staf.
- Akun WhatsApp Gateway (Fonnte/Wablas) aktif dan memiliki kuota pesan.
- Katalog barang awal beserta stok awal disediakan oleh Bagian Logistik.
- Stiker QR dicetak dan dipasang di meja kerja tiap unit sebelum go-live.
- Kuota selain Tisu dapat ditetapkan oleh Super Admin melalui master barang.
