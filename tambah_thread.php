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
    
    require_once("member.php");
    require_once("thread.php");
    if(isset($_GET['id'])) {
        $idGroup = $_GET['id'];
    }
    if(isset($_GET['usr'])) {
        $username = $_GET['usr'];
    }
    $objmember = new member();
    $objthread = new thread();

    $isDosen = isset($_SESSION['npk']);
    $isMahasiswa = isset($_SESSION['nrp']);

    $isMember = false;
    if($isMahasiswa || $isDosen) {
        $username = $_SESSION['username'];
        $cekMember = $objmember->cekMember($idGroup,$username);
        if ($cekMember && $cekMember->num_rows > 0) {
            $isMember = true;
        }
    }

    $tambahThread = $objthread->createThread($idGroup,$username);
    if ($tambahThread) {
        echo "<script>
            alert('Insert Sukses');
            window.location.href='list_thread.php?id=$idGroup';
        </script>";
        exit();
    } else {
        echo "<script>
            alert('Insert Gagal');
            window.location.href='list_thread.php?id=$idGroup';
        </script>";
    }
 ?>