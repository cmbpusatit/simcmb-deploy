<?php
require_once("include/sessionchecker.php");  
require_once("include/sessioninfo.php");  

if (isset($_REQUEST['get_db'])) {
    $_SESSION['G_DATABASE'] = $_REQUEST['get_db'];
    header("location:../erp/main.php");
}

$s_user = $_SESSION['login'];  
$s_nama = $_SESSION['nama'];  
$s_role = $_SESSION['role_id'];    

$G_NAME = $_SESSION['G_NAME'];    
$G_COPYRIGHT = $_SESSION['G_COPYRIGHT'];        
$G_LOGO = $_SESSION['G_LOGO'];    

if ($_SESSION['G_DATABASE'] !== 'cmb_admin2' && $_SESSION['G_DATABASE'] !== 'cmb_admin') {
    $frame_atas = "../erp_91763574/frame_atas.php";
    $frame_main = "../erp_91763574/frame_main.php";
    $frame_footer = "../erp_91763574/frame_footer.php";
} else {
    $frame_atas = "frame_atas.php";
    $frame_main = "frame_main.php";
    $frame_footer = "frame_footer.php";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $G_NAME?> - <?php echo $G_COPYRIGHT?></title>
    <link rel="shortcut icon" href="upload/<?php echo $G_LOGO?>">
    <style>
        .spinner {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1000;
            display: block; /* Tersembunyi awalnya */
        }

        iframe {
            width: 100%;
			height: 100%;
            border: none;
        }

        header, footer {
            width: 100%;
            height: 42px;
            overflow: hidden;
        }

        footer {
            height: 20px;
        }

        main {
            flex-grow: 1;
        }

        .container {
            display: flex;
            flex-direction: column;
			width: 100%;
            height: 97vh;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="spinner" id="spinner">
        <img src="loading.gif" alt="Loading...">
    </div>
    <div class="container">
        <header>
            <iframe src="<?php echo $frame_atas ?>" id="frametop" name="frametop" scrolling="no" noresize="noresize"></iframe>
        </header>
        <main>
            <iframe src="<?php echo $frame_main ?>" id="framemain" name="framemain" scrolling="yes" noresize="noresize"></iframe>
        </main>
        <footer>
            <iframe src="<?php echo $frame_footer ?>" id="framefooter" name="framefooter" scrolling="no" noresize="noresize"></iframe>
        </footer>
    </div>
    <script>
        const iframe = document.getElementById('framemain');
        const spinner = document.getElementById('spinner');

        // Function to handle start and end of loading
        const onLoadStart = () => {
            spinner.style.display = 'block'; // Show spinner
            // console.log('Loading started');
            onLoadEnd()
        };

        const onLoadEnd = () => {
            spinner.style.display = 'none'; // Hide spinner
            // console.log('Loading finished');
        };

        iframe.onload = onLoadStart;

    </script>
</body>
</html>
