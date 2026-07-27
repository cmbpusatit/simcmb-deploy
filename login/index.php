<?php
require_once ('../include/mainconfig.php');
//require_once('../include/version.php');
session_name("jp");
session_start();
$logo = GetValueC("adm_identitas", "logo", "1=1");
$G_COPYRIGHT = GetValueC("adm_identitas", "nama", "1=1");

//$G_NAME	

if (isset($_SESSION['nama'])) {
	//header("Location:../main.php");
	?>
	<script>
		location.href = "../main.php";
	</script>
<?php
}
$G_NAME = "SIM";
?>
<!DOCTYPE html>
<html lang="en">

<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo $G_NAME ?> - <?php echo $G_COPYRIGHT ?></title>

	<!-- CSS -->
	<link rel="stylesheet" href="assets/css/css_login.css">
	<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="assets/css/form-elements.css">
	<link rel="stylesheet" href="assets/css/style.css">
	<!--
		-->

	<!-- Favicon and touch icons -->
	<!--link rel="shortcut icon" href="assets/ico/favicon.png"-->
	<link rel="shortcut icon" href="../upload/<?php echo $logo ?>">
	<!--
		<link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/ico/apple-touch-icon-144-precomposed.png">
		<link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/ico/apple-touch-icon-114-precomposed.png">
		<link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/ico/apple-touch-icon-72-precomposed.png">
		<link rel="apple-touch-icon-precomposed" href="assets/ico/apple-touch-icon-57-precomposed.png">
		-->
	<style>
		body,
		h1,
		h2 {
			color: black;
		}

		input[type="text"],
		input[type="password"],
		textarea,
		textarea.form-control {
			height: 40px;
			/* width: 75%; */
			margin: 0 auto;
			padding: 0 20px;
			vertical-align: middle;
			/* background: #f8f8f8; */
			/* background: transparent;	 */
			/* border: 3px solid #ddd; */
			border: 1px solid rgba(255, 255, 255, .15);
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

		/* .form-bottom form button.btn {
			width: 75%;
		} */
		button.btn {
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

		.form-bottom {
			/* padding: 25px 25px 30px 25px; */
			background: #eee;
			background: rgba(0, 0, 0, .075);
			-moz-border-radius: 0 0 4px 4px;
			-webkit-border-radius: 0 0 4px 4px;
			/* border-radius: 0 0 4px 4px; */
			border-radius: 10px;
			text-align: left;
		}

		/* .form-box {
			margin-top: 70px;
			margin-left: 45px;
		} */
		img.bg {
			/* Set rules to fill background */
			min-height: 100%;
			min-width: 1024px;
			z-index: -5;

			/* Set up proportionate scaling */
			width: 100%;
			/* height: 400px; */

			/* Set up positioning */
			position: fixed;
			top: 0;
			left: 0;
			visibility: visible;
			float: left;
			overflow: hidden;
			object-fit: cover;
		}

		footer {
			position: absolute;
			right: 0;
			bottom: 0;
			left: 0;
			padding: 20px 100px;
			background-color: #ee1b2e;
			height: 75px;
			color: white;
			visibility: visible;
			text-align: left;
		}

		#hide {
			visibility: hidden;
		}

		.modal-content {
			background: transparent;
			border: 0;
			-webkit-box-shadow: none;
			box-shadow: none;
		}

		@media screen and (max-width: 1024px) {

			/* Specific to this particular image */
			img.bg,
			footer {
				left: 50%;
				margin-left: -512px;
				/* 50% */
				visibility: hidden;
			}

			#hide,
			form {
				visibility: visible;
			}

			#log {
				margin-top: 0;
				background-color: transparent;
				background: transparent !important;
			}

			#text {
				color: black;
			}

			input[type="text"],
			input[type="password"],
			textarea,
			textarea.form-control {
				height: 40px;
				margin: 0 auto;
				padding: 0 20px;
				vertical-align: middle;
				background: #f8f8f8;
				/* border: 3px solid #ddd; */
			}
		}
	</style>

	<!--
<link rel="stylesheet" type="text/css" href="assets/css/sweetalert.css"> 
<link rel="stylesheet" type="text/css" href="animate.min.css"> 
<script src="assets/js/sweetalert.min.js"></script>
-->
</head>

<body bgcolor=green class="animated fadeIn">
	<!--style="background: white url('assets/img/bgg.jpg') no-repeat left center;"-->
	<img src="assets/img/sme.jpg" class="bg" />
	<!-- body style="background:#FFFDD0;"> -->

	<!-- Top content -->
	<header id="hide">
		<h1 class="text-right"><span contenteditable="true" class="text-danger" style="font-size: 50px;">ERP</span><span
				class="text-default" style="font-size: 35px;font-weight: bold;">CMB</span></h1>
	</header>
	<div class="top-content">

		<div>
			<div class="container">

				<div class="row">
					<div class="col-sm-8"></div>
					<div class="col-sm-4">
						<div class="form-box" style="text-align: center;">
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-4">

						<div class="form-box">
							<div class="form-top">
							</div>
							<div class="form-bottom" style="text-align:center;background: rgba(0, 0, 0, 0.68);">
								<form role="form" action="../main.php" method="post" class="login-form">
									<div class="form-group">
										<label class="sr-only" for="form-username">Username</label>
										<input type="text" name="form-username" placeholder="Username..."
											class="form-username form-control" id="username">
									</div>
									<div class="form-group">
										<label class="sr-only" for="form-password">Kata Sandi</label>
										<input type="password" name="form-password" placeholder="Password..."
											class="form-password form-control" id="password">
									</div>
									<button type="submit" class="btn"><i class="fa fa-save"></i>LOGIN!</button><br />
									<small style="line-height:0;color:#ddd;"> </small>
								</form>
							</div>
						</div>

					</div>
					<div class="col-sm-4"></div>
				</div>

			</div>


		</div>

		<!-- Footer -->
		<footer>&copy;&nbsp;Copyright <?php echo date("Y") ?> <?php echo $G_COPYRIGHT ?></footer>
		<div class="modal fade" id="myModal">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-body">
						<img src="assets/img/loading.gif" alt="loading" />
						<center style="color:white;">Loading</center>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
			<!-- Javascript -->
			<script src="assets/js/jquery-1.11.1.min.js"></script>
			<script src="assets/js/jquery.form.js"></script>
			<script src="assets/js/jquery.validate.min.js"></script>
			<script src="assets/bootstrap/js/bootstrap.min.js"></script>
			<script src="assets/js/jquery.backstretch.min.js"></script>
			<script src="assets/js/scripts.js"></script>
			<script>
				$(function () {
					function clear() {
						$("#username").val();
						//$("#username").focus();
						$(".btn").prop("disabled", false);
						$(".btn").empty();
						$(".btn").append('<i class="fa fa-save"></i> <strong>LOGIN!</strong>');
					}
					clear();
					function runFormValidation() {
						// Validation 
						$(".login-form").validate({
							// Rules for form validation  
							rules: {
								username: {
									required: true
								},
								password: {
									required: true
								}
							},

							submitHandler: function (form) {
								var username = $("#username").val()
								var password = $("#password").val()
								var url = 'cek.php?username=' + username + "&password=" + password;
								$(form).ajaxSubmit({
									url: url,
									type: 'post',
									beforeSubmit: function () {
										$(".btn").prop("disabled", true);
										$(".btn").append('<i class="fa fa-gear fa-1x fa-spin">');
										$('#myModal').modal({
											backdrop: 'static',
											keyboard: false
										});
									},
									dataType: 'json',
									success: function (msg) {
										$("#myModal").modal("hide");
										//alert(url);
										if (msg == true) {
											document.location.href = "../redirect.php?username=" + username + "&password=" + password + "&kali=1";
											//document.location.href = "../main.php";
										} else if (msg == false) {
											// swal('Mohon maaf!','Username atau password tidak cocok!', 'error');
											alert("Username atau password tidak cocok!");
											clear();
										} else {
											alert("Anda sudah 3 kali salah memasukan username/password,dimohon lapor ke administrator SIM untuk pemulihan akun!");
											clear();
										}
									},
									error: function (msg) {
										// alert(JSON.stringify(msg, null, 2));
										// swal('Mohon maaf!','Anda Tidak Memiliki akses ke sim ini', 'error');
										alert("Anda tidak memiliki akses ke SIM ini!");
										clear();
										$("#myModal").modal("hide");
									}
								});

							},

							// Messages for form validation  
							messages: {
								username: {
									required: 'Username Tidak Boleh Kosong'
								},
								password: {
									required: 'Nama Tidak Boleh Kosong'
								}
							},

							// Do not change code below
							errorPlacement: function (error, element) {
								error.insertAfter(element.parent());
							}
						});
					}
					runFormValidation();
					$(".btn").click(function () {
						//alert();
					});
				});
			</script>
			<!--[if lt IE 10]>
			<script src="assets/js/placeholder.js"></script>
		<![endif]-->

</body>

</html>