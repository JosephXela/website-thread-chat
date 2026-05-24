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
    require_once("dosen.php");
    $objDosen = new dosen();
 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css"> 
	<title>Admin</title>
</head>
<body id="bodyEditDosen">
	<?php
	    if(isset($_GET['id'])) {
	        $npk = $_GET['id'];
	    }

	    $result = $objDosen->cekDosen($npk);
	     if ($row = $result->fetch_assoc()) {
            $npk = $row['npk'];
            $nama = $row['nama'];
            $foto_ext = $row['foto_extension'];
            $path_foto ="fotoDosen/" . $npk . "." . $foto_ext;
            $output_foto = !empty($foto_ext) ? 
        '<img src="' . $path_foto . '" width="100" alt="Foto Dosen">'
        : 
        '<p>Tidak Ada Foto</p>';
        } else {
            die("Data tidak ditemukan.");
        }
    ?>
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
    <div id="editDosen">
		<div id='headerEditDosen'>
			<h1>Edit Lecturer Data</h1>
		</div>
		
		<div id='formEditDosen'>
			<form method="post" enctype="multipart/form-data" action="edit_dosen_proses.php">
				<div id="fotoEditDosen">
                    <label>Current Photo:</label><br>
                    <?php echo $output_foto; ?>
                    <?php if (!empty($data_lama['foto_extention'])): ?>
                    <?php endif; ?>
                </div>
				<div class="group">
					<label>NPK:</label>
					<div class="control">
						<input type="text" name="npk" maxlength="6" value="<?=$npk?>" readonly>
					</div>
				</div>
				<div class="group">
					<label>Nama:</label>
					<div class="control">
						<input type="text" name="nama" value="<?=$nama?>">
					</div>
				</div>
				<div class="group">
					<label>Foto:</label>
					<div class="control">
						<input type="file" name="foto" accept="image/*">
					</div>
				</div>
				<div id="submitEditDosen">
        			<input type="hidden" name="fotoExt" value="<?=$foto_ext?>">
		        	<input type="submit" name="submit" value="Edit Dosen">
				</div>
	   		</form>
		</div>
		<div id="indexEditDosen">
	    	<a href="index_dosen.php">Back to Index</a>
		</div>
	</div>
</body>
</html>