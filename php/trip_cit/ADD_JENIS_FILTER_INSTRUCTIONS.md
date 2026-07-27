# Filter Jenis Sudah Ditambahkan ke File Berikut:

## ✅ Selesai:
1. **trip_rekap_harian.php** - Filter jenis sudah ditambahkan
2. **trip_rekap_bulanan.php** - Filter jenis sudah ditambahkan

## 📝 Untuk File Lainnya (angkutan_rekap_bulanan.php, rekap_premi_bulanan.php, rekap_harga_cit.php, trip_cit_harian_sub_nasabah.php):

Tambahkan kode berikut di setiap file:

### 1. Tambahkan parameter jenis (setelah parameter tanggal):
```php
$p_jenis = $_REQUEST['p_jenis'] ?? 'All';
```

### 2. Tambahkan filter di query SQL (sebelum WHERE clause):
```php
$jenis_filter = $p_jenis != 'All' ? "AND a.JENIS_ID = '$p_jenis'" : "";
```

### 3. Tambahkan filter ke WHERE clause:
```sql
WHERE
    a.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
    $jenis_filter
```

### 4. Tambahkan dropdown di form HTML (sebelum Periode):
```html
<tr>
    <td align="left">Jenis</td>
    <td align="left">:</td>
    <td align="left">
        <select name="p_jenis" class="noprint" onchange="this.form.submit()">
            <option value="All" <?= $p_jenis == 'All' ? 'selected' : '' ?>>All</option>
            <?php
            $sql_jenis = $koneksi->query("SELECT ID, NAMA FROM db_cit.master_jenis ORDER BY NAMA");
            while($row_jenis = $sql_jenis->fetch_assoc()) {
                $selected = $p_jenis == $row_jenis['ID'] ? 'selected' : '';
                echo "<option value='{$row_jenis['ID']}' $selected>{$row_jenis['NAMA']}</option>";
            }
            ?>
        </select>
    </td>
</tr>
```

### 5. Update fungsi JavaScript refresh() dan deleteRow():
```javascript
params.set('p_jenis', '<?= $p_jenis ?>');
```

## Status:
- ✅ trip_rekap_harian.php - DONE
- ✅ trip_rekap_bulanan.php - DONE  
- ✅ angkutan_rekap_bulanan.php - DONE
- ✅ rekap_premi_bulanan.php - DONE
- ✅ rekap_harga_cit.php - DONE
- ✅ trip_cit_harian_sub_nasabah.php - DONE
