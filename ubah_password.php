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
    elseif (!empty($_SESSION['npk'])) {
        $back = "home_dosen.php";
    } 
    elseif (!empty($_SESSION['nrp'])) {
        $back = "home_mahasiswa.php";
    } 
    else {
        $back = "index.php";
    }
 ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User</title>
    <link rel="stylesheet" href="style.css"/>

</head>
<body id="bodyUbahPass">
    <div id="ubahPass">
        <div id="blankSpaceUbahPass">
            <div id='headerBlankSpaceUbahPass'>
                <h1>Welcome!</h1>
            </div>
        </div>
        <div id="formUbahPass">
            <div id='headerUbahPass'>
                <h1>Change Password</h1>
                <p>Please enter your password details.</p>
            </div>
            <form method="post" enctype="multipart/form-data" action="ubah_password_proses.php">
                <div class="controlUbahPass">
                    <input type="password" name="passwordLama" required placeholder="password lama">
                </div>
                <div class="controlUbahPass">
                    <input type="password" name="passwordBaru" required placeholder="password baru">
                </div>
                <div class="controlUbahPass">
                    <input type="password" name="passwordBaruKonfirmasi" required placeholder="konfirmasi password baru">
                </div>
                <div id="submitUbahPass">
                    <input type="submit" name="submit" value="Change Password">
                </div>
                <div id="backFromUbahPass">
                    <a href="<?= $back ?>">Back</a>
                </div>
            </form>
        </div>
     </div>
</body>
</html>