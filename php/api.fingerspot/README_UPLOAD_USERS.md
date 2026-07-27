# Upload User ke Mesin Fingerspot - Documentation

## Overview
Sistem untuk upload data user secara batch dari file Excel ke mesin absensi Fingerspot menggunakan API `set_userinfo`.

## Files Created
1. `upload_users.php` - Main upload interface
2. `template_upload_users.txt` - Template format Excel (copy to Excel)
3. `README_UPLOAD_USERS.md` - This documentation

## Setup Instructions

### 1. Konfigurasi API Token
Edit file `upload_users.php` baris 5-6:
```php
$api_token = "YOUR_API_TOKEN_HERE"; // Ganti dengan API token Fingerspot
$cloud_id = "YOUR_CLOUD_ID_HERE";   // Ganti dengan Cloud ID mesin default
```

### 2. Buat Template Excel
1. Buka Excel/Google Sheets
2. Copy data dari file `template_upload_users.txt`
3. Paste ke Excel (baris pertama adalah header)
4. Isi data user sesuai format

### 3. Format Excel

| Kolom | Field     | Keterangan                           | Wajib |
|-------|-----------|--------------------------------------|-------|
| A     | PIN       | User ID di mesin (angka)            | Ya    |
| B     | Name      | Nama user                           | Ya    |
| C     | Privilege | 1=User, 2=Admin, 3=Subadmin         | Tidak |
| D     | Password  | Password mesin (4-6 digit)          | Tidak |
| E     | RFID      | Kode RFID card                      | Tidak |
| F     | Cloud ID  | Cloud ID spesifik (kosong=default)  | Tidak |

### 4. Contoh Data

```
PIN | Name         | Privilege | Password | RFID   | Cloud ID
1   | John Doe     | 1         | 1234     | ABC123 | 
2   | Jane Smith   | 2         | 5678     | DEF456 | 
3   | Bob Johnson  | 1         | 9999     | GHI789 | CLOUD123
```

## Usage

### Step 1: Akses Upload Page
```
https://drc.simcmbonline.com/erp/php/api.fingerspot/upload_users.php
```

### Step 2: Input Data
- **API Token**: Token dari Fingerspot developer portal
- **Default Cloud ID**: Cloud ID mesin absensi target
- **Upload File**: Pilih file Excel (.xls atau .xlsx)

### Step 3: Submit
Klik tombol "Upload & Push to Fingerspot"

### Step 4: Review Results
Sistem akan menampilkan:
- ✓ Jumlah user berhasil push
- ✗ Jumlah user gagal
- Detail per user

## Features

### 1. Batch Upload
- Upload banyak user sekaligus dari Excel
- Proses otomatis per row

### 2. Multi Cloud ID Support
- Set default Cloud ID untuk semua user
- Override per user via kolom F di Excel

### 3. Logging
- Semua request dicatat ke database `t_log`
- Lihat log di `log.php`

### 4. Error Handling
- Validasi data sebelum kirim
- Feedback detail per user
- Skip empty rows otomatis

### 5. Flexible Configuration
- API token configurable
- Cloud ID per user atau global
- Support privilege levels

## API Endpoint
```
POST https://developer.fingerspot.io/api/set_userinfo
```

## Request Format
```json
{
  "trans_id": "unique_id",
  "cloud_id": "xxxxx",
  "data": {
    "pin": "1",
    "name": "john",
    "privilege": "1",
    "password": "111",
    "rfid": "xxxxx",
    "template": ""
  }
}
```

## Privilege Levels
- `1` = User (default)
- `2` = Admin
- `3` = Subadmin

## Template vs Manual
- **Template kosong** (current): Password & RFID dari parameter
- **Template isi**: Password & RFID dari template (untuk sync fingerprint/face)

## Troubleshooting

### Upload gagal semua
- Cek API token valid
- Cek Cloud ID benar
- Cek koneksi internet
- Cek format Excel sesuai

### Sebagian user gagal
- Lihat detail error message
- Cek PIN tidak duplikat di mesin
- Cek privilege valid (1/2/3)

### File Excel tidak terbaca
- Pastikan format .xls atau .xlsx
- Pastikan header di baris 1
- Pastikan data mulai baris 2

## Database Schema
```sql
-- Log table (already exists)
CREATE TABLE t_log (
  id INT PRIMARY KEY AUTO_INCREMENT,
  cloud_id VARCHAR(100),
  type VARCHAR(50),
  original_data TEXT,
  created_at DATETIME
);
```

## Security Notes
1. **Jangan hardcode API token** di production - simpan di config/env
2. **Validasi file upload** - cek extension dan size
3. **Sanitize data** - sudah implemented via json_encode
4. **Delete uploaded file** - sudah implemented setelah proses

## Next Steps (Optional)

### 1. Add Template Support
Untuk sync fingerprint/face, perlu:
- Webhook untuk terima template dari mesin
- Storage template di database
- Input template ke Excel upload

### 2. Add User Management
- View existing users
- Update user data
- Delete user from device

### 3. Add Bulk Operations
- Delete multiple users
- Update privilege bulk
- Transfer users between devices

## Related Files
- `store.php` - Webhook receiver (existing)
- `log.php` - Log viewer (existing)
- `get_attlog.php` - Attendance log retriever (existing)

## Support
Untuk pertanyaan atau issues, refer to Fingerspot documentation:
https://developer.fingerspot.io/docs

---
Created: 2025-06-26
Version: 1.0
