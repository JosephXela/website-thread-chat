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
    require_once("mahasiswa.php");

    $objMahasiswa = new Mahasiswa();

    $nrp = $_POST['nrp']; 
    $nama = $_POST['nama'];
    $gender = $_POST['gender'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $angkatan = $_POST['angkatan'];
    $foto_extention = $_POST['foto_extention'];

    $ext_to_save = $foto_extention;
    $file_uploaded = false;

    if (isset($_FILES['foto_upload']) && $_FILES['foto_upload']['error'] === UPLOAD_ERR_OK) {
        
        $file_tmp = $_FILES['foto_upload']['tmp_name'];
        $file_name_original = $_FILES['foto_upload']['name'];
        $file_ext = strtolower(pathinfo($file_name_original, PATHINFO_EXTENSION));
        $allowed_ext = array('jpg', 'jpeg', 'png', 'gif');
        
        if (in_array($file_ext, $allowed_ext)) {
            
            if (!empty($foto_extention)) {
                $old_file = "fotoMahasiswa/" . $nrp . "." . $foto_extention;
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }
            
            $target_dir = "fotoMahasiswa/";
            $new_file_name = $nrp . "." . $file_ext;
            $target_file = $target_dir . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $target_file)) {
                $ext_to_save = $file_ext;
                $file_uploaded = true;
            }
        }
    }

    $data_update = [
        'nama' => $nama,
        'gender' => $gender,
        'tanggal_lahir' => $tanggal_lahir,
        'angkatan' => $angkatan,
        'foto_extention' => $ext_to_save
    ];

    if ($objMahasiswa->updateMahasiswa($data_update, $nrp)) {
        echo "<script>
            alert('Edit Sukses');
            window.location.href='index_mahasiswa.php';
        </script>";
        exit();
    } else {
        echo "<script>
            alert('Edit Gagal');
            window.location.href='edit_mahasiswa.php';
        </script>";
    }
?>