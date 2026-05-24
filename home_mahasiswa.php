<?php 
	session_start();
	if(!isset($_SESSION['username'])){
		$domain = $_SERVER['HTTP_HOST'];
		$uri = $_SERVER['REQUEST_URI'];
		$url = "http://" . $domain . $uri;
		header("Location: index.php?urlbalik=$url");
		exit();
	}
	if($_SESSION['admin']){
		header("Location: home_admin.php");
		exit();
	}
    if (isset($_SESSION['npk'])) {
       	header("Location: home_dosen.php");
       	exit();
    }
 ?>
 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
 	<title>Mahasiswa</title>
 </head>
 <body class="bodyHome">
	<div>
        <nav class="navbar">
            <div class="hamburger">☰</div>
            <div class="menu">
              	<div class="li-navbar">
                	<a href="home_mahasiswa.php" class="a-navbar">Home</a>
              	</div>
              	<div class="li-navbar">
	           		<a href="group_mahasiswa.php" class="a-navbar">Group</a>
	        	</div>
            	<div class="li-navbar">
                    <a href="ubah_password.php" class="a-navbar">Change Password</a>
                </div>
            	<div class="li-navbar">
	            	<a href="logout_proses.php" class="a-navbar">Logout</a>
	        	</div>
            </div>
        </nav>
    </div>
 </body>
 </html>