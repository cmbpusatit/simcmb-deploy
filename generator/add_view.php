<?
$isi = '<?
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    

$fokus  = "progress_id";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];    
 
$progress_id = "";  
if (isset($_REQUEST["progress_id"]))  
  $progress_id=$_REQUEST["progress_id"];  
 
$donasi_id = "";  
if (isset($_REQUEST["donasi_id"]))  
  $donasi_id=$_REQUEST["donasi_id"];  
 
$foto = "";  
if (isset($_REQUEST["foto"]))  
  $foto=$_REQUEST["foto"];  
 
$catatan_progress = "";  
if (isset($_REQUEST["catatan_progress"]))  
  $catatan_progress=$_REQUEST["catatan_progress"];  
 
$remark = "";  
if (isset($_REQUEST["remark"]))  
  $remark=$_REQUEST["remark"];  
 
$created_by = "";  
if (isset($_REQUEST["created_by"]))  
  $created_by=$_REQUEST["created_by"];  
 
$created_date = "";  
if (isset($_REQUEST["created_date"]))  
  $created_date=$_REQUEST["created_date"];  
 
$updated_by = "";  
if (isset($_REQUEST["updated_by"]))  
  $updated_by=$_REQUEST["updated_by"];  
 
$updated_date = "";  
if (isset($_REQUEST["updated_date"]))  
  $updated_date=$_REQUEST["updated_date"];  
 
  if (isset($_REQUEST["op"]))  
  {
  $progress_id = fn_decrypt($progress_id);
  }

if (isset($_REQUEST["simpan"])) {   
  $created_by  = $_SESSION["login"];   
  $created_date  = date("Y-m-d H:i:s");   
  $updated_by  = $_SESSION["login"];   
  $updated_date  = date("Y-m-d H:i:s");   
       
  OpenDb();   
  $query_cek = "SELECT * FROM sb_donasi_progress where 1=2 AND progress_id = \'$progress_id\'";   
     
  $result_cek = QueryDb($query_cek);   
  $num_cek = @mysql_num_rows($result_cek);   
  if($num_cek > 0) {   
  $msg = "<font color=red><br>Tambah Data Gagal, Data Kunci Sudah Ada</font>";      
  } else {   
    $query = "insert into sb_donasi_progress set 
             progress_id = \'$progress_id\', 
             donasi_id = \'$donasi_id\', 
             foto = \'$foto\', 
             catatan_progress = \'$catatan_progress\', 
             remark = \'$remark\', 
             created_by = \'$created_by\',
             created_date = \'$created_date\'";
    $result = QueryDb($query) ;   
    if($result) {         
        ?>  
        <script language="JavaScript">  
         opener.refresh_pop();  
         window.close();  
        </script>  
        <?     
     $fokus="progress_id";    
     $progress_id = "";  
     $donasi_id = "";  
     $foto = "";  
     $catatan_progress = "";  
     $remark = "";  
     $created_by = "";  
     $created_date = "";  
     $updated_by = "";  
     $updated_date = "";  
  }   
  }   
}   

?>
<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Sb Donasi Progress</title>

    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link href="../../font-awesome/css/font-awesome.css" rel="stylesheet">

    <link href="../../css/plugins/iCheck/custom.css" rel="stylesheet">

    <link href="../../css/plugins/chosen/chosen.css" rel="stylesheet">

    <link href="../../css/plugins/colorpicker/bootstrap-colorpicker.min.css" rel="stylesheet">

    <link href="../../css/plugins/cropper/cropper.min.css" rel="stylesheet">

    <link href="../../css/plugins/switchery/switchery.css" rel="stylesheet">

    <link href="../../css/plugins/jasny/jasny-bootstrap.min.css" rel="stylesheet">

    <link href="../../css/plugins/nouslider/jquery.nouislider.css" rel="stylesheet">

    <link href="../../css/plugins/datapicker/datepicker3.css" rel="stylesheet">

    <link href="../../css/plugins/ionRangeSlider/ion.rangeSlider.css" rel="stylesheet">
    <link href="../../css/plugins/ionRangeSlider/ion.rangeSlider.skinFlat.css" rel="stylesheet">

    <link href="../../css/plugins/awesome-bootstrap-checkbox/awesome-bootstrap-checkbox.css" rel="stylesheet">

    <link href="../../css/plugins/clockpicker/clockpicker.css" rel="stylesheet">

    <link href="../../css/plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet">

    <link href="../../css/plugins/select2/select2.min.css" rel="stylesheet">

    <link href="../../css/plugins/touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet">

    <link href="../../css/animate.css" rel="stylesheet">
    <link href="../../css/style.css" rel="stylesheet">


</head>

<?   
echo "<body bgcolor=#d6d8cb topmargin=0 leftmargin=0 marginheight=0 marginwidth=0 onLoad=document.getElementById(\'".$fokus."\').focus()>";   
?>   

        
        <div class="wrapper wrapper-content animated fadeInRight">
                                
            <div class="row">

                <div class="col-lg-12">
                    <div class="ibox float-e-margins">
                        <div class="ibox-title">
              <label class="col-sm-2 col-sm-2 control-label"></label>
                            <h5>TAMBAH SB_DONASI_PROGRESS 
              <small><i><?=$msg?></i></small></h5>
                        </div>
                        <div class="ibox-content">
      
              <form class="form-horizontal m-t-md" id="form1" name="form1" enctype="multipart/form-data" method="post" action="sb_donasi_progress_add_view.php">   

                            <div class="form-group">
                <label class="col-sm-2 control-label">Progress Id</label>
                                <div class="col-sm-4">
                  <input type="text" required="" id="progress_id" name="progress_id" value="<?=$progress_id?>" placeholder="Progress Id" class="form-control" tabindex="1">
                </div>
                            </div>

                            <div class="form-group">
                <label class="col-sm-2 control-label">Donasi Id</label>
                                <div class="col-sm-4">
                  <input type="text" required="" id="donasi_id" name="donasi_id" value="<?=$donasi_id?>" placeholder="Donasi Id" class="form-control" tabindex="2">
                </div>
                            </div>

                            <div class="form-group">
								<label class="col-sm-2 control-label">Foto</label>
                                <div class="col-sm-4">
								<input type="file" required="" id="foto" name="foto">
								</div>
                            </div>
                            <div class="form-group">
                <label class="col-sm-2 control-label">Catatan Progress</label>
                                <div class="col-sm-4">
                  <input type="text" required="" id="catatan_progress" name="catatan_progress" value="<?=$catatan_progress?>" placeholder="Catatan Progress" class="form-control" tabindex="4">
                </div>
                            </div>

                                <div class="form-group">
                  <label class="col-sm-2 control-label">Keterangan</label>
                                    <div class="col-sm-4">
                    <textarea rows="4" cols="50" required="" id="remark" name="remark" placeholder="Keterangan" class="form-control" tabindex="99"><?=$remark?></textarea> 
                  </div>
                                </div>  
                                <div class="hr-line-dashed"></div>
                                <div class="form-group">
                                    <div class="col-sm-4 col-sm-offset-2">
                                        <button class="btn btn-primary" id="simpan" name="simpan" type="submit">Simpan</button>
                                        <button class="btn btn-white" type="button" onclick="Javascript:window.close()">Batal</button>
                                    </div>
                                </div>                
              
                </form>
                        </div>
                    </div>

                    

                    
                    </div>
      </div>
        
        </div>


        </div>

    <!-- Mainly scripts -->
    <script src="../../js/jquery-2.1.1.js"></script>
    <script src="../../js/bootstrap.min.js"></script>

    <!-- Custom and plugin javascript -->
    <script src="../../js/inspinia.js"></script>
    <script src="../../js/plugins/pace/pace.min.js"></script>
    <script src="../../js/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <!-- Chosen -->
    <script src="../../js/plugins/chosen/chosen.jquery.js"></script>

   <!-- JSKnob -->
   <script src="../../js/plugins/jsKnob/jquery.knob.js"></script>

   <!-- Input Mask-->
    <script src="../../js/plugins/jasny/jasny-bootstrap.min.js"></script>

   <!-- Data picker -->
   <script src="../../js/plugins/datapicker/bootstrap-datepicker.js"></script>

   <!-- NouSlider -->
   <script src="../../js/plugins/nouslider/jquery.nouislider.min.js"></script>

   <!-- Switchery -->
   <script src="../../js/plugins/switchery/switchery.js"></script>

    <!-- IonRangeSlider -->
    <script src="../../js/plugins/ionRangeSlider/ion.rangeSlider.min.js"></script>

    <!-- iCheck -->
    <script src="../../js/plugins/iCheck/icheck.min.js"></script>

    <!-- MENU -->
    <script src="../../js/plugins/metisMenu/jquery.metisMenu.js"></script>

    <!-- Color picker -->
    <script src="../../js/plugins/colorpicker/bootstrap-colorpicker.min.js"></script>

    <!-- Clock picker -->
    <script src="../../js/plugins/clockpicker/clockpicker.js"></script>

    <!-- Image cropper -->
    <script src="../../js/plugins/cropper/cropper.min.js"></script>

    <!-- Date range use moment.js same as full calendar plugin -->
    <script src="../../js/plugins/fullcalendar/moment.min.js"></script>

    <!-- Date range picker -->
    <script src="../../js/plugins/daterangepicker/daterangepicker.js"></script>

    <!-- Select2 -->
    <script src="../../js/plugins/select2/select2.full.min.js"></script>

    <!-- TouchSpin -->
    <script src="../../js/plugins/touchspin/jquery.bootstrap-touchspin.min.js"></script>

</body>

</html>
';
$file = "output/".$nama_table."/".$nama_table."_add_view.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>