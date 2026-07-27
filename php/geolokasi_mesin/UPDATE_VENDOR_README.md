# Update Geolokasi Mesin - Penambahan Kolom VENDOR

## Perubahan yang Dilakukan

### 1. Database
- **Tabel**: `cmb_admin2.geolokasi_mesin`
- **Kolom Baru**: `vendor VARCHAR(100) NULL`
- **Posisi**: Setelah kolom `keterangan`

### 2. Template Excel
- **File**: `TEMPLATE_UPLOAD_GEOLOKASI_MESIN.xls`
- **Kolom Baru**: Kolom E - VENDOR
- **Struktur Template**:
  - Kolom A: ID_MESIN
  - Kolom B: LOKASI
  - Kolom C: ALAMAT
  - Kolom D: KOORDINAT (format: latitude, longitude)
  - Kolom E: VENDOR (BARU)
  - Kolom F: KETERANGAN

### 3. File yang Diupdate

#### geolokasi_mesin_import_proses.php
- Menambahkan pembacaan kolom vendor dari Excel (kolom 5)
- Menambahkan field vendor ke query INSERT

#### geolokasi_mesin_report_view.php
- Menambahkan kolom VENDOR di header tabel
- Menambahkan field vendor di SELECT query
- Menampilkan data vendor di setiap baris tabel

### 4. Backup
- Template lama disimpan sebagai: `TEMPLATE_UPLOAD_GEOLOKASI_MESIN_OLD.xls`

## Cara Penggunaan

### Upload Data dengan Vendor
1. Download template: `TEMPLATE_UPLOAD_GEOLOKASI_MESIN.xls`
2. Isi data sesuai kolom:
   - ID_MESIN: ID unik mesin
   - LOKASI: Nama lokasi
   - ALAMAT: Alamat lengkap
   - KOORDINAT: Format "latitude, longitude" (contoh: -6.2088, 106.8456)
   - KETERANGAN: Keterangan tambahan
   - VENDOR: Nama vendor (contoh: Vendor-CAKRAWALA, Vendor-CAKBDG)
3. Save file Excel
4. Upload melalui menu Upload di halaman Geolokasi Mesin

### Lihat Data
- Kolom VENDOR akan muncul di tabel report
- Data dapat difilter berdasarkan vendor menggunakan dropdown filter yang sudah ada

## Catatan
- Kolom vendor bersifat OPTIONAL (boleh kosong)
- Data lama yang tidak memiliki vendor akan menampilkan nilai NULL/kosong
- Saat re-upload data dengan ID_MESIN yang sama, data lama akan dihapus dan diganti dengan data baru (termasuk vendor)

## Testing
1. Upload data dengan kolom vendor terisi
2. Cek di report apakah vendor muncul
3. Filter berdasarkan vendor
4. Upload data tanpa vendor (kolom kosong) - harus tetap berhasil
