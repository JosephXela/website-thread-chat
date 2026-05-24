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
        $idGroup = $_GET['id'];
    }
    $objmember = new member();
    $objthread = new thread();
    $objgroup = new group();

    $isDosen = isset($_SESSION['npk']);
    $isMahasiswa = isset($_SESSION['nrp']);

    $isMember = false;
    $isOwner = false;

    if($isMahasiswa || $isDosen) {
        $username = $_SESSION['username'];
        $cekMember = $objmember->cekMember($idGroup,$username);
        if ($cekMember && $cekMember->num_rows > 0) {
            $isMember = true;
        }
    }
    if ($isDosen) {
        $username = $_SESSION['username'];
        $cekOwner = $objgroup->cekOwner($idGroup, $username);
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
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"/>
    <script type="text/javascript" src="jquery-3.7.1.js"></script>
    <title>User</title>
</head>
<body id="bodyListMember">
    <div>
        <nav class="navbar">
            <div class="hamburger">☰</div>
            <div class="menu">
              <div class="li-navbar">
                <a href="home_mahasiswa.php" class="a-navbar">Home</a>
              </div>
              <div class="li-navbar">
                <a href="group_mahasiswa.php" class="a-navbar">Group</a>
              </div>
            </div>
        </nav>  
    </div>
    <div id="listThread">
        <div id="formPilihTipeDanKey">
            <select id="pilihTipe">
                <option value="">-- Pilih Thread --</option>
                <option value="tGroup">Thread Group</option>
                <option value="tSaya">Thread Saya</option>
            </select>
            <input type="text" id="keyword" name="keyword">
        </div>
        <div id="listThread_">
            <script type="text/javascript">
                $(document).ready(function() {
                    loadThread(1,3);
                });
                function loadThread(page = 1, perpage = 3) {
                    $.post("get_thread.php", {
                        idGroup : <?= $idGroup ?>,
                        p: page,
                        cbopage: perpage
                    })
                    .done(function(html) {
                        $("#listThread_").html(html);
                        formFillter();
                    });
                }
                function formFillter(){
                    let totalRow = $("#listThread_ table tr").length - 1;
                    if (totalRow >= 0) {
                        $("#formPilihTipeDanKey").show();
                    } else {
                        $("#formPilihTipeDanKey").hide();
                    }
                }
                function changeStatus(idthread,username,btn) {
                    if(username == '<?= $username ?>'){
                        if(confirm("Ubah status thread?")) {
                            $.post("update_status.php", {
                                idthread: idthread
                            })
                            .done(function(html) {
                                let data = JSON.parse(html);
                                alert(data.message);
                                let row = btn.closest("tr");
                                let chat = row.querySelector("a");
                                if (data.status === "success") {
                                    btn.innerText = data.thread_status;
                                    if (data.thread_status === "Open") {
                                        btn.style.backgroundColor = "rgb(40, 146, 215)";
                                        chat.classList.remove("disabled");
                                        chat.href = "page_chat.php?id=" + idthread;
                                    } else {
                                        btn.style.backgroundColor = "rgb(221, 4, 38)";
                                        chat.classList.add("disabled");
                                        chat.removeAttribute("href");
                                    }
                                }
                            });
                        }
                    }else{
                        alert("Tidak ada akses mengubah status");
                    }
                }
                $(document).on("change", "#pilihTipe", function (){
                    var tipe = $(this).val();
                    var idGroup = <?= $idGroup ?>;
                    $.post("list_thread_proses.php",{
                        tipe : tipe,
                        idGroup : idGroup
                    })
                    .done(function(data){
                        $("#listThread_").html(data);
                    });
                });
                $(document).on("input", "#keyword", function (){
                    var keyword = $(this).val();
                    var idGroup = <?= $idGroup ?>;
                    var p = 1;
                    var perpage = 3;
                    $.post("list_thread_proses.php",{
                        keyword : keyword,
                        idGroup : idGroup,
                        p: p,
                        cbopage: perpage
                    })
                    .done(function(html) {
                        $("#listThread_").html(html);
                    });
                })
            </script>
        </div>
    </div>
</body>
</html>