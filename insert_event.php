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
    require_once("event.php");
    if(isset($_GET['id'])) {
        $idGroup = $_GET['id'];
    }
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
	<body id="bodyInsertEvent">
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
		<div id="insertEvent">
			<div id='headerInsertEvent'>
				<h1>Insert Event Data</h1>
			</div>
			<div id='formInsertEvent'>
				<form method="post" enctype="multipart/form-data" action="insert_event_proses.php">
					<input type="hidden" id="idgrup" name="idgrup" value="<?= $idGroup ?>">
					<div class="group">
						<label>Judul:</label>
						<div class="control">
							<input type="text" name="judul" required>
						</div>
					</div>
					<div class="group">
						<label>Tangal:</label>
						<div class="control">
							<input type="date" name="tanggal"><br><br>
						</div>
					</div>
					<div class="group">
						<label>Keterangan:</label>
						<div class="control">
							<textarea name="keterangan" rows="2"></textarea>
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
					<div class="group">
						<label>Poster:</label>
						<div class="control">
							<input type="file" name="poster" accept="image/*">
						</div>
					</div>
					<div id="submitInsertEvent">
			        	<input type="submit" name="submit" value="Insert Event">
					</div>
		   		</form>
			</div>
			<div id="indexDetilGroup">
		    	<a href="detil_group.php?id=<?=$idGroup?>">Back to Index</a>
			</div>
		</div>
	</body>
	</html>