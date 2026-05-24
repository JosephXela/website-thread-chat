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
 ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"/>
    <script type="text/javascript" src="jquery-3.7.1.js"></script>
    <title>Dosen</title>
</head>
<body id="bodyGDosen">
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
              <div class="li-navbar">
                <a href="join_group_dosen.php" class="a-navbar">Join Group</a>
              </div>
            </div>
        </nav>
    </div>
    <div id="GDosen">
        <div id="GDosen_">
            <script type="text/javascript">
                $(document).ready(function() {
                    loadMyGroup(1,3);
                });
                function loadMyGroup(page = 1, perpage = 3) {
                    $.post("my_created_group.php", {
                        username: "<?= $_SESSION['username'] ?>",
                        p: page,
                        cbopage: perpage
                    })
                    .done(function(html) {
                        $("#GDosen_").html(html);
                    });
                }
            </script>
        </div>
        <div id="insertGDosen">
            <a href='insert_group.php'>Insert Group</a><br><br>
        </div>
    </div>
</body>
</html>