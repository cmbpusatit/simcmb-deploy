<?
$isi = '<script language=Javascript>
location.href="../../";
</script>';
$file = "output/".$nama_table."/index.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>