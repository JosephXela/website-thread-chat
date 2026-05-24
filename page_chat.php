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
    require_once("group.php");

    if(isset($_GET['id'])) {
        $idThread = $_GET['id'];
    }
    if(isset($_GET['idG'])) {
        $idG = $_GET['idG'];
    }
    $objmember = new member();
    $objthread = new thread();
    $objgroup = new group();

    $isDosen = isset($_SESSION['npk']);
    $isMahasiswa = isset($_SESSION['nrp']);
    $username = $_SESSION['username'];
    $isMember = false;

    $isOwner = false;

    if($isMahasiswa || $isDosen) {
        $username = $_SESSION['username'];
        $cekMember = $objmember->cekMember($idG,$username);
        if ($cekMember && $cekMember->num_rows > 0) {
            $isMember = true;
        }
    }
    if ($isDosen) {
        $username = $_SESSION['username'];
        $cekOwner = $objgroup->cekOwner($idG, $username);
        if ($cekOwner && $cekOwner->num_rows > 0) {
            $isOwner = true;
        }
    }
    if (($isMahasiswa && !$isMember) || ($isDosen && !$isMember && !$isOwner)) {
        header("Location: home_admin.php");
        exit();
    }

 ?>
 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<link rel="stylesheet" href="style.css"/>
    <script type="text/javascript" src="jquery-3.7.1.js"></script>
 	<title>User</title>
 </head>
 <body id="bodyPageChat">
 	<div id="pageChat">
	    <div class="chatHeader"><h1>Thread Chat</h1></div>
	    <div id="formPageChat">
	    	<div class="chatMessages" id="chatBox">
		    </div>
		     <div class="chatInput">
		     	<div><input type="text" id="chatText" placeholder="Write Message!"></div>
		     	<div><button onclick="sendMessage()">Send</button></div>
		    </div>
	    </div>
	    <div id="indexDetilGroup">
        	<a href="list_thread.php?id=<?= $idG ?>">Back to Index</a>
      	</div>
 	</div>
 	<script type="text/javascript">
 		let lastChatId=0;
 		function sendMessage(){
            var message = $("#chatText").val();
            if (message!=""){
            	$.post("chat_proses.php", {
	                idthread : <?= $idThread ?>,
	                message : message,
	            })
	            .done(function(html) {
	                $("#chatText").val("");
	            });
            }else{
				return;            	
            }
 		}
 		function loadChat(){
 			let chatBox = $(".chatMessages")[0];
    		let atBottom = chatBox.scrollHeight - chatBox.scrollTop - chatBox.clientHeight < 20;
 			$.post("chat_load.php", {
		        idthread : <?= $idThread ?>,
		        lastChatId: lastChatId
		    })
		    .done(function(html) {
		        $(".chatMessages").append(html);
		         $(".chatMessages .message").each(function () {
                let id = $(this).data("id");
	                if (id > lastChatId) lastChatId = id;
	            });
	            if (atBottom) {
	                chatBox.scrollTop = chatBox.scrollHeight;
	            }
		    });
 		}
 		setInterval(loadChat, 2000);
 		loadChat();
 	</script>
 </body>
 </html>