<?
require_once("include/sessionchecker.php");  
require_once("include/common.php");  
require_once("include/rupiah.php");  
require_once("include/mainconfig.php");  
require_once("include/db_functions.php");  
//require_once("include/theme.php");  
require_once("include/sessioninfo.php");  
//require_once("classes/tc_calendar.php");  
$s_user = $_SESSION[login];  
$s_nama = $_SESSION[nama];  
$s_role = $_SESSION[role_id];    
	OpenDb();  
$user = $s_user;
?>
<!DOCTYPE html>
<html lang="en">
<head>        
    <title>Utility</title>
    
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    
    <link rel="icon" type="image/ico" href="img/logo_new.png"/>
    
    <link href="css/stylesheets.css" rel="stylesheet" type="text/css" />        
    
    <script type='text/javascript' src='js/plugins/jquery/jquery.min.js'></script>
    <script type='text/javascript' src='js/plugins/jquery/jquery-ui.min.js'></script>   
    <script type='text/javascript' src='js/plugins/jquery/jquery-migrate.min.js'></script>
    <script type='text/javascript' src='js/plugins/jquery/globalize.js'></script>    
    <script type='text/javascript' src='js/plugins/bootstrap/bootstrap.min.js'></script>
    
    <script type='text/javascript' src='js/plugins/uniform/jquery.uniform.min.js'></script>
    
    <script type='text/javascript' src='js/plugins/knob/jquery.knob.js'></script>
    <script type='text/javascript' src='js/plugins/sparkline/jquery.sparkline.min.js'></script>
    
    <script type='text/javascript' src='js/plugins/flot/jquery.flot.js'></script>
    <script type='text/javascript' src='js/plugins/flot/jquery.flot.pie.js'></script>    
    <script type='text/javascript' src='js/plugins/flot/jquery.flot.resize.js'></script>
    
    <script type='text/javascript' src='js/plugins.js'></script>    
    <script type='text/javascript' src='js/actions.js'></script>    
    <script type='text/javascript' src='js/charts.js'></script>
    <script type='text/javascript' src='js/settings.js'></script>

	<link href="css/ema_style.css" rel="stylesheet" type="text/css" />
	
</head>
<body class="bg-img-num1"> 
    <div class="container">        
        <div class="row">
            <div class="col-md-12">
                
                <div class="block block-fill-white">
                    <div class="content">
                        <div style="width: 100%;">

<table width='100%' cellpadding='10' cellspacing='10'>
<tr>
<td align='left' valign='top'>
    
<font class='mainTitle'>DASHBOARD</font>
<hr style='background-color: #0080c0; height: 1px; border: 0;'>
<table border='0' cellpadding='2' cellspacing='0'>
<?
$sql = "select * from adm_menu where modul='D' order by kode_menu";
$rs = mysql_query($sql);
while ($row = mysql_fetch_array($rs))
{
?>
<tr height=25>
    <td width='40' align='center' valign='top'>
    </td>
    <td colspan=3 width='50' align='left' valign='top'>
    </td>
    <td colspan=3 width='500' align='left' valign='top'>
        <a href='<?=$row[nama_folder]?>' target='framemain'>
		<?=$row[kode_menu]?>.&nbsp;&nbsp;&nbsp;
        <?=$row[nama_menu]?>
        </a>
    </td>
</tr>
<?

}
?>
</table>

<br>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</td>    
</tr>    
</table>    
						
						</div>
                    </div>
                </div>
            </div>
		</div>

		
    </div>
    
</body>
</html>