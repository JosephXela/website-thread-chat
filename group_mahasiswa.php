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
    if (isset($_SESSION['npk']) && !isset($_SESSION['nrp'])) {
       	header("Location: home_dosen.php");
       	exit();
    }
    require_once("member.php");
 ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"/>
    <script type="text/javascript" src="jquery-3.7.1.js"></script>
    <title>Mahasiswa</title>
</head>
<body id="bodyGMahasiswa">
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
     <div id="GMahasiswa">
        <div id="mahasiswaJoinGroup">
            <script type="text/javascript">
                $(document).ready(function() {
                    loadMyGroup(1,3);
                });

                function loadMyGroup(page = 1, perpage = 3) {
                    $.post("my_group_mahasiswa.php", {
                        username: "<?= $_SESSION['username'] ?>",
                        p: page,
                        cbopage: perpage
                    })
                    .done(function(html) {
                        $("#mahasiswaJoinGroup").html(html);
                    });
                }
            </script>
        </div>
        <div id="mahasiswaJoinGroup_">
            <div id="indexMahasiswaJoinGroup">
                <a href=''>Group List</a><br><br>
            </div>
            <div id="daftarGroupMahasiswaJoinGroup">
                <h2>Other Group List </h2>
                <div id="formCariKodeMahasiswaJoinGroup">
                    <div class="control">
                        <input type="text" id="cariKode" placeholder="masukkan kode">
                    </div>
                    <div class="control">
                        <button id="btnJoin" disabled="true">Join</button>
                    </div>
                </div>
                <div id="hasilCariMahasiswaJoinGroup"></div>
                <script type="text/javascript">
                    $("#indexMahasiswaJoinGroup").click(function(e){
                        e.preventDefault();
                        $("#daftarGroupMahasiswaJoinGroup").toggle();
                        var username = "<?= $_SESSION['username'] ?>";
                        $.post("cari_group.php",{
                            username : username
                        })
                        .done(function(data){
                            $("#tableDataMahasiswaJoinGroup").html(data);
                        });
                    });

                    $("#btnJoin").click(function() {
                        var kode = $("#cariKode").val();
                        var username = "<?= $_SESSION['username'] ?>";
                        if(kode) {
                            if(confirm("Join group dengan kode: " + kode + "?")) {
                                $.post("join_group.php", {
                                    kode: kode,
                                    username : username
                                })
                                .done(function(data){
                                    let data_ = JSON.parse(data);
                                    alert(data_.message);
                                    loadMyGroup(1,3);
                                });
                            }
                        }
                    });

                    $("#cariKode").on("input", function (){
                        var keyword = $(this).val();
                        var username = "<?= $_SESSION['username'] ?>";
                        if (keyword==""){
                            $.post("cari_group.php",{
                                username : username
                            })
                            .done(function(data){
                                $("#tableDataMahasiswaJoinGroup").html(data);
                            });
                        }else{
                            $.post("cari_group.php",{
                                keyword : keyword,
                                username : username
                            })
                            .done(function(data){
                                $("#tableDataMahasiswaJoinGroup").html(data);
                                var rowCount = $("#tableDataMahasiswaJoinGroup table tr").length - 1;
                                if (rowCount === 1) {
                                    $("#btnJoin").removeAttr("disabled");
                                } else {
                                    $("#btnJoin").attr("disabled", true);
                                }
                            });
                        }
                        
                    });
                </script>
                <div id="listHasilTipeMahasiswaJoinGroup">
                    <div id="tableDataMahasiswaJoinGroup"></div>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>