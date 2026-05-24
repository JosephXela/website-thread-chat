<?php
    session_start();
    if(!isset($_SESSION['username'])){
        $domain = $_SERVER['HTTP_HOST'];
        $uri = $_SERVER['REQUEST_URI'];
        $url = "http://" . $domain . $uri;
        header("Location: index.php?urlbalik=$url");
        exit();
    }
    if (isset($_SESSION['npk'])) {
        header("Location: home_dosen.php");
        exit();
    }
    if (isset($_SESSION['nrp'])) {
        header("Location: home_mahasiswa.php");
        exit(); 
    }
    require_once("dosen.php");
    if(isset($_GET['id'])) {
        $npk = $_GET['id'];
    }
    $objdosen = new dosen();
    $result = $objdosen->cekDosen($npk);
    if ($row = $result->fetch_assoc()) {
        $npk = $row['npk'];
        $nama = $row['nama'];
        $foto_ext = $row['foto_extension'];
        $result = $objdosen->deleteDosen($npk);
        $path = "fotoDosen/".$npk.".".$foto_ext;
        if (file_exists($path)) {
            unlink($path);
        } else {
            die("Data tidak ditemukan.");
        }
        if($result) {
            echo "<script>
                alert('Delete Sukses');
                window.location.href='index_dosen.php';
            </script>";
        } else {
            echo "<script>
                alert('Delete Gagal');
                window.location.href='index_dosen.php';
            </script>";
        }
    }   
?>