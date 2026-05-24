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
    $idthread   = $_POST['idthread'];
	$lastChatId = isset($_POST['lastChatId']) ? (int)$_POST['lastChatId'] : 0;
	$result = $objthread->getNewChats($idthread, $lastChatId);
	while ($row = $result->fetch_assoc()) {
	    $isMe = ($row['username_pembuat'] == $_SESSION['username']) ? "user" : "other";
	    $time = date("H:i", strtotime($row['tanggal_pembuatan']));
	    echo "<div class='message $isMe' data-id='{$row['idchat']}'>
	            <div class='nameUser'>{$row['nama_penulis']}</div>
	            <div class='bubble'>
	                {$row['isi']}
	                <div class='time'>$time</div>
	            </div>
	          </div>";
	}
 ?>