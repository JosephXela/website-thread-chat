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

    $objmember = new member();
    $objthread = new thread();

    $isDosen = isset($_SESSION['npk']);
    $isMahasiswa = isset($_SESSION['nrp']);
    $idthread = $_POST['idthread'];
	$message  = $_POST['message'];
    $username = $_SESSION['username'];
	$objthread->sendChat($idthread, $username, $message);
 ?>