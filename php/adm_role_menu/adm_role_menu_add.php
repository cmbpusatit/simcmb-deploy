<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
require_once("../../classes/tc_calendar.php");  

$s_user = $_SESSION['login'];  
$s_panggilan = $_SESSION['panggilan'];  
$s_unit = $_SESSION['unit'];    
$sub_unit = $_SESSION['sub_unit'];    
OpenDb();   

// Initialize variables
$fokus = isset($_REQUEST["fokus"]) ? $_REQUEST["fokus"] : "id";
$id = isset($_REQUEST["id"]) ? $_REQUEST["id"] : "";
$role_id = isset($_REQUEST["role_id"]) ? $_REQUEST["role_id"] : "";
$kode_menu = isset($_REQUEST["kode_menu"]) ? $_REQUEST["kode_menu"] : "";
$modul = isset($_REQUEST["modul"]) ? $_REQUEST["modul"] : "";
$remark = isset($_REQUEST["remark"]) ? $_REQUEST["remark"] : "";
$system = isset($_REQUEST["system"]) ? $_REQUEST["system"] : "operasional";
$cabange = isset($_REQUEST["cabange"]) ? $_REQUEST["cabange"] : "cmb_surabaya";

// Database table configuration
if($system == 'operasional') {
    $role_menu_table = "cmb_admin.adm_role_menu_cabang_sedela";  // Operational role-menu mapping
    $menu_table = "cmb_admin.adm_menu_cabang";                   // Operational menu table
    $dbnya = 'cmb_admin';
    $is_operasional = true;
} else {
    $role_menu_table = "adm_role_menu";                          // Central role-menu mapping
    $menu_table = "adm_menu";                                    // Central menu table
    $dbnya = 'cmb_admin2';
    $is_operasional = false;
}

// Handle form submission
if (isset($_REQUEST["simpan"])) {    
    $created_by = $_SESSION["login"];    
    $created_date = date("Y-m-d H:i:s");    
    $updated_by = $_SESSION["login"];    
    $updated_date = date("Y-m-d H:i:s");    
    
    $p = "";
    if($is_operasional) {
        $p = "cabang = '$cabange',";
    }
        
    OpenDb(); 
    $query = "INSERT INTO $role_menu_table SET  
              role_id = '$role_id', 
              kode_menu = '$kode_menu', 
              remark = '$remark', 
              $p 
              created_by = '$created_by', 
              created_date = '$created_date'"; 

    $result = mysqli_query($koneksi, $query);    
    if($result) {          
        ?>   
        <script language="JavaScript">   
         opener.refresh();
         window.location.href = 'adm_role_menu_add.php?system=<?php echo $system; ?>&cabange=<?php echo $cabange; ?>';   
        </script>   
        <?php        
    }   
}    

// Fetch existing data if editing
if (!isset($_REQUEST["GN"]) || $_REQUEST["GN"] != "OK") {    
    OpenDb();    
    $sql = "SELECT * FROM $role_menu_table WHERE id = '$id'";    
    $result = mysqli_query($koneksi, $sql);    
    while ($row = @mysqli_fetch_array($result)) {    
        $id = $row['id'];  
        $kode_menu = $row['kode_menu'];  
        $remark = $row['remark'];  
        $created_by = $row['created_by'];  
        $created_date = $row['created_date'];  
        $updated_by = $row['updated_by'];  
        $updated_date = $row['updated_date'];  
    }    
}    
?>    

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">   
<head>   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Tambah ADM ROLE MENU</title>   
<link href="../../../images/assyifa.jpg" rel="shortcut icon" />
<link rel="stylesheet" type="text/css" href="../style/style/style.css">   
<link rel="stylesheet" type="text/css" href="../style/style/tooltips.css">   
<link href="../calendar.css" rel="stylesheet" type="text/css" />  
<script language="javascript" src="../calendar.js"></script>  
<style type="text/css">  
body { font-size: 11px; font-family: "verdana"; }  
pre { font-family: "verdana"; font-size: 10px; background-color: #FFFFCC; padding: 5px 5px 5px 5px; }  
pre .comment { color: #008000; }  
pre .builtin { color:#FF0000;  }  
</style>  
<script language="JavaScript" src="../script/script/ajax.js"></script>   
<script language="JavaScript" src="../script/script/tools.js"></script>   
<script language="JavaScript" src="../script/script/tooltips.js"></script>   
<script language="JavaScript" src="../script/script/tables.js"></script>   
<script language="javascript" src="../script/script/validasi.js"></script>   

<link rel="stylesheet" href="../select/chosen.css">
<script language="javascript" src="../select/jquery.js"></script> 
<script src="../select/chosen.jquery.js"></script> 
<script src="../select/jquery-ui.js"></script>
<script language="javascript">
$(function () {
    $("#role_id").chosen({search_contains: true,no_results_text: "role_id Tidak Ditemukan",width:"90%"});
    $("#kode_menu").chosen({search_contains: true,no_results_text: "kode_menu Tidak Ditemukan",width:"90%"});
});
</script> 
	
<script language="javascript">   
function BackView(){    
    document.location.href="adm_role_menu_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
    var x = document.getElementById("waitBox").innerHTML;   
    document.getElementById(areaId).innerHTML = x;   
}   
 
function focusNext(pKolom, elemName, evt) {   
    evt = (evt) ? evt : event;    
    var charCode = (evt.charCode) ? evt.charCode : ((evt.which) ? evt.which : evt.keyCode);    
    switch (charCode) { 
        case 13:  //enter 
            if (pKolom != "kode_barang") {
                document.getElementById(elemName).focus();    
                return false;    
            } else { 
                document.location.href="adm_role_menu_add.php?id="+document.form1.id.value;  
                return false; 
            } 
            break; 
        case 113: // F2 - Cetak 
            alert("F2 - Cetak")  
            return false;    
            break; 
        case 27: // Pencarian 
            newWindow("lov_.php?flag=0","CariData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0");    
            return false;    
            break; 
        case 123:  
            window.close(); 
            return false;    
            break; 
        default: 
            return true;    
    }   
    return true;    
}    

function GetNomer(){    
    document.location.href="adm_role_menu_add.php?id=<?php echo $id?>&GN=OK"; 
}   
 
function panggil(elem) {  
    var lain = new Array('role_id','kode_menu','remark');
    for (i=0;i<lain.length;i++) {  
        if (lain[i] == elem) {  
            document.getElementById(elem).style.background='#4cff15';  
        } else {  
            document.getElementById(lain[i]).style.background='#FFFFFF';  
        }  
    }  
}  
 
function cek() {
    if (document.form1.role_id.value.length == 0) {  
        alert("Anda Harus Mengisikan Data Untuk Role Id!");  
        document.form1.role_id.focus();  
        return false;  
    }  

    if (document.form1.kode_menu.value.length == 0) {  
        alert("Anda Harus Mengisikan Data Untuk Kode Menu!");  
        document.form1.kode_menu.focus();  
        return false;  
    }  

    return true;  
}  
</script>  
</head>  

<body bgcolor="#d6d8cb" topmargin="0" leftmargin="0" marginheight="0" marginwidth="0" onLoad="document.getElementById('<?php echo $fokus?>').focus()">   
<div id="waitBox" style="position:absolute; visibility:hidden;">   
    <img src="images/movewait.gif" border="0" />Silahkan;tunggu...   
</div>   

<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="adm_role_menu_add.php" onSubmit="return cek();">   
<table border="0" cellpadding="0" cellspacing="0" width="99%" align="center">   
    <tr height="20">
        <td width="28" background="../../theme/green/bgpop_01.jpg"></td>
        <td width="*" background="../../theme/green/bgpop_02a.jpg"></td>
        <td width="28" background="../../theme/green/bgpop_03.jpg"></td>
    </tr>
    <tr height="150">   
        <td width="28" background="../../theme/green/bgpop_04a.jpg" style="background-repeat:repeat-y"></td>   
        <td width="0" style="background-color:#FFFFFF; padding:0px">   
            <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">   
                <tr height="30">   
                    <td class="header" colspan="3"><div align="center">TAMBAH ADM ROLE MENU</div></td>   
                </tr> 
                <tr>  
                    <input type="hidden" name="system" value="<?php echo $system?>" />
                    <input type="hidden" name="cabange" value="<?php echo $cabange?>" />
                    <td width="30%"><strong>ROLE ID</strong></td>  
                    <td width="70%" colspan="2"> 
                        <select required name="role_id" id="role_id" tabindex="2" onKeyPress="return focusNext('role_id','role_id',event)" onFocus="showhint('Anda Harus Memilih Role Id !', this, event, '100px');panggil('role_id')">  
                            <option value="" <?php echo StringIsSelected("", $role_id); ?>>Pilih Role</option>
                            <?php  
                            OpenDb();                      
                            $sql = "SELECT * FROM $dbnya.adm_role ORDER BY role_id";  
                            $result = mysqli_query($koneksi, $sql);    
                            while ($row = mysqli_fetch_array($result)) {    
                                echo '<option value="'.$row['role_id'].'" '.StringIsSelected($row['role_id'], $role_id).'>'.$row['role_id'].' - '.$row['nama_role'].'</option>';  
                            }
                            CloseDb();
                            ?>    
                        </select>
                    </td>  
                </tr>  
                <tr>  
                    <td width="30%"><strong>KODE MENU</strong></td>  
                    <td width="70%" colspan="2"> 
                        <select required name="kode_menu" id="kode_menu" tabindex="3" onKeyPress="return focusNext('kode_menu','kode_menu',event)" onFocus="showhint('Anda Harus Memilih Kode Menu !', this, event, '100px');panggil('kode_menu')">  
                            <option value="" <?php echo StringIsSelected("", $kode_menu); ?>>Pilih</option>  
                            <?php  
                            OpenDb();
                            $p = "";
                            if($is_operasional) {
                                $p = "AND b.cabang='$cabange'";
                            }
                            
                            // Get all menus from both central and operational tables
                            $sql = "(SELECT a.kode_menu, a.nama_menu, b.role_id 
                                    FROM adm_menu a 
                                    LEFT JOIN $role_menu_table b ON (a.kode_menu = b.kode_menu AND b.role_id = '$role_id' $p)
                                    WHERE b.role_id IS NULL)
                                    
                                    UNION
                                    
                                    (SELECT a.kode_menu, a.nama_menu, b.role_id 
                                    FROM cmb_admin.adm_menu_cabang a 
                                    LEFT JOIN $role_menu_table b ON (a.kode_menu = b.kode_menu AND b.role_id = '$role_id' $p)
                                    WHERE b.role_id IS NULL)
                                    
                                    ORDER BY kode_menu";
                            
                            $result = mysqli_query($koneksi, $sql);    
                            while ($row = mysqli_fetch_array($result)) {    
                                echo '<option value="'.$row['kode_menu'].'" '.StringIsSelected($row['kode_menu'], $kode_menu).'>'.$row['kode_menu'].' - '.$row['nama_menu'].'</option>';  
                            }
                            CloseDb();
                            ?>    
                        </select>
                    </td>  
                </tr>  
                <tr>  
                    <td><strong>Keterangan</strong></td>  
                    <td colspan="2"><textarea name="remark" autocomplete="off" id="remark" cols="40" rows="3" onKeyPress="return focusNext('remark','simpan', event)" onFocus="panggil('remark')"><?php echo $remark?></textarea></td>  
                </tr>  
                <tr>   
                    <td align="left" colspan="3">   
                        <input type="submit" name="simpan" id="simpan" value="Simpan" class="but" onFocus="panggil('simpan')"/>   
                        <input type="button" name="view" id="view" value="Close" class="but" onClick="window.close();" />  
                    </td>  
                </tr>   
            </table>   
        </td>   
        <td width="28" background="../../theme/green/bgpop_06a.jpg"></td>
    </tr>   
    <tr height="28">
        <td width="28" background="../../theme/green/bgpop_07.jpg"></td>
        <td width="*" background="../../theme/green/bgpop_08a.jpg"></td>
        <td width="28" background="../../theme/green/bgpop_09.jpg"></td>
    </tr>
</table>   
</form>   
</body>   
</html>