<?php
// pastikan $koneksi, $modul, $s_role sudah ada
$sql = "SELECT target, kode_menu, nama_menu, nama_folder
        FROM adm_role_menu_v
        WHERE modul='$modul' AND role_id='$s_role' AND status_aktif='Y'
        ORDER BY kode_menu";
$rs = mysqli_query($koneksi, $sql);
?>

<div class="list-group list-group-flush">
<?php while ($row = mysqli_fetch_assoc($rs)): ?>
  <a  href="#" 
      class="list-group-item list-group-item-action menu-link"
      data-target="<?= htmlspecialchars($row['nama_folder']); ?>">
      <strong><?= $row['kode_menu']; ?>.</strong>&nbsp;<?= $row['nama_menu']; ?>
  </a>
<?php endwhile; ?>
</div>
