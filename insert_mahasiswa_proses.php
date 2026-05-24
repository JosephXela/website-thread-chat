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
    require_once("akun.php");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $objMahasiswa = new Mahasiswa();
        $objakun = new akun();

        $data = array();
        $data['nrp'] = $_POST['nrp'];
        $data['nama'] = $_POST['nama'];
        $data['gender'] = $_POST['gender'];
        $data['tanggal_lahir'] = $_POST['tanggal_lahir'];
        $data['angkatan'] = $_POST['angkatan'];
        $data['foto_extention'] = "";

        $nrp = $data['nrp'];
        $username = "mhs_" . $nrp;
        $password = $nrp;
        $hash_password = password_hash($password,PASSWORD_DEFAULT);

        $cekMahasiswa = $objMahasiswa->cekMahasiswa($nrp);
        $cekAkun = $objakun->cekAkun($username);

        if ($cekMahasiswa->num_rows > 0){
            echo "<script>
            alert('Gagal: Mahasiswa dengan NRP tersebut sudah ada');
            window.location.href='insert_mahasiswa.php';
        </script>";
            exit();
        }
        if ($cekAkun->num_rows > 0){
            echo "<script>
            alert('Gagal: Username akun sudah digunakan');
            window.location.href='insert_mahasiswa.php';
        </script>";
            exit();
        }

        $result = $objMahasiswa->insertMahasiswa($data);

        if ($result) {
            $result = $objakun->insertAkun($username, $hash_password, $nrp, null);
            if (isset($_FILES['foto_upload']) && $_FILES['foto_upload']['error'] === UPLOAD_ERR_OK) {
                
                $file_tmp = $_FILES['foto_upload']['tmp_name'];
                $file_name_original = $_FILES['foto_upload']['name'];
                
                $file_ext = strtolower(pathinfo($file_name_original, PATHINFO_EXTENSION));
                $allowed_ext = array('jpg', 'jpeg', 'png', 'gif');
                
                if (in_array($file_ext, $allowed_ext)) {
                    
                    $target_dir = "fotoMahasiswa/";
                    $new_file_name = $nrp . "." . $file_ext;
                    $target_file = $target_dir . $new_file_name;
                    
                    if (move_uploaded_file($file_tmp, $target_file)) {
                        $objMahasiswa->updateMahasiswaPhotoExtension($nrp, $file_ext);
                    }
                }
            }
            echo "<script>
                alert('Insert Sukses');
                window.location.href='index_mahasiswa.php';
            </script>";
            exit();
        } else {
            echo "<script>
                alert('Insert Gagal');
                window.location.href='insert_mahasiswa.php';
            </script>";
        }
    }
?>