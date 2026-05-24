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
    require_once("group.php");
    require_once("member.php");
 ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"/>
    <script type="text/javascript" src="jquery-3.7.1.js"></script>
    <link rel="stylesheet" href="style.css">
    <title>Dosen</title>
</head>
<body id="bodyDosenJoinGroup">
    <div>
        <nav class="navbar">
            <div class="hamburger">☰</div>
            <div class="menu">
              <div class="li-navbar">
                <a href="home_dosen.php" class="a-navbar">Home</a>
              </div>
              <div class="li-navbar">
                <a href="group_dosen.php" class="a-navbar">Group</a>
              </div>
            </div>
        </nav>
    </div>
    <div id="dosenJoinGroup">
        <script type="text/javascript">
            $(document).ready(function() {
                loadMyGroup(1,3);
            });
            function loadMyGroup(page = 1, perpage = 3) {
                $.post("my_group_dosen.php", {
                    username: "<?= $_SESSION['username'] ?>",
                    p: page,
                    cbopage: perpage
                })
                .done(function(html) {
                    $("#dosenJoinGroup").html(html);
                });
            }
        </script>
    </div>
    <div id="dosenJoinGroup_">
        <div id="indexDosenJoinGroup">
            <a href=''>Group List</a><br><br>
        </div>
        <div id="daftarGroupDosenJoinGroup">
            <h2>Other Group List </h2>
            <div id="formCariKodeDosenJoinGroup">
                <div class="control">
                    <input type="text" id="cariKode" placeholder="masukkan kode">
                </div>
                <div class="control">
                    <button id="btnJoin" disabled="true">Join</button>
                </div>
            </div>
            <div id="hasilCariDosenJoinGroup"></div>
            <script type="text/javascript">
                $("#indexDosenJoinGroup").click(function(e){
                    e.preventDefault();
                    $("#daftarGroupDosenJoinGroup").toggle();
                    var username = "<?= $_SESSION['username'] ?>";
                    $.post("cari_group.php",{
                        username : username
                    })
                    .done(function(data){
                        $("#tableDataDosenJoinGroup").html(data);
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
                                var data_ = JSON.parse(data);
                                alert(data_.message);
                                loadMyGroup(1,3);
                            }).fail(function() {
                                alert("Error saat join group");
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
                            $("#tableDataDosenJoinGroup").html(data);
                        });
                    }else{
                        $.post("cari_group.php",{
                            keyword : keyword,
                            username : username
                        })
                        .done(function(data){
                            $("#tableDataDosenJoinGroup").html(data);
                            var rowCount = $("#tableDataDosenJoinGroup table tr").length - 1;
                            if (rowCount === 1) {
                                $("#btnJoin").removeAttr("disabled");
                            } else {
                                $("#btnJoin").attr("disabled", true);
                            }
                        });
                    }
                    
                });
            </script>
            <div id="listHasilTipeDosenJoinGroup">
                <div id="tableDataDosenJoinGroup"></div>
            </div>
        </div>
    </div>
</body>
</html>