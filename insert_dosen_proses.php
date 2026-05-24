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
	require_once("akun.php");

	$con = new mysqli("localhost", "root", "", "fullstack");

	if($con->connect_errno) {
	    die("Connect Failed: ".$con->connect_error);
	}

	$npk = $_POST['npk'];
	$nama = $_POST['nama'];
	$foto = $_FILES['foto'];
	$ext = pathinfo($foto['name'], PATHINFO_EXTENSION);

	$objdosen = new dosen();
	$objakun = new akun();

	$username = "dsn_" . $npk;
	$password = $npk;
    $hash_password = password_hash($password,PASSWORD_DEFAULT);

    $cekDosen = $objdosen->cekDosen($npk);
    $cekAkun = $objakun->cekAkun($username);
    if ($cekDosen->num_rows > 0){
    	echo "<script>
        alert('Gagal: Dosen dengan NPK tersebut sudah ada');
        window.location.href='insert_dosen.php';
    </script>";
    	exit();
    }
    if ($cekAkun->num_rows > 0){
    	echo "<script>
        alert('Gagal: Username akun sudah digunakan');
        window.location.href='insert_dosen.php';
    </script>";
    	exit();
    }

	$result = $objdosen->insertDosen($npk,$nama,$ext);

	if($result) {
		$result =$objakun->insertAkun($username, $hash_password, null, $npk);
	    echo "<script>
	    	alert('Insert Sukses');
	    	window.location.href='index_dosen.php';
	    </script>";
	    $dst = "fotoDosen/$npk.$ext";
        move_uploaded_file($foto['tmp_name'], $dst);
	} else {
		echo "<script>
	    	alert('Insert Gagal');
	    	window.location.href='insert_dosen.php';
	    </script>";
	}

?>