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
	$npk = $_POST['npk'];
	$nama = $_POST['nama'];
	$ext = $_POST['fotoExt'];
	$dst = "fotoDosen/$npk.$ext";
	if (!empty($_FILES['foto']['name'])){
		$foto = $_FILES['foto'];
		$ext_baru = pathinfo($foto['name'], PATHINFO_EXTENSION);
		$dst_baru = "fotoDosen/$npk.$ext_baru";
		if (file_exists($dst)){
	    	unlink($dst);
        	move_uploaded_file($foto['tmp_name'], $dst_baru);
	    }
	    $ext = $ext_baru;
	}
	$objdosen = new dosen();
	$result =$objdosen->updateDosen($npk,$nama,$ext);
	if($result) {
	    echo "<script>
	    	alert('Edit Sukses');
	    	window.location.href='index_dosen.php';
	    </script>";
	} else {
	    echo "<script>
	    	alert('Edit Gagal');
	    	window.location.href='edit_dosen.php';
	    </script>";
	}
?>