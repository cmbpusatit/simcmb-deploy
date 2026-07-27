<?php
require_once __DIR__ . '/../simple_notifications.php';

$message = "";
$error = "";

// Proses submit form
if (isset($_REQUEST["submit_ticket"])) {
    $nama_lengkap = trim($_REQUEST["nama_lengkap"]);
    $cabang = trim($_REQUEST["cabang"]);
    $divisi_bidang = trim($_REQUEST["divisi_bidang"]);
    $jabatan = trim($_REQUEST["jabatan"]);
    $problem_masalah = trim($_REQUEST["problem_masalah"]);
    
    if (empty($nama_lengkap) || empty($problem_masalah)) {
        $error = "Nama lengkap dan problem/masalah harus diisi!";
    } else {
        // Ambil data user dari session
        $id_user = $_SESSION['login'];
        $created_by = $_SESSION['login'];
        
        // Insert ke database ticketing dengan semua field yang diperlukan
        $insert_query = "INSERT INTO invenIT.log_ticket_it 
                        (id_user, nama_lengkap, cabang, divisi_bidang, jabatan, problem_masalah, status_tiket, created_by) 
                        VALUES 
                        ('$id_user', '$nama_lengkap', '$cabang', '$divisi_bidang', '$jabatan', '$problem_masalah', 'OPEN', '$created_by')";
        
        $result = mysqli_query($koneksi, $insert_query);
        if ($result) {
            $ticket_id = mysqli_insert_id($koneksi);
            $message = "Tiket berhasil dibuat dengan ID: #$ticket_id";
            
            // Send notification for new ticket
            notifyNewTicket($ticket_id, $nama_lengkap);
            
            // Trigger client-side notification
            echo "<script>if(typeof addNotificationToDropdown === 'function') { addNotificationToDropdown('Tiket baru #$ticket_id dibuat', 'Tiket berhasil dibuat oleh $nama_lengkap'); }</script>";
            
            // Reset form
            $nama_lengkap = "";
            $cabang = "";
            $divisi_bidang = "";
            $jabatan = "";
            $problem_masalah = "";
        } else {
            $error = "Gagal membuat tiket: " . mysqli_error($koneksi);
        }
    }
}
?>

<script language="javascript">   
function cek() {
    var nama_lengkap = document.form1.nama_lengkap.value;
    var cabang = document.form1.cabang.value;
    var divisi_bidang = document.form1.divisi_bidang.value;
    var jabatan = document.form1.jabatan.value;
    var problem_masalah = document.form1.problem_masalah.value;
    
    if (nama_lengkap.length == 0) {  
        alert("Anda Harus Mengisikan Nama Lengkap!");  
        document.form1.nama_lengkap.focus();  
        return false;  
    }
    if (cabang.length == 0) {  
        alert("Anda Harus Memilih Cabang!");  
        document.form1.cabang.focus();  
        return false;  
    }
    if (divisi_bidang.length == 0) {  
        alert("Anda Harus Memilih Divisi/Bidang!");  
        document.form1.divisi_bidang.focus();  
        return false;  
    }
    if (jabatan.length == 0) {  
        alert("Anda Harus Memilih Jabatan!");  
        document.form1.jabatan.focus();  
        return false;  
    }
    if (problem_masalah.length == 0) {  
        alert("Anda Harus Mengisikan Problem/Masalah!");  
        document.form1.problem_masalah.focus();  
        return false;  
    }  
    return true;  
}  
</script>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="text-center mb-0">FORM TICKETING IT MAINTENANCE</h3>
            </div>
            <div class="card-body">
                <?php if ($message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form id="form1" name="form1" method="post" action="main.php?page=form" onSubmit="return cek();">
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label"><strong>NAMA LENGKAP</strong></label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control"
                               value="<?php echo isset($nama_lengkap) ? $nama_lengkap : ''; ?>" required />
                    </div>
                    
                    <div class="mb-3">
                        <label for="cabang" class="form-label"><strong>CABANG</strong></label>
                        <select name="cabang" id="cabang" class="form-select" required>
                            <option value="">Pilih Cabang</option>
                            <option value="PUSAT" <?php echo (isset($cabang) && $cabang == 'PUSAT') ? 'selected' : ''; ?>>PUSAT</option>
                            <option value="BINTARO" <?php echo (isset($cabang) && $cabang == 'BINTARO') ? 'selected' : ''; ?>>BINTARO</option>
                            <option value="BANDUNG" <?php echo (isset($cabang) && $cabang == 'BANDUNG') ? 'selected' : ''; ?>>BANDUNG</option>
                            <option value="SURABAYA" <?php echo (isset($cabang) && $cabang == 'SURABAYA') ? 'selected' : ''; ?>>SURABAYA</option>
                            <option value="MEDAN" <?php echo (isset($cabang) && $cabang == 'MEDAN') ? 'selected' : ''; ?>>MEDAN</option>
                            <option value="BANJARMASIN" <?php echo (isset($cabang) && $cabang == 'BANJARMASIN') ? 'selected' : ''; ?>>BANJARMASIN</option>
                            <option value="SEMARANG" <?php echo (isset($cabang) && $cabang == 'SEMARANG') ? 'selected' : ''; ?>>SEMARANG</option>
                            <option value="YOGYAKARTA" <?php echo (isset($cabang) && $cabang == 'YOGYAKARTA') ? 'selected' : ''; ?>>YOGYAKARTA</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="divisi_bidang" class="form-label"><strong>DIVISI/BIDANG</strong></label>
                        <select name="divisi_bidang" id="divisi_bidang" class="form-select" required>
                            <option value="">Pilih Divisi/Bidang</option>
                            <option value="GA" <?php echo (isset($divisi_bidang) && $divisi_bidang == 'GA') ? 'selected' : ''; ?>>GA</option>
                            <option value="HC" <?php echo (isset($divisi_bidang) && $divisi_bidang == 'HC') ? 'selected' : ''; ?>>HC</option>
                            <option value="OPERASIONAL" <?php echo (isset($divisi_bidang) && $divisi_bidang == 'OPERASIONAL') ? 'selected' : ''; ?>>OPERASIONAL</option>
                            <option value="MONITORING" <?php echo (isset($divisi_bidang) && $divisi_bidang == 'MONITORING') ? 'selected' : ''; ?>>MONITORING</option>
                            <option value="RBC" <?php echo (isset($divisi_bidang) && $divisi_bidang == 'RBC') ? 'selected' : ''; ?>>RBC</option>
                            <option value="AKUNTING" <?php echo (isset($divisi_bidang) && $divisi_bidang == 'AKUNTING') ? 'selected' : ''; ?>>AKUNTING</option>
                            <option value="ADMIN" <?php echo (isset($divisi_bidang) && $divisi_bidang == 'ADMIN') ? 'selected' : ''; ?>>ADMIN</option>
                            <option value="CPC" <?php echo (isset($divisi_bidang) && $divisi_bidang == 'CPC') ? 'selected' : ''; ?>>CPC</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jabatan" class="form-label"><strong>JABATAN</strong></label>
                        <select name="jabatan" id="jabatan" class="form-select" required>
                            <option value="">Pilih Jabatan</option>
                            <option value="KEPALA BAGIAN" <?php echo (isset($jabatan) && $jabatan == 'KEPALA BAGIAN') ? 'selected' : ''; ?>>KEPALA BAGIAN</option>
                            <option value="KEPALA CABANG" <?php echo (isset($jabatan) && $jabatan == 'KEPALA CABANG') ? 'selected' : ''; ?>>KEPALA CABANG</option>
                            <option value="STAFF" <?php echo (isset($jabatan) && $jabatan == 'STAFF') ? 'selected' : ''; ?>>STAFF</option>
                            <option value="PEGAWAI" <?php echo (isset($jabatan) && $jabatan == 'PEGAWAI') ? 'selected' : ''; ?>>PEGAWAI</option>
                            <option value="DIREKTUR UTAMA" <?php echo (isset($jabatan) && $jabatan == 'DIREKTUR UTAMA') ? 'selected' : ''; ?>>DIREKTUR UTAMA</option>
                            <option value="DIREKSI" <?php echo (isset($jabatan) && $jabatan == 'DIREKSI') ? 'selected' : ''; ?>>DIREKSI</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="problem_masalah" class="form-label"><strong>PROBLEM/MASALAH *</strong></label>
                        <textarea name="problem_masalah" id="problem_masalah" class="form-control" rows="4"
                                  placeholder="Jelaskan masalah IT yang Anda alami..." required><?php echo isset($problem_masalah) ? $problem_masalah : ''; ?></textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" name="submit_ticket" id="submit_ticket" class="btn btn-primary btn-lg">Submit Tiket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>