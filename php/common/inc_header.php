<tr>
<td>
<table width="100%">
<?php  
OpenDb();
$sql = "select * from adm_identitas limit 1";
$rs = mysqli_query($koneksi,$sql);
while ($row = mysqli_fetch_array($rs))
{
?>
	<tr>
		<td width="15%">
		<img src="../../upload/<?php echo $row[logo]?>" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />
		</td>
		<td width="*">
		<strong>
		<font size=4><?php echo $row[nama]?></font><br>
		<?php echo $row[alamat]?><br>
		<?php echo $row[telp]?><br>
		<?php echo $row[fax]?><br>
		</strong>
		</td>
	</tr>
<?php  
}
?>	
</table>
</td>
</tr> 