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
    require_once("group.php");

    if(isset($_GET['id'])) {
        $idGroup = $_GET['id'];
    }
    $objmember = new member();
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
        header("Location: home_dosen.php");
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
    <div id="listMember">
        <div id="listMember_">
            <script>
                $(document).ready(function() {
                    loadMember(1,3);
                    $("#daftarAkun").hide();
                    $("#formPilihTipeDanKey").hide();
                });

                function loadMember(page = 1, perpage = 3) {
                    $.post("get_member.php", {
                        idGroup : <?= $idGroup ?>,
                        p: page,
                        cbopage: perpage
                    })
                    .done(function(html) {
                        $("#listMember_").html(html);
                    });
                }
            </script>
        </div>
        <div id="daftarAkun">
            <h2>Tambah Member</h2>
            <div id="formPilihTipeDanKey">
                <select id="pilihTipe">
                    <option value="">-- Pilih Tipe --</option>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="dosen">Dosen</option>
                </select>
                <input type="text" id="keyword" name="keyword">
            </div>
            <div id="listHasilTipe">
                <div id="tableData_"></div>
            </div>
        </div>
        <script type="text/javascript">
            let status = false;
            $(document).on("click", "#insertListMember a", function(e){
                e.preventDefault();
                if (!status) {
                    $("#daftarAkun").show();
                    $("#formPilihTipeDanKey").show();
                    status = true;
                } else {
                    $("#daftarAkun").hide();
                    $("#formPilihTipeDanKey").hide();
                    status = false;
                }
            });
            $("#pilihTipe").change(function(){
                var tipe = $(this).val();
                var idGroup = <?= $idGroup ?>;
                $.post("list_member_proses.php",{
                    tipe : tipe,
                    idGroup : idGroup
                })
                .done(function(data){
                    $("#tableData_").html(data);
                });
            });
            $("#keyword").on("input", function (){
                var keyword = $(this).val();
                var tipe = $("#pilihTipe").val();
                var idGroup = <?= $idGroup ?>;
                $.post("list_member_proses.php",{
                    keyword : keyword,
                    tipe : tipe,
                    idGroup : idGroup
                })
                .done(function(data){
                    $("#tableData_").html(data);
                });
            })
        </script>
    </div>
</body>
</html>