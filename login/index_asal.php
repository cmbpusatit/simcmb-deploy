<?php
require_once('../include/mainconfig.php');
require_once('../include/version.php');

	function OpenDB(){
		global $db_host, $db_user, $db_pass, $db_name;
		mysql_connect($db_host,$db_user,$db_pass) or die("Database Connection Failure !");
		mysql_select_db($db_name) or die ("Database Not Found !");
	}
	
	Function GetValueC($tablename, $column, $where) {
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = mysql_query($sql);
		$row_get_value = mysql_fetch_row($result_get_value);
		$cValue = $row_get_value[0];
		if ($cValue == null )
			$cValue = "-";
		return $cValue;
	}


session_name("jp");
session_start();
OpenDB();
	$logo = GetValueC("identitas","logo","1=1");

if (isset($_SESSION['namakeuangan'])){ 
		header("Location:../main.php");

		}
?>
<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?=$G_NAME?> - <?=$G_COPYRIGHT?></title>

        <!-- CSS -->
        <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto:400,100,300,500">
        <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="assets/css/form-elements.css">
        <link rel="stylesheet" href="assets/css/style.css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
            <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
            <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->

        <!-- Favicon and touch icons -->
        <!--link rel="shortcut icon" href="assets/ico/favicon.png"-->
        <link rel="shortcut icon" href="../php/Logo/<?=$logo?>">
        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/ico/apple-touch-icon-144-precomposed.png">
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/ico/apple-touch-icon-114-precomposed.png">
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/ico/apple-touch-icon-72-precomposed.png">
        <link rel="apple-touch-icon-precomposed" href="assets/ico/apple-touch-icon-57-precomposed.png">
		<style>
		input[type="text"], input[type="password"], textarea, textarea.form-control {
		    height: 40px;
			width: 75%;
			margin: 0 auto;
			padding: 0 20px;
			vertical-align: middle;
			background: #f8f8f8;
			border: 3px solid #ddd;
			font-family: 'Roboto', sans-serif;
			font-size: 16px;
			font-weight: 300;
			line-height: 50px;
			color: #888;
			-moz-border-radius: 4px;
			-webkit-border-radius: 4px;
			border-radius: 4px;
			-moz-box-shadow: none;
			-webkit-box-shadow: none;
			box-shadow: none;
			-o-transition: all .3s;
			-moz-transition: all .3s;
			-webkit-transition: all .3s;
			-ms-transition: all .3s;
			transition: all .3s;
		}
		.form-bottom form button.btn {
			width: 75%;
		}
		button.btn {{
			height: 50px;
			margin: 0 auto;
			padding: 0 20px;
			vertical-align: middle;
			background: #19b9e7;
			border: 0;
			font-family: 'Roboto', sans-serif;
			font-size: 16px;
			font-weight: 300;
			line-height: 50px;
			color: #fff;
			-moz-border-radius: 4px;
			-webkit-border-radius: 4px;
			border-radius: 4px;
			text-shadow: none;
			-moz-box-shadow: none;
			-webkit-box-shadow: none;
			box-shadow: none;
			-o-transition: all .3s;
			-moz-transition: all .3s;
			-webkit-transition: all .3s;
			-ms-transition: all .3s;
			transition: all .3s;
		}
		</style>
    </head>

    <body style="background:#615e14;">
    <!--body style="background:#FFFDD0;">

        <!-- Top content -->
        <div class="top-content">
        	
            <div class="inner-bg">
                <div class="container">
                	
                    <div class="row">
                        <div class="col-sm-8 col-sm-offset-2 text">
                            <h1>DATA DAN INFORMASI KEPEGAWAIAN
YAYASAN AS-SYIFA AL-KHOERIYYAH </h1>
                            <!--div class="description">
                            	<p>
	                            	This is a free responsive <strong>"login and register forms"</strong> template made with Bootstrap. 
	                            	Download it on <a href="http://azmind.com" target="_blank"><strong>AZMIND</strong></a>, 
	                            	customize and use it as you like!
                            	</p>
                            </div-->
                        </div>
                    </div>
                    
                    <div class="row">                        	
                        <?php/*<div class="col-sm-9">
                        	
                        	<div class="form-box">
                        		<div class="form-top">
	                        		<div class="form-top-left" style="line-height:0; width:100%;">
	                        			<!--h3 style="color:red;">SISTEM INFORMASI KEPEGAWAIAN</h3><br/-->
	                        			<h3>SISTEM INFORMASI KEPEGAWAIAN</h3><br/>
	                            		<p style="line-height: normal;">Sebuah Sistem Pengelolaan Kepegawaian di Lingkungan Yayasan As Syifa Al Khoeriyyah</p>
										<h4>Persyaratan Pengguna</h4>
										<ol style="line-height: normal;">
											<li>Pegawai Yayasan As Syifa</li>
											<li>Mempunyai NIP</li>
											<li>Mempunyai Email dengan domain @alshifacharity.com</li>
										</ol>
										<h4>KONTAK</h4>
										<div class="col-sm-12">
										<?php
											$posisi = array("KEPALA BAGIAN","WAKIL KEPALA BAGIAN","STAFF ADMINISTRASI KEUANGAN DAN COMPENSATION","STAFF BENEFIT DAN PENGEMBANGAN KOMUNITAS HOBY","STAFF PERFORMANCE APPRAISAL DAN DIKLAT NON-DIK","STAFF RECRUITMENT, ANALYSIS DAN KONSELING PEGAWAI","STAFF ADMIN UMUM, ARSIP DAN LEGALITAS KEPEGAWAIAN");
											$nama = array("Abdurahim Casim	:	0813-2115-8551","Teguh Adiwijaya, MM	:	0812-2337-1212","Sri Susanti	:	0877-2641-7382","Heru Kosasih	:	0853-2421-2110","Eny Nurjanah	:	0821-2624-7464","Elva Siti Romlah	:	0856-5966-7118","Yayan Cahyana, S.Kom.	:	0852-2242-4314");
											for ($i=0;$i<count($posisi);$i++){
											$j = $i+1;
										?>	
											<h5><?=$j.". ".$posisi[$i]?> , <!--/div>
												<div class="col-sm-6"--><?=$nama[$i]?></h5>
										<?}?>
										</div>										
										<!--ol>
											<h5>KEPALA BAGIAN </h5>
											Abdurahim Casim	:	0813-2115-8551
											<h5>WAKABAG URUSAN SDM INVESTASI </h5>
											Teguh Adiwijaya, MM	:	0812-2337-1212
											<h5>STAFF ADMINISTRASI KEUANGAN DAN COMPENSATION </h5>
											Sri Susanti	:	0877-2641-7382
											<h5>STAFF BENEFIT DAN PENGEMBANGAN KOMUNITAS HOBY </h5>
											Heru Kosasih	:	0853-2421-2110
											<h5>STAFF PERFORMANCE APPRAISAL DAN DIKLAT NON-DIK </h5>
											Eny Nurjanah	:	0821-2624-7464
											<h5>STAFF RECRUITMENT, ANALYSIS DAN KONSELING PEGAWAI </h5>
											Elva Siti Romlah	:	0856-5966-7118
											<h5>STAFF ADMINISTRASI UMUM, ARSIP DAN LEGALITAS KEPEGAWAIAN </h5>
											Yayan Cahyana, S.Kom.	:	0852-2242-4314
										</ol-->
										<h4>Email</h4>
										hrd@alshifacharity.com 
	                        		</div>
	                            </div>
                        	</div>
                        	
                        </div>
						*/?>
                        <!--div class="col-sm-1 middle-border"></div>
                        <!--div class="col-sm-1"></div-->
						
						<div class="col-sm-4"></div>
						<div class="col-sm-4">
                        	
                        	<div class="form-box">
	                        	<div class="form-top">
	                        		<div class="form-top-left" style="width:100%">
										<div class="col-sm-4"></div>
										<div class="col-sm-4">
	                        			<!--h3 style="text-align:center">LOGIN</h3-->
										<img src="../php/Logo/20140323082808-logo_hrd.jpg" alt="logo"/>
										</div>
										<div class="col-sm-4"></div>
	                            		<!--p>Enter username and password to log on:</p-->
	                        		</div>
	                        		<!--div class="form-top-right">
	                        			<i class="fa fa-key"></i>
	                        		</div-->
	                            </div>
	                            <div class="form-bottom" style="text-align:center">
				                    <form role="form" action="#" method="post" class="login-form">
				                    	<div class="form-group">
				                    		<label class="sr-only" for="form-username">Username</label>
				                        	<input type="text" name="form-username" placeholder="Username..." class="form-username form-control" id="username">
				                        </div>
				                        <div class="form-group">
				                        	<label class="sr-only" for="form-password">Kata Sandi</label>
				                        	<input type="password" name="form-password" placeholder="Password..." class="form-password form-control" id="password">
				                        </div>
				                        <button type="submit" class="btn"><i class="fa fa-save"></i>LOGIN!</button><br/>
										<small style="line-height:0;"> Silahkan Login menggunakan user dan password akses Internet As-Syifa </small>
				                    </form>
			                    </div>
		                    </div>
	                        
                        </div>
						<div class="col-sm-4"></div>
                    </div>
                    
                </div>
            
            
        </div>

        <!-- Footer ->
        <footer>
        	<div class="container">
        		<div class="row">
        			
        			<div class="col-sm-8 col-sm-offset-2">
        				<div class="footer-border"></div>
        				<p>Made by Anli Zaimi at <a href="http://azmind.com" target="_blank"><strong>AZMIND</strong></a> 
        					having a lot of fun. <i class="fa fa-smile-o"></i></p>
        			</div>
        			
        		</div>
        	</div>
        </footer>

        <!-- Javascript -->
        <script src="assets/js/jquery-1.11.1.min.js"></script>
		<script src="assets/js/jquery.form.js"></script> 
        <script src="assets/js/jquery.validate.min.js"></script>
        <script src="assets/bootstrap/js/bootstrap.min.js"></script>
        <script src="assets/js/jquery.backstretch.min.js"></script>
        <script src="assets/js/scripts.js"></script>
        <script>
		$(function() {
			function clear(){
				$(".btn").prop("disabled",false);
				$(".btn").empty();
				$(".btn").append('<i class="fa fa-save"></i> <strong>LOGIN!</strong>');
			}
			clear();
			function runFormValidation() {
			 // Validation 
				 $(".login-form").validate({
				// Rules for form validation  
				rules : {
				  username : {  
					required : true  
				  },  
				  password : {  
					required : true  
				  }  
				}, 

				submitHandler : function(form) { 
				var username = $("#username").val()
				var password = $("#password").val()
				var url = 'cek.php?form-username='+username+"&form-password="+password;
				$(form).ajaxSubmit({
					url: url,
					type: 'post',				
					beforeSubmit: function() {
					$(".btn").prop("disabled",true); 
					$(".btn").append('<i class="fa fa-gear fa-1x fa-spin">');  
					 }, 
					dataType: 'json',  
					success : function(msg) {
						//alert(url);
						if(msg==true){
							document.location.href = "http://portalhrd.assyifa/hrd/redirect.php?username="+username+"&password="+password+"&kali=1";
						}else{
							clear();
							alert("Username atau password tidak cocok!");
						}
					 },
					error :function(msg){alert(JSON.stringify(msg, null, 2));}
				  });  
				 
				},  

				// Messages for form validation  
				messages : {  
				  username : { 
					required : 'Username Tidak Boleh Kosong'
				  },
				  password : { 
					required : 'Nama Tidak Boleh Kosong'
				  }
				},  

				// Do not change code below
				errorPlacement : function(error, element) {
				  error.insertAfter(element.parent()); 
				}
				 });
			}
			runFormValidation();
			$(".btn").click(function(){
				//alert();
			});
		});
		</script>
        <!--[if lt IE 10]>
            <script src="assets/js/placeholder.js"></script>
        <![endif]-->

    </body>

</html>