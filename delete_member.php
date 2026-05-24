<?php 
	session_start();

    require_once("member.php");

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

   	$objmember = new member();

    if(isset($_GET['id'])) {
        $idGroup = $_GET['id'];
    }
    if(isset($_GET['usr'])) {
        $username = $_GET['usr'];
    }

    $result = $objmember->removeMember($idGroup, $username);
    if ($result) {
        echo "<script>
            alert('Delete Sukses');
            window.location.href='list_member.php?id=$idGroup';
        </script>";
        exit();
    } else {
        echo "<script>
            alert('Delete Gagal');
            window.location.href='list_member.php?id=$idGroup';
        </script>";
    }

 ?>