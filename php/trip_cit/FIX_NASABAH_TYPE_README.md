# Fix: SPBU GRUP MAGENDRA Tidak Muncul di Report

## Masalah
Data SPBU GRUP MAGENDRA yang di-upload melalui fitur Upload Laju Phase 1 tidak muncul di report (trip_rekap_harian.php, trip_rekap_bulanan.php, dll) meskipun data sudah ada di database.

## Penyebab
Kode upload (`trip_cit_upload_laju1.php`) meng-hardcode nilai:
```php
NASABAH_TYPE = 'NASABAH',
NASABAH_ID = 0,
```

Sedangkan query di report menggunakan JOIN dengan format:
```sql
CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID)
```

Yang menghasilkan `'NASABAH_0'`, tetapi di CTE nasabah_header formatnya adalah:
- `'HEADER_3_3'` untuk nasabah header
- `'DETAIL_3_31'` untuk nasabah detail

Akibatnya JOIN gagal dan data tidak muncul di report.

## Solusi

### 1. Fix Upload Code
File: `trip_cit_upload_laju1.php`

Ditambahkan lookup ke database untuk mendapatkan NASABAH_TYPE dan NASABAH_ID yang benar:

```php
// Lookup nasabah from database - check detail first, then header
$nasabah_type = 'NASABAH';
$nasabah_id = 0;

if(!empty($dari_nama)){
    // First try to find in master_nasabah_detail
    $sql_nasabah_detail = "SELECT d.ID, d.ID_HEADER 
        FROM db_cit.master_nasabah_detail d
        JOIN db_cit.master_nasabah_header h ON d.ID_HEADER = h.ID
        WHERE d.NAMA LIKE '%$dari_nama%' LIMIT 1";
    $result_nasabah = $koneksi->query($sql_nasabah_detail);
    
    if($result_nasabah && $result_nasabah->num_rows > 0){
        $row_nasabah = $result_nasabah->fetch_assoc();
        $nasabah_type = 'DETAIL_' . $row_nasabah['ID_HEADER'];
        $nasabah_id = $row_nasabah['ID'];
    } else {
        // Try to find in master_nasabah_header
        $sql_nasabah_header = "SELECT ID FROM db_cit.master_nasabah_header 
            WHERE NAMA LIKE '%$dari_nama%' LIMIT 1";
        $result_nasabah = $koneksi->query($sql_nasabah_header);
        
        if($result_nasabah && $result_nasabah->num_rows > 0){
            $row_nasabah = $result_nasabah->fetch_assoc();
            $nasabah_type = 'HEADER';
            $nasabah_id = $row_nasabah['ID'];
        }
    }
}
```

### 2. Fix Existing Data
File: `fix_nasabah_type.php`

Script untuk memperbaiki data yang sudah ter-upload sebelumnya dengan NASABAH_TYPE = 'NASABAH' dan NASABAH_ID = 0.

**Cara Menjalankan:**
1. Buka browser: `http://drc.simcmbonline.com/erp/php/trip_cit/fix_nasabah_type.php`
2. Script akan otomatis update semua data Laju Phase 1 yang bermasalah
3. Lihat summary berapa data yang berhasil di-update

### 3. Verifikasi
Setelah menjalankan fix:
1. Buka `trip_rekap_harian.php`
2. Pilih Jenis: **Laju Phase 1**
3. Pilih periode yang sesuai dengan data (cek tanggal upload)
4. Data SPBU GRUP MAGENDRA sekarang akan muncul dengan nama "SPBU GRUP MAGENDRA" (bukan nama detail seperti "SPBU 34-13104")

## Contoh Data Sebelum dan Sesudah Fix

### Sebelum:
```
NASABAH_TYPE = 'NASABAH'
NASABAH_ID = '0'
CONCAT result = 'NASABAH_0' → Tidak match dengan CTE
```

### Sesudah:
```
NASABAH_TYPE = 'DETAIL_3'
NASABAH_ID = '31'
CONCAT result = 'DETAIL_3_31' → Match dengan CTE 'DETAIL_3_31'
```

## Struktur Data

### master_nasabah_header
- ID = 3
- NAMA = "SPBU GRUP MAGENDRA"
- ID_JENIS = 2 (Laju Phase 1)

### master_nasabah_detail (contoh)
- ID = 31, ID_HEADER = 3, NAMA = "SPBU 34-14415"
- ID = 34, ID_HEADER = 3, NAMA = "SPBU 34-13307"
- ID = 30, ID_HEADER = 3, NAMA = "SPBU 34-13103"
- dst...

### trip_cit_header (setelah fix)
- NASABAH_TYPE = 'DETAIL_3'
- NASABAH_ID = '31' (atau ID detail lainnya)
- NASABAH_NAMA = 'SPBU 34-14415' (nama dari Excel)

### Report Query
Query di report akan JOIN berdasarkan:
```sql
CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) = 'DETAIL_3_31'
```
Yang akan match dengan CTE:
```sql
CONCAT('DETAIL_', x.ID, '_', y.ID) = 'DETAIL_3_31'
```
Dan menampilkan AREA_NAMA = "SPBU GRUP MAGENDRA" (dari header)

## Files Modified
1. `/var/www/drc.simcmbonline.com/public_html/erp/php/trip_cit/trip_cit_upload_laju1.php` - Fixed upload logic
2. `/var/www/drc.simcmbonline.com/public_html/erp/php/trip_cit/fix_nasabah_type.php` - Script to fix existing data

## Testing
1. Upload file Excel baru → NASABAH_TYPE dan NASABAH_ID akan otomatis terisi dengan benar
2. Jalankan fix_nasabah_type.php → Data lama akan diperbaiki
3. Buka report dengan filter Jenis = "Laju Phase 1" → Data SPBU GRUP MAGENDRA akan muncul
