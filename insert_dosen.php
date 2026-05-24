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
	<title>Admin</title>
    <script type="text/javascript" src="jquery-3.7.1.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body id="bodyInsertDosen">
	<div>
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
            </div>
        </nav>  
    </div>
	<div id="insertDosen">
		<div id='headerInsertDosen'>
			<h1>Insert Lecturer Data</h1>
		</div>
		<div id='formInsertDosen'>
			<form method="post" enctype="multipart/form-data" action="insert_dosen_proses.php">
				<div class="group">
					<label>NPK:</label>
					<div class="control">
						<input type="text" name="npk" required maxlength="6">
					</div>
				</div>
				<div class="group">
					<label>Nama:</label>
					<div class="control">
						<input type="text" name="nama" required>
					</div>
				</div>
				<div class="group">
					<label>Foto:</label>
					<div class="control">
						<input type="file" name="foto" accept="image/*" required>
					</div>
				</div>
				<div id="submitInsertDosen">
		        	<input type="submit" name="submit" value="Insert Lecturer">
				</div>
	   		</form>
		</div>
		<div id="indexInsertDosen">
	    	<a href="index_dosen.php">Back to Index</a>
		</div>
	</div>
</body>
</html>