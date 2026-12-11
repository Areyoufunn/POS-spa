# ANALISIS LENGKAP SISTEM OPERASIONAL & POS SPA (ATMOSPHERE REFLEXIOLOGY & SPA)

Dokumen ini memuat analisis komprehensif dari awal hingga akhir mengenai arsitektur sistem, alur bisnis (*business flow*), rincian implementasi fitur per *role*, struktur basis data, serta integrasi perangkat keras (*hardware*) pada aplikasi **Atmosphere Reflexiology & Spa**.

---

## DAFTAR ISI
1. [Ringkasan Eksekutif & Arsitektur Sistem](#1-ringkasan-eksekutif--arsitektur-sistem)
2. [End-to-End Business Flow (Alur Bisnis Tamu)](#2-end-to-end-business-flow-alur-bisnis-tamu)
3. [Analisis Mendalam Fitur Berdasarkan Role](#3-analisis-mendalam-fitur-berdasarkan-role)
   - [A. Role Kasir (Cashier & POS Hub)](#a-role-kasir-cashier--pos-hub)
   - [B. Role Front Office / GRO (Guest Relations Officer)](#b-role-front-office--gro-guest-relations-officer)
   - [C. Role Kitchen Display System / Bar (KDS)](#c-role-kitchen-display-system--bar-kds)
   - [D. Role Admin & Super Admin](#d-role-admin--super-admin)
   - [E. Role Manager & Owner](#e-role-manager--owner)
4. [Daftar Endpoint API & Rute Sistem](#4-daftar-endpoint-api--rute-sistem)
5. [Arsitektur Basis Data & Skema Model](#5-arsitektur-basis-data--skema-model)
6. [Fitur Unggulan, Keamanan Finansial & Anti-Fraud](#6-fitur-unggulan-keamanan-finansial--anti-fraud)
7. [Integrasi Hardware & Komputasi Biometrik](#7-integrasi-hardware--komputasi-biometrik)
8. [Kesimpulan Kesiapan Sistem](#8-kesimpulan-kesiapan-sistem)

---

## 1. Ringkasan Eksekutif & Arsitektur Sistem

Aplikasi ini dirancang sebagai **Single Page Application (SPA)** hibrida yang memadukan kecepatan frontend reaktif tanpa reload halaman dengan ketangguhan backend enterprise Laravel 11.

```
┌──────────────────────────────────────────────────────────────────────────────────┐
│                             CLIENT LAYER (SPA)                                   │
│  Tailwind CSS 3  •  Alpine.js Reactive State  •  Blade Components  •  Vite       │
│  (Interaktif tanpa reload halaman, visual grid responsif, timer real-time)       │
└────────────────────────────────────────┬─────────────────────────────────────────┘
                                         │ AJAX / Fetch API (JSON)
┌────────────────────────────────────────▼─────────────────────────────────────────┐
│                           BACKEND & APPLICATION CORE                             │
│  Laravel 11  •  PHP 8.x  •  Spatie Permission (RBAC)  •  Laravel Process         │
│  Role Management: Admin, Kasir, GRO, Bar, Manager, Owner                         │
└──────────────────┬─────────────────────┬───────────────────────────┬─────────────┘
                   │                     │                           │
┌──────────────────▼──────┐  ┌───────────▼───────────┐  ┌────────────▼─────────────┐
│    DATABASE LAYER       │  │ HARDWARE & BIOMETRICS │  │  MESSAGING & INTEGRATION │
│  MariaDB / MySQL        │  │ Python Bridge (pyzk)  │  │ Telegram Service API Bot │
│  Integritas Transaksi   │  │ Port 5001 Flask REST  │  │ Notifikasi Pembayaran    │
│  (DB Transaction Locks) │  │ ZKTeco Mesin Absensi  │  │ & Void Otomatis          │
└─────────────────────────┘  └───────────────────────┘  └──────────────────────────┘
```

* **Frontend Engine:** Menggunakan **Alpine.js** yang dikompilasi bersama **Tailwind CSS** melalui **Vite**. Setiap komponen antarmuka (Grid Locker, Modal Booking, Pilihan Terapis, Keranjang Tagihan, Board KDS) menyimpan state secara lokal dan berkomunikasi via *REST JSON API*.
* **Backend Framework:** **Laravel 11 (PHP 8+)** yang mengimplementasikan kontrol akses peran ketat menggunakan **Spatie Laravel-Permission**, session auth, serta penanganan konkurensi data menggunakan `DB::beginTransaction()`, `DB::commit()`, dan `DB::rollBack()`.
* **Hardware & Integrasi:**
  * **ZKTeco Biometric Machine:** Terhubung via *Python REST Service* (`http://127.0.0.1:5001`) yang mengeksekusi modul `pyzk` untuk pendaftaran sidik jari staf, sinkronisasi UID, dan pencatatan absensi.
  * **RFID Wristband (Gelang Pintar Locker):** Mengidentifikasi tamu secara fisik dari pintu masuk hingga keluar.
  * **Telegram Bot Integration:** Notifikasi real-time transaksi keuangan lunas (*paid*) dan pembatalan (*void*).

---

## 2. End-to-End Business Flow (Alur Bisnis Tamu)

Sistem mengontrol pergerakan tamu melalui 6 fase operasional utama:

```mermaid
sequenceDiagram
    autonumber
    actor Guest as Tamu (Customer)
    actor Kasir as Kasir (Cashier)
    actor GRO as Front Office / GRO
    actor Bar as KDS Bar / Kitchen
    actor System as Atmosphere Core System

    alt Alur Booking Terlebih Dahulu
        Guest->>GRO: Reservasi jadwal via telepon/pesan
        GRO->>System: Input data booking (Nama, Pax, Jam, Paket, Kamar)
        System-->>GRO: Booking Code dibuat (Status: PENDING)
    end

    Guest->>Kasir: Kedatangan Tamu (Arrival di Lobby)
    alt Jika Tamu Walk-In
        Kasir->>System: Check-in Gelang Locker (Status Gelang: IN_USE)
    else Jika Tamu Booking
        Kasir->>System: Check-in dari Booking (Pilih Booking & Kaitkan Gelang sesuai Pax)
    end
    opt Tamu Member
        Kasir->>System: Verifikasi Sidik Jari Member / Input Nomor Member
    end

    Guest->>GRO: Menuju Lounge / Konsultasi Layanan
    GRO->>System: Assign Paket Treatment ke Gelang Locker
    GRO->>System: Assign Terapis (Status Terapis: STANDBY -> WORKING)
    GRO->>System: Alokasi Kamar (Validasi kapasitas bed, Room: OCCUPIED)
    System-->>System: Auto-create Tagihan Kasir (Bill: PENDING)

    opt Pemesanan Makanan / Minuman (F&B)
        Guest->>GRO: Pesan F&B di Kamar / Lounge
        GRO->>System: Input Pesanan F&B per Nomor Locker
        System-->>Bar: Muncul di Layar KDS (Status: NEW)
        System-->>System: Otomatis masuk ke Bill Tagihan Kasir & Potong Stok Resep
        Bar->>System: Ubah Status Order: IN_PROGRESS -> DONE (Siap Diantar)
    end

    opt Penambahan Durasi (Extend)
        Guest->>GRO: Permintaan perpanjangan durasi treatment
        GRO->>System: Extend sesi (30 / 60 / 90 menit)
        System-->>System: Tambah tagihan & perbarui timer treatment
    end

    Guest->>Kasir: Selesai Perawatan & Menuju Meja Kasir
    Kasir->>System: Buka Tagihan Aktif Gelang Locker
    opt Rombongan / Grup Bayar Sekaligus
        Kasir->>System: Merge Bill (Pilih Locker Induk 'P' dan Locker Anak 'C')
    end
    Kasir->>System: Pembayaran (Cash, EDC, QRIS, atau Split Payment)
    System-->>System: Set Status Tagihan PAID
    System-->>System: Auto-Release: Kamar (AVAILABLE), Terapis (STANDBY), Gelang (AVAILABLE)
    System-->>Kasir: Cetak Nota / Struk Pembayaran
    System-->>System: Notifikasi Bot Telegram otomatis terkirim
```

---

## 3. Analisis Mendalam Fitur Berdasarkan Role

### A. Role Kasir (Cashier & POS Hub)
Lokasi View: `laravel/resources/views/kasir/dashboard.blade.php`  
Controller: `App\Http\Controllers\Kasir\*`

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│ [ATMOSPHERE POS KASIR]                      Jam: 20:53:22 | Status Sistem Aktif │
├───────────────────────────────────────────────────────┬─────────────────────────┤
│ [Semua (48)] [Terisi (12)] [Kosong (36)] [Cari Locker]│ [DETAIL BILL / TAGIHAN] │
├───────────────────────────────────────────────────────┤ No. Bill: BILL-20261127 │
│ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐│ Tamu    : Bpk. Hendra   │
│ │ LCK-01 │ │ LCK-02 │ │ LCK-03 │ │ LCK-04 │ │ LCK-05 ││ Locker  : LCK-02 (P)    │
│ │ [TERISI│ │ [TERISI│ │ [KOSONG│ │ [KOSONG│ │ [TERISI││ ─────────────────────── │
│ └────────┘ └────────┘ └────────┘ └────────┘ └────────┘│ • Traditional Spa  1x  │
│ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐│ • Hot Lemon Tea    1x  │
│ │ LCK-06 │ │ LCK-07 │ │ LCK-08 │ │ LCK-09 │ │ LCK-10 ││ ─────────────────────── │
│ │ [KOSONG│ │ [KOSONG│ │ [KOSONG│ │ [TERISI│ │ [KOSONG││ Subtotal : Rp 350.000   │
│ └────────┘ └────────┘ └────────┘ └────────┘ └────────┘│ PB1 (10%): Rp  35.000   │
│                                                       │ Total    : Rp 385.000   │
│ [CHECK-IN MANUAL]   [CHECK-IN BOOKING]  [VERIFIKASI]  │ [BAYAR] [SPLIT] [MERGE] │
└───────────────────────────────────────────────────────┴─────────────────────────┘
```

1. **Visual Locker Grid Interaktif:**
   * Menampilkan seluruh locker/gelang dengan filter status *Semua*, *Terisi* (warna merah/rose), dan *Kosong* (warna hijau/emerald).
   * Fitur pencarian locker instan berbasis input kata kunci.
2. **Check-In Walk-In & Booking:**
   * **Walk-In:** Aktivasi langsung kode RFID gelang menjadi berstatus `IN_USE` dengan pilihan kategori (`REGULAR`, `MEMBER`, `FOC`).
   * **Dari Booking:** Menampilkan reservasi aktif hari ini dan memetakan beberapa gelang sekaligus sesuai jumlah Pax tamu yang hadir.
3. **Pusat Pengelolaan Member:**
   * Pendaftaran member baru langsung dari kasir (`MemberController@store`) dengan kode otomatis `M-XXXXX`.
   * Pencarian data member dan penautan member ke nomor locker.
   * Verifikasi sidik jari member melalui integrasi perangkat biometrik.
4. **Active Bill Real-Time & Perhitungan Pajak:**
   * Membaca tagihan aktif yang tersinkronisasi otomatis dari pemilihan paket oleh GRO dan pesanan F&B dari Bar.
   * Perhitungan otomatis Subtotal, Diskon Voucher, Pajak Restoran (PB1 10%), dan Grand Total.
5. **Fitur Penggabungan Tagihan (Merge & Unmerge Bill):**
   * **Merge Bill:** Kasir dapat menggabungkan beberapa locker ke dalam satu tagihan induk (*Parent* - `P`), sedangkan locker yang digabung ditandai sebagai anak (*Child* - `C`).
   * **Unmerge Bill:** Pemisahan kembali tagihan anak dari induknya jika tamu memutuskan membayar secara terpisah.
6. **Split Payment & Kalkulasi Tip:**
   * Mendukung pembayaran menggunakan lebih dari satu metode bayar secara bersamaan (misal: Tunai Rp 100.000 + Kartu Kredit Mandiri Rp 250.000).
   * Pencatatan nilai Tip terapis dan perhitungan uang kembalian secara presisi.
7. **Pemberian Diskon:**
   * Terapkan diskon manual nominal maupun diskon persentase dari master diskon.
8. **Pembatalan Tagihan (Void Locker) & Pelepasan Resource:**
   * Otorisasi pembatalan transaksi pending dengan memasukkan alasan pembatalan.
   * Mencatat data ke `VoidLog`, mengubah status bill menjadi `VOID`, dan secara otomatis mengembalikan kamar menjadi `AVAILABLE`, terapis menjadi `STANDBY`, dan gelang menjadi `AVAILABLE`.
9. **Laporan Harian Kasir:**
   * Menghasilkan rekap omzet harian per metode pembayaran untuk proses *daily closing*.

---

### B. Role Front Office / GRO (Guest Relations Officer)
Lokasi View: `laravel/resources/views/gro/dashboard.blade.php`  
Controller: `App\Http\Controllers\GroController.php`

1. **Dashboard Pemantauan Tamu (Guest Movement Tracker):**
   * Tab navigasi cerdas:
     * **Semua:** Seluruh locker aktif di outlet.
     * **Lounge (Menunggu):** Tamu yang sudah check-in di kasir namun belum masuk kamar treatment.
     * **Treatment:** Tamu yang sedang menjalani proses perawatan.
     * **Selesai:** Tamu yang perawatannya telah berakhir dan siap ke kasir.
2. **Batch Penugasan Treatment & Paket:**
   * GRO dapat memilih satu atau banyak locker sekaligus untuk mengalokasikan paket layanan.
   * Penetapan nama staf GRO penanggung jawab.
   * Otomatis membuat draf tagihan kasir (`Bill`) dan detail item (`BillItem`) begitu paket disimpan.
3. **Batch Penugasan Terapis:**
   * Menampilkan daftar terapis yang sedang `STANDBY`.
   * Mendukung penugasan lebih dari satu terapis per sesi perawatan.
   * Mengubah status terapis terpilih secara otomatis menjadi `WORKING`.
4. **Manajemen Alokasi Kamar (Room Capacity Tracking):**
   * Menampilkan okupansi kamar: nama kamar, tipe, kapasitas tempat tidur, dan jumlah tamu aktif di dalam kamar tersebut.
   * Mencegah pemesanan melebihi kapasitas tempat tidur.
   * Mengubah status kamar menjadi `OCCUPIED`.
5. **Pemesanan F&B dari Area Pelayanan:**
   * GRO dapat memesan makanan dan minuman untuk tamu langsung dari tablet/PC di lounge atau koridor treatment.
   * **Anti-Fraud:** Setiap pesanan F&B otomatis masuk ke tagihan kasir locker terkait dan memotong stok resep bahan baku di gudang.
   * Mengirimkan notifikasi langsung ke antrean Bar KDS.
6. **Timer Treatment & Perpanjangan Sesi (Extend):**
   * Menghitung mundur durasi treatment secara visual.
   * Fitur perpanjangan sesi instan (pilihan 30, 60, atau 90 menit) yang langsung menambahkan durasi waktu dan memperbarui tagihan kasir.
7. **Manajemen Reservasi / Booking:**
   * Formulir input booking tamu: nama, nomor kontak, tanggal, jam, jumlah pax, pilihan kamar dan paket.
   * Pembatalan booking jika ada tamu yang batal hadir.
8. **Cancel / Force Close Session:**
   * Fitur penanganan data nyangkut jika tamu tiba-tiba harus membatalkan sesi sebelum waktu selesai, mengembalikan terapis ke status *Standby*.

---

### C. Role Kitchen Display System / Bar (KDS)
Lokasi View: `laravel/resources/views/Bar/dashboard.blade.php`  
Controller: `App\Http\Controllers\BarController.php`

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│ [BAR - KITCHEN DISPLAY SYSTEM]                             Waktu: 20:53:22 WIB  │
├─────────────────────────┬─────────────────────────┬─────────────────────────────┤
│ 🔵 PESANAN BARU (NEW)   │ 🟡 SEDANG DIPROSES      │ 🟢 SIAP SAJI (DONE)         │
├─────────────────────────┼─────────────────────────┼─────────────────────────────┤
│ ┌─────────────────────┐ │ ┌─────────────────────┐ │                             │
│ │ Locker: LCK-02      │ │ │ Locker: LCK-05      │ │ Tidak ada antrean selesai   │
│ │ Lokasi: Room VIP 1  │ │ │ Lokasi: LOUNGE      │ │                             │
│ │ • 1x Wedang Jahe    │ │ │ • 1x French Fries   │ │                             │
│ │ Jam: 20:50 (3m lalu)│ │ │ Jam: 20:45 (8m lalu)│ │                             │
│ │ [PROSES SEKARANG]   │ │ │ [SELESAI / ANTAR]   │ │                             │
│ └─────────────────────┘ │ └─────────────────────┘ │                             │
└─────────────────────────┴─────────────────────────┴─────────────────────────────┘
```

1. **Kanban Board Pesanan Interaktif:**
   * **Kolom Pesanan Baru (NEW):** Menampilkan pesanan yang baru saja dikirim oleh GRO atau diinput staf bar dengan indikator visual berkedip (*pulse badge*).
   * **Kolom Sedang Diproses (IN_PROGRESS):** Pesanan yang sedang dalam tahap pembuatan oleh staf bar atau juru masak.
   * **Kolom Selesai (DONE):** Pesanan yang telah matang/selesai dibuat dan siap disajikan ke meja tamu atau kamar perawatan.
2. **Deteksi Lokasi Tamu Otomatis:**
   * Setiap kartu pesanan secara cerdas menampilkan lokasi terkini tamu: apakah masih di **LOUNGE** atau sudah berada di dalam kamar tertentu (misal: **Room VIP 1**).
3. **Pemesanan Mandiri dari Meja Bar:**
   * Barista dapat menginput pesanan langsung untuk tamu yang memesan minuman langsung di lounge bar dengan memilih locker aktif.
4. **Pembaruan Status Cepat & Log Cetak:**
   * Mengubah status pesanan hanya dengan satu klik tombol dan mendukung pemicu cetak nota pesanan kitchen.

---

### D. Role Admin & Super Admin
Lokasi View: `laravel/resources/views/admin/*`  
Controller: `App\Http\Controllers\Admin\*`

#### 1. Dashboard Eksekutif & Real-Time Monitoring (`admin/dashboard`)
* Ringkasan performa finansial hari ini: Total Pendapatan, Jumlah Transaksi Lunas, Tamu/Locker Aktif, Tagihan Belum Lunas (*Pending Bills*).
* Indikator operasional: Jumlah terapis yang sedang bekerja (`WORKING`) vs istirahat (`STANDBY`), antrean F&B di Bar.
* Tabel 5 Transaksi Terakhir dengan akses cepat ke riwayat penuh.

#### 2. Modul SDM & Akses Keamanan
* **Master Karyawan (`admin/employees`):**
  * Manajemen data karyawan lintas cabang (*multi-branch*).
  * **Auto-Generated NIK:** Format NIK otomatis per divisi (`TR-` Terapis, `KSR-` Kasir, `FO-` GRO, `BAR-` Bar, `ADM-` Admin, `MGR-` Manager).
  * **Integrasi Mesin Fingerprint (ZKTeco):**
    * Alokasi UID otomatis berbasis jatah UID cabang (*UID Ranges*).
    * Sinkronisasi data karyawan langsung ke mesin fisik ZKTeco via REST API Python bridge.
    * Fitur **"Resync Fingerprint"** untuk melakukan sinkronisasi ulang data ke mesin fisik jika koneksi sempat terputus.
    * Hapus Karyawan Permanen: Menghapus data karyawan di database sekaligus menghapus template sidik jari dari mesin fisik via API (`/api/zk/delete/{uid}`).
* **Manajemen Akun User (`admin/users`):**
  * Akun login aplikasi, peran Spatie Permission, password terenkripsi, dan PIN otorisasi.
* **Master Terapis (`admin/therapists`):**
  * Profil terapis, tarif komisi per paket, foto, dan status kerja (*Standby, Working, Off*).
* **Master Shift & Penjadwalan (`admin/shifts`, `admin/schedules`):**
  * Pengaturan jam kerja, jam istirahat, toleransi keterlambatan per role.
  * Penjadwalan kerja harian staf dan terapis.

#### 3. Modul Master Data Bisnis
* **Master Kamar (`admin/rooms`):**
  * Manajemen nama kamar, tipe (Standard, VIP, Couple), kapasitas tempat tidur/bed, serta status kebersihan/keterisian.
* **Master Paket Treatment (`admin/packages`):**
  * Pengaturan paket layanan: nama paket, durasi (menit), harga jual, kategori treatment, dan komisi terapis.
* **Master Menu F&B & Resep (`admin/menus`):**
  * Menu makanan, minuman, dan rokok dengan penentuan HPP dan harga jual.
  * **Fitur Resep (Bill of Materials):** Menghubungkan 1 menu dengan beberapa bahan baku stok untuk pengurangan otomatis saat transaksi.
* **Master Inventory & Stok Barang (`admin/inventory`):**
  * Manajemen stok bahan mentah, batas minimum stok (*low stock warning*), pencatatan barang rusak/tumpah (`SpoilageLog`), dan pembuatan surat pesanan barang (*Purchase Order*).

#### 4. Riwayat Transaksi & Audit Log (`admin/transactions`)
* Rekap seluruh transaksi lunas, pending, maupun void.
* Rincian mendalam transaksi: kasir bertugas, terapis pelaksana, kamar yang dipakai, rincian item, dan metode split payment.

---

### E. Role Manager & Owner
1. **Otorisasi Transaksi Khusus:**
   * Otorisasi pemberian diskon khusus di luar ketentuan standar kasir.
   * Otorisasi persetujuan pembatalan tagihan (*Void Bill*).
2. **Monitoring Real-Time:**
   * Pemantauan laporan omzet harian dan performa terapis.
   * Penerimaan laporan otomatis melalui bot Telegram setiap ada tagihan lunas atau void.

---

## 4. Daftar Endpoint API & Rute Sistem

### Rute Otentikasi & Navigasi Utama (`routes/web.php`)
| Method | URL | Controller / Action | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | Redirect ke `/login` | Halaman awal |
| `GET` | `/login` | `AuthController@showLoginForm` | Form login |
| `POST` | `/login` | `AuthController@login` | Proses autentikasi user |
| `POST` | `/logout` | `AuthController@logout` | Keluar sesi aplikasi |
| `GET` | `/kasir/dashboard` | View `kasir.dashboard` | Dashboard utama Kasir |
| `GET` | `/gro/dashboard` | `GroController@index` | Dashboard utama GRO |
| `GET` | `/bar/dashboard` | `BarController@index` | Dashboard utama KDS Bar |

### Rute Kasir & Transaksi (`routes/kasir.php`)
| Method | URL | Controller / Action | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/kasir/bills` | `Kasir\BillController@index` | Ambil daftar tagihan aktif |
| `POST` | `/api/kasir/bills` | `Kasir\BillController@store` | Buat tagihan baru manual |
| `GET` | `/api/kasir/bills/{id}` | `Kasir\BillController@show` | Detail tagihan tertentu |
| `POST` | `/api/kasir/bills/{id}/pay` | `Kasir\BillController@pay` | Pembayaran lunas |
| `POST` | `/api/kasir/bills/merge` | `Kasir\BillController@merge` | Gabung tagihan (Parent-Child) |
| `POST` | `/api/kasir/bills/unmerge` | `Kasir\BillController@unmerge` | Pisahkan tagihan yang digabung |
| `POST` | `/api/kasir/bills/{id}/split-pay`| `Kasir\BillController@splitPay` | Pembayaran split multi-metode |
| `GET` | `/api/kasir/bills/wristband/{id}` | `Kasir\BillController@getActiveBillByWristband` | Ambil tagihan aktif per locker |
| `POST` | `/api/kasir/bills/wristband/{id}/void` | `Kasir\BillController@voidByWristband` | Batalkan tagihan locker (Void) |
| `POST` | `/api/kasir/wristbands/check-in` | `Kasir\WristbandController@checkIn` | Check-in tamu walk-in |
| `GET` | `/api/kasir/bookings/today` | `Kasir\WristbandController@getTodayBookings` | Ambil booking hari ini |
| `POST` | `/api/kasir/wristbands/check-in-booking` | `Kasir\WristbandController@checkInFromBooking` | Check-in dari booking |
| `GET` | `/api/kasir/members/search` | `Kasir\MemberController@search` | Cari data member |
| `POST` | `/api/kasir/members/store` | `Kasir\MemberController@store` | Registrasi member baru |
| `POST` | `/api/kasir/members/verify-fingerprint` | `Kasir\MemberController@verifyFingerprint` | Verifikasi sidik jari member |
| `GET` | `/api/kasir/reports/daily` | `Kasir\ReportController@dailyReport` | Rekap laporan harian kasir |
| `POST` | `/api/kasir/attendance/sync` | `Kasir\AttendanceController@syncFromDevice` | Sinkronisasi absensi ZKTeco |

### Rute Front Office / GRO (`routes/gro.php`)
| Method | URL | Controller / Action | Keterangan |
| :--- | :--- | :--- | :--- |
| `POST` | `/gro/assign` | `GroController@assign` | Batch assign paket treatment |
| `GET` | `/gro/therapists` | `GroController@getTherapists` | Ambil terapis status Standby |
| `POST` | `/gro/assign-therapists`| `GroController@assignTherapists` | Batch assign terapis ke locker |
| `GET` | `/gro/rooms` | `GroController@getRooms` | Ambil data okupansi kamar |
| `POST` | `/gro/assign-room` | `GroController@assignRoom` | Alokasikan kamar treatment |
| `GET` | `/gro/bookings` | `GroController@getBookings` | Ambil daftar booking aktif |
| `POST` | `/gro/bookings` | `GroController@storeBooking` | Buat reservasi booking baru |
| `POST` | `/gro/bookings/{id}/cancel` | `GroController@cancelBooking` | Batalkan booking |
| `GET` | `/gro/fnb-orders/{wristband_id}` | `GroController@getFnbOrders` | Riwayat pesanan F&B locker |
| `POST` | `/gro/fnb-orders` | `GroController@storeFnbOrder` | Pesan F&B (Auto bill & potong stok) |
| `POST` | `/gro/fnb-orders/{id}/cancel` | `GroController@cancelFnbOrder` | Batalkan pesanan F&B status New |
| `POST` | `/gro/extend` | `GroController@extendSession` | Perpanjang durasi treatment |
| `POST` | `/gro/cancel-session` | `GroController@cancelSession` | Batalkan sesi paksa (Force close) |

### Rute Bar / Kitchen Display System (`routes/bar.php`)
| Method | URL | Controller / Action | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/bar/orders` | `BarController@getOrders` | Ambil antrean pesanan New/Progress |
| `POST` | `/api/bar/orders/{id}/status` | `BarController@updateStatus` | Ubah status pesanan (In Progress/Done) |
| `GET` | `/api/bar/lockers` | `BarController@getActiveLockers` | Ambil daftar locker tamu aktif |
| `GET` | `/api/bar/menus` | `BarController@getMenus` | Ambil master menu F&B |
| `POST` | `/api/bar/orders` | `BarController@storeOrder` | Input pesanan mandiri dari Bar |

### Rute Panel Admin (`routes/admin.php`)
| Method | URL | Controller / Action | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | `Admin\DashboardController@index` | Dashboard statistik eksekutif |
| `GET/POST/PUT/DELETE`| `/admin/users` | `Admin\UserController` | CRUD akun login user |
| `GET/POST/PUT/DELETE`| `/admin/employees` | `Admin\EmployeeController` | CRUD master karyawan |
| `POST` | `/admin/employees/{id}/sync-finger` | `Admin\EmployeeController@syncFingerprint` | Resync data ke mesin sidik jari |
| `GET/POST/PUT/DELETE`| `/admin/therapists` | `Admin\TherapistController` | CRUD profil master terapis |
| `GET/POST/PUT/DELETE`| `/admin/shifts` | `Admin\ShiftController` | CRUD shift kerja |
| `GET/POST/PUT/DELETE`| `/admin/schedules` | `Admin\ScheduleController` | CRUD jadwal kerja staf & terapis |
| `GET/POST/PUT/DELETE`| `/admin/rooms` | `Admin\RoomController` | CRUD master kamar & kapasitas |
| `GET/POST/PUT/DELETE`| `/admin/packages` | `Admin\PackageController` | CRUD master paket treatment |
| `GET/POST/PUT/DELETE`| `/admin/menus` | `Admin\MenuController` | CRUD master menu F&B & resep |
| `GET/POST/PUT/DELETE`| `/admin/inventory` | `Admin\InventoryController` | CRUD stok barang & inventory |
| `GET` | `/admin/transactions` | `Admin\TransactionController@index` | Audit riwayat transaksi lengkap |

---

## 5. Arsitektur Basis Data & Skema Model

```
[branches] ──< [employees] ──┬── [users]
                             └── [therapists] ──< [treatment_session_therapist]
                                                         │
[wristbands] ──┬──< [treatment_sessions] ────────────────┘
               │           └──< [treatment_session_items] ──> [packages]
               │
               ├──< [bills] (Parent/Child) ──< [bill_items]
               │          └── (Status: PENDING, PAID, VOID)
               │
               └──< [kds_orders] ──> [menu_items] ──< [recipes] ──> [stock_items]
```

### Tabel-Tabel Utama & Fungsinya:
1. **`wristbands`**: Menyimpan kode unik gelang RFID/nomor locker, status (`AVAILABLE`, `IN_USE`, `LOST`), serta relasi opsional ke `member_id` dan `booking_id`.
2. **`treatment_sessions` & `treatment_session_items`**: Menyimpan rekaman perawatan aktif tamu, kamar yang digunakan (`room_id`), durasi perawatan, waktu mulai dan selesai, staf GRO penanggung jawab, serta relasi many-to-many ke `therapists`.
3. **`bills` & `bill_items`**: Rekap finansial tagihan tamu.
   * Kolom Kunci: `bill_number`, `wristband_id`, `subtotal`, `discount`, `tax`, `total_amount`, `payment_method`, `status` (`PENDING`, `PAID`, `VOID`).
   * Struktur Rekursif Gabung Tagihan: `parent_bill_id` dan `merge_tag` (`P` untuk Parent / Induk, `C` untuk Child / Anak).
   * Kolom JSON: `split_payments` (menyimpan rincian multi-metode pembayaran), `paid_amount`, `tip_amount`, dan `change_amount`.
4. **`kds_orders`**: Antrean pesanan dapur/bar dengan status (`NEW`, `IN_PROGRESS`, `DONE`, `CANCELLED`).
5. **`menu_items`, `recipes`, `stock_items`**: Sistem *Bill of Materials* (BOM) di mana setiap menu F&B terhubung ke bahan baku mentah melalui tabel resep.
6. **`employees`, `branches`, `uid_ranges`**: Struktur data SDM multi-cabang dengan partisi jatah UID sidik jari untuk mencegah tabrakan ID pada mesin biometrik fisik.
7. **`bookings`**: Jadwal reservasi tamu di masa mendatang dengan kode reservasi otomatis `BKG-YYYYMMDD-XXXX`.
8. **`void_logs`**: Log audit setiap pembatalan tagihan kasir yang mencatat user pemohon, user penyetujui, dan alasan pembatalan.

---

## 6. Fitur Unggulan, Keamanan Finansial & Anti-Fraud

1. **Anti-Fraud Konsumsi & Layanan:**
   Staf tidak dapat memberikan layanan perawatan atau menu bar secara ilegal tanpa tercatat di sistem kasir. Setiap kali GRO atau Bar memasukkan pesanan, sistem secara otomatis mengeksekusi penambahan item ke dalam `Bill` aktif tamu di database dalam transaksi yang aman (`DB::beginTransaction`).
2. **Pengurangan Stok Resep Otomatis:**
   Bahan baku langsung terpotong begitu pesanan F&B disubmit. Apabila stok bahan baku habis (`qty <= 0`), sistem secara otomatis menandai menu terkait sebagai *Sold Out* (`is_sold_out_86 = true`) sehingga tidak dapat dipesan lagi.
3. **Pelepasan Resource Otomatis (Auto-Release):**
   Saat tagihan diselesaikan (`PAID`) atau dibatalkan sah (`VOID`), sistem otomatis membebaskan seluruh sumber daya:
   * Kamar kembali berstatus `AVAILABLE`.
   * Terapis kembali berstatus `STANDBY`.
   * Gelang RFID kembali berstatus `AVAILABLE`.
4. **Notifikasi Bot Telegram Real-Time:**
   Setiap transaksi bernilai uang yang lunas (`PAID`), transaksi *Split Payment*, maupun pembatalan tagihan mengirim pesan ringkasan detail ke akun/grup Telegram pemilik/manajer sehingga pengawasan operasional dapat dilakukan dari jarak jauh.
5. **Dukungan Rombongan (Merge & Split Payment):**
   Fleksibilitas pembayaran penuh bagi tamu grup yang ingin membayar satu nota bersamaan atau membayar secara terpisah dengan berbagai kombinasi metode pembayaran perorangan.

---

## 7. Integrasi Hardware & Komputasi Biometrik

Sistem dilengkapi jembatan perangkat lunak (*software bridge*) untuk berkomunikasi langsung dengan perangkat keras:

```
┌─────────────────────────────────┐           ┌─────────────────────────────────┐
│         LARAVEL BACKEND         │           │      PYTHON BRIDGE SERVICE      │
│  (EmployeeController / Kasir)   │           │       (pyzk Flask Engine)       │
├─────────────────────────────────┤           ├─────────────────────────────────┤
│ • Tambah Karyawan Baru          │   POST    │ • Menerima UID & Nama Karyawan  │
│ • Sinkronisasi Ulang (Resync)   │──────────>│ • Menghubungkan Socket Mesin    │
│ • Hapus Karyawan                │ /api/zk/* │ • Mengunggah User ke Memori ZK  │
└─────────────────────────────────┘ (Port 5001)└────────────────┬────────────────┘
                                                                │ ZKTeco Protocol
                                                                │ (TCP/IP Port 4370)
                                              ┌─────────────────▼───────────────┐
                                              │      MESIN ZKTECO FISIK         │
                                              │   (Sensor Sidik Jari Karyawan)  │
                                              └─────────────────────────────────┘
```

1. **Sinkronisasi Otomatis Master Karyawan:**
   Saat admin menambahkan karyawan baru dengan peran tertentu di dashboard web, Laravel secara otomatis:
   * Menghasilkan NIK terstandar.
   * Menghitung alokasi UID absensi sesuai jatah cabang.
   * Mengirim payload data via HTTP POST ke servis Python di port `5001`.
   * Skrip Python mengeksekusi protokol komunikasi socket ke mesin fisik ZKTeco dan mendaftarkan ID serta nama karyawan ke memori internal mesin.
2. **Fitur Resync Fingerprint:**
   Jika mesin fisik sempat mati listrik atau jaringan LAN terputus saat penambahan karyawan, admin cukup menekan tombol **"Sinkron Ulang"** di tabel karyawan untuk menyinkronkan kembali data tanpa perlu input ulang.
3. **Penghapusan Bersih (Cascade Hardware Delete):**
   Menghapus karyawan dari panel admin akan menghapus data di database Laravel sekaligus mengirimkan instruksi penghapusan template sidik jari dari mesin fisik via endpoint `/api/zk/delete/{uid}`.
4. **Verifikasi Sidik Jari Member:**
   Endpoint khusus `verifyFingerprint` siap menerima data sensor sidik jari di meja kasir untuk mengenali member secara instan tanpa perlu kartu fisik.

---

## 8. Kesimpulan Kesiapan Sistem

Aplikasi **Atmosphere Reflexiology & Spa** telah dibangun secara komprehensif, terstruktur, dan siap beroperasi penuh (*production ready*). 

Dengan arsitektur SPA yang reaktif, sistem ini menghilangkan jeda waktu antar-departemen: meja kasir, meja GRO, dapur/bar, dan ruang manajerial terhubung dalam satu rantai data *real-time* yang transparan, aman dari manipulasi finansial, dan mudah dipantau dari mana saja.
