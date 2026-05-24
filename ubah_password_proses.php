<?php
    session_start();
    require_once("akun.php");

    // pastikan user sudah login
    if(!isset($_SESSION['username'])){
        header("Location: index.php");
        exit;
    }

    $con = new mysqli("localhost", "root", "", "fullstack");
    if($con->connect_errno){
        die("Connect Failed: ".$con->connect_error);
    }

    $objakun = new akun();
    $username = $_SESSION['username'];

    if(isset($_POST['submit'])){
        $passwordLama = $_POST['passwordLama'];
        $passwordBaru = $_POST['passwordBaru'];
        $passwordBaruKonfirmasi = $_POST['passwordBaruKonfirmasi'];

        $result = $objakun->selectAkun($username);

        if($row = $result->fetch_assoc()){
            $isCocok = password_verify($passwordLama, $row['password']);
            if($isCocok){
                if($passwordBaru === $passwordBaruKonfirmasi){
                    $hashPasswordBaru = password_hash($passwordBaru, PASSWORD_DEFAULT);
                    $result = $objakun->updateAkunPassword($hashPasswordBaru, $username);
                    if($result){
                        echo "<script>
                            alert('Password Berhasil Diganti');
                            window.location.href='index.php';
                        </script>";
                    }else{
                        echo "<script>
                            alert('Password Gagal Diganti');</script>";
                    }
                }else{
                    echo "<script>
                        alert('Konfirmasi Password Tidak Cocok');</script>";
                }
            }else{
                echo "<script>
                    alert('Password Salah');</script>";
            }
        }else{
            echo "<script>
                alert('Username/Password Salah');</script>";
        }
    }
?>