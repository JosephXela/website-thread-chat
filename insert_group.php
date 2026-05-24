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
    if (isset($_SESSION['nrp'])) {
	    header("Location: home_mahasiswa.php");
	    exit();	
   	}
    require_once("group.php");
    
 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dosen</title>
    <script type="text/javascript" src="jquery-3.7.1.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<style>
	textarea{width: 100%;}
</style>
<body id="bodyInsertGroup">
	<div>
        <nav class="navbar">
            <div class="hamburger">☰</div>
            <div class="menu">
              	<div class="li-navbar">
                	<a href="home_dosen.php" class="a-navbar">Home</a>
              	</div>
              	<div class="li-navbar">
	           		<a href="group_dosen.php" class="a-navbar">Group</a>
	        	</div>
            </div>
        </nav>  
    </div>
	<div id="insertGroup">
		<div id='headerInsertGroup'>
			<h1>INSERT GROUP</h1>
		</div>
		<div id='formInsertGroup'>
			<form method="post" enctype="multipart/form-data" action="insert_group_proses.php">
				<div class="group">
					<label>Nama:</label>
					<div class="control">
						<input type="text" name="nama" required>
					</div>
				</div>
				<div class="group">
					<label>Deskripsi:</label>
					<div class="control">
						<textarea name="deskripsi" rows="2"></textarea>
					</div>
				</div>
				<div class="group">
					<label>Jenis:</label>
					<div class="control">
						<select id="jenis" name="jenis">
				            <option value="Privat">Privat</option>
				            <option value="Publik">Publik</option>
				        </select>
					</div>
				</div>
				<div id="submitInsertGroup">
		        	<input type="submit" name="submit" value="Insert Group">
				</div>
	   		</form>
		</div>
		<div id="indexInsertGroup">
	    	<a href="group_dosen.php">Back to Index</a>
		</div>
	</div>
</body>
</html>