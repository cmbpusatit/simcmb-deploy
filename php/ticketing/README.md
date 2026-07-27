# Sistem Ticketing IT Maintenance

## Struktur File
```
ticketing/
├── form/
│   └── index.php          # Form pelaporan tiket
├── dashboard/
│   └── index.php          # Dashboard untuk IT dan User
├── database_schema.sql    # Schema database
└── README.md             # Dokumentasi ini
```

## Konfigurasi yang Perlu Disesuaikan

### 1. Database
Pastikan tabel `log_ticket_it` sudah dibuat di database yang sama dengan aplikasi ERP.
Jalankan SQL dari file `database_schema.sql`.

### 2. Role ID IT
Edit di `dashboard/index.php` baris 12:
```php
$it_role_ids = array('1', '2', '3'); // Ganti dengan role ID IT yang sebenarnya
```

### 3. Session Variables
Sistem menggunakan session variables berikut:
- `$_SESSION['login']` = username
- `$_SESSION['panggilan']` = nama lengkap
- `$_SESSION['unit']` = cabang/unit kerja
- `$_SESSION['role_id']` = role ID untuk cek IT user

## Alur Bisnis (9 Langkah)

1. **Login & Session Check** ✅ - Menggunakan sessionchecker.php
2. **Form Akses** ✅ - `/ticketing/form/index.php`
3. **Pengisian Form** ✅ - Form problem_masalah + data dari session
4. **Notifikasi WA Otomatis** ✅ - Kirim ke grup IT setelah insert
5. **Dashboard Berbeda** ✅ - `/ticketing/dashboard/index.php`
   - User biasa: Hanya tiket sendiri
   - IT: Semua tiket + aksi
6. **Head IT Set Prioritas** ✅ - Aksi set prioritas (OPEN → WAITING_PRIORITY)
7. **Tim IT Maintenancing** ✅ - Aksi ambil tiket (→ IN_PROGRESS)
8. **Tim IT Hubungi User** ✅ - Manual process, status IN_PROGRESS
9. **User Tutup Tiket** ✅ - Aksi tutup jika status RESOLVED

## Status Tiket
- **OPEN**: Tiket baru dibuat
- **WAITING_PRIORITY**: Prioritas sudah diset oleh Head IT
- **IN_PROGRESS**: Sedang dikerjakan oleh tim IT
- **RESOLVED**: Selesai dikerjakan, menunggu konfirmasi user
- **CLOSED**: Ditutup oleh user

## Database
- **Ticketing**: `database_ticketing_kami.log_ticket_it`
- **User**: `cmb_admin2.adm_user`

## Akses
- **Form**: `/erp/php/ticketing/form/`
- **Dashboard**: `/erp/php/ticketing/dashboard/`