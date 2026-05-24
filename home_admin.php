<?php 
	session_start();
	if(!isset($_SESSION['username'])){
		$domain = $_SERVER['HTTP_HOST'];
		$uri = $_SERVER['REQUEST_URI'];
		$url = "http://" . $domain . $uri;
		header("Location: index.php?urlbalik=$url");
		exit();
	}
	if (isset($_SESSION['npk'])) {
       	header("Location: home_dosen.php");
       	exit();
    }
    if (isset($_SESSION['nrp'])) {
	    header("Location: home_mahasiswa.php");
	    exit();	
   	}
 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css"/>
	<title>Admin</title>
</head>
<body class="bodyHome">
	<div class="container">
		<nav class="navbar">
			<div class="hamburger">☰</div>
			<div class="menu">
		      <div class="li-navbar">
		        <a href="home_admin.php" class="a-navbar">Home</a>
		      </div>
		      <div class="li-navbar">
		        <a href="index_mahasiswa.php" class="a-navbar">Mahasiswa</a>
		      </div>
		      <div class="li-navbar">
		        <a href="index_dosen.php" class="a-navbar">Dosen</a>
		      </div>
		      <div class="li-navbar">
		        <a href="logout_proses.php" class="a-navbar">Logout</a>
		      </div>
		    </div>
		</nav>	
	</div>
</body>
</html>