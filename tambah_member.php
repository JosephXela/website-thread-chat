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

    require_once("member.php");
    $objmember = new member();

    if(isset($_GET['id'])) {
        $idGroup = $_GET['id'];
    }
    if(isset($_GET['usr'])) {
        $username = $_GET['usr'];
    }

    $tambahMember = $objmember->addMember($idGroup,$username);
    if ($tambahMember) {
        echo "<script>
            alert('Insert Sukses');
            window.location.href='list_member.php?id=$idGroup';
        </script>";
        exit();
    } else {
        echo "<script>
            alert('Insert Gagal');
            window.location.href='list_member.php?id=$idGroup';
        </script>";
    }
 ?>