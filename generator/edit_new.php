<?
$isi = '<?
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
  $query_cek = "SELECT * FROM sb_donasi_progress where progress_id = \'$progress_id\'";   
     
  $result_cek = QueryDb($query_cek);   
  $num_cek = @mysql_num_rows($result_cek);   
  if($num_cek > 0) {   
    $query = "update sb_donasi_progress  set  
             donasi_id = \'$donasi_id\', 
             foto = \'$foto\', 
             catatan_progress = \'$catatan_progress\', 
             remark = \'$remark\', 
             updated_by = \'$updated_by\', updated_date = \'$updated_date\' 
    where progress_id = \'$progress_id\' "; 
    $result = QueryDb($query) ;    
    if($result)  
	    {          
        ?>   
        <script language="JavaScript">   
         document.location.href = "main.php?menu=<?=$menu?>&modul=<?=$modul?>&act=view";      
        </script>   
        <?      
		}   
  } 
  elseif ($fileName == "xxx")
  {
  $msg = "<font color=red><br>Tambah Data Gagal, Type File yang di ijinkan adalah JPG</font>";      
  }
  else {   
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
         document.location.href = "main.php?menu=<?=$menu?>&modul=<?=$modul?>&act=view";     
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

OpenDb();    
$sql ="select * from sb_donasi_progress where progress_id = \'$progress_id\'";    
$result =QueryDb($sql);    
while ($row = @mysql_fetch_array($result))    
{    
     $progress_id = $row[progress_id];  
     $donasi_id = $row[donasi_id];  
     $foto = $row[foto];  
     $catatan_progress = $row[catatan_progress];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  
}    

?>
<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Sb Donasi Progress</title>

    <link href="css/plugins/datapicker/datepicker3.css" rel="stylesheet">

<script language=javascript>
	function batal()
	{
	document.location.href =\'main.php?menu=<?=$menu?>&modul=<?=$modul?>&act=view\';
	}
	</script>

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
                            <h5>UBAH SB_DONASI_PROGRESS 
              <small><i><?=$msg?></i></small></h5>
                        </div>
                        <div class="ibox-content">
      
              <form class="form-horizontal m-t-md" id="form1" name="form1" enctype="multipart/form-data" method="post" action="main.php?menu=<?=$menu?>&modul=<?=$modul?>&act=edit_new">   

                            <div class="form-group">
                <label class="col-sm-2 control-label">Progress Id</label>
                                <div class="col-sm-4">
                  <input type="number" required="" id="progress_id" name="progress_id" value="<?=$progress_id?>" placeholder="Progress Id" class="form-control" tabindex="1">
                </div>
                            </div>

                            <div class="form-group">
                <label class="col-sm-2 control-label">Donasi Id</label>
                                <div class="col-sm-4">
                  <input type="number" required="" id="donasi_id" name="donasi_id" value="<?=$donasi_id?>" placeholder="Donasi Id" class="form-control" tabindex="2">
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
                    <textarea rows="4" cols="50" required="" id="catatan_progress" name="catatan_progress" placeholder="Catatan Progress" class="form-control" tabindex="4"><?=$catatan_progress?></textarea> 
                  </div>
                                </div>  
    <input type=hidden name=created_by id=created_by value="<?=$created_by?>">
    <input type=hidden name=created_date id=created_date value="<?=$created_date?>">
    <input type=hidden name=updated_by id=updated_by value="<?=$updated_by?>">
    <input type=hidden name=updated_date id=updated_date value="<?=$updated_date?>">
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
                                        <button class="btn btn-white" type="button" onclick="Javascript:batal()">Batal</button>
                                    </div>
                                </div>                
              
                </form>
                        </div>
                    </div>

                    

                    
                    </div>
      </div>
        
        </div>


        </div>


   <!-- Data picker -->
   <script src="js/plugins/datapicker/bootstrap-datepicker.js"></script>

</body>

</html>
';
$file = "output/".$nama_table."/".$nama_table."_edit_new.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>