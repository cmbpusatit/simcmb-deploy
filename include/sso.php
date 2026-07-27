<?php
$token_exist = GetValueC_New($koneksi,"cmb_admin2.adm_user","token","username='".$_SESSION['login']."'");
$token=$_SESSION['token'];

if ($token_exist!==$token)
{ 
	if (file_exists("logout.php")) 
	   $addr = "logout.php";
	elseif (file_exists("../logout.php")) 
	   $addr = "../logout.php";
	elseif(file_exists("../../logout.php")) 
	   	   $addr = "../../logout.php";
	else	
		   $addr = "../../../logout.php"; ?> 
	<script language="javascript">
	alert('Ada Pengguna Lain Yang Sedang Login Dengan User ini !');
	if (self != self.top) 
	{
		top.window.location.href='<?=$addr?>';
	}
	else if (self.name != "")
	{
		opener.top.window.location.href='<?=$addr?>';
		window.close();
	}	
	else
	{
		window.location.href='<?=$addr?>';	
	}
	</script>
<?php
	exit();
}  
?>