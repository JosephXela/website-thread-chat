<?php
    session_start();

    require_once("group.php");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $objgroup = new group();
        date_default_timezone_set('Asia/Jakarta');
        $data = array();
        $data['username_pembuat'] = $_SESSION['username'];
        $data['nama'] = $_POST['nama'];
        $data['deskripsi'] = $_POST['deskripsi'];
        $data['tanggal_pembentukan'] = date("Y-m-d H:i:s");
        $data['jenis'] = $_POST['jenis'];
        $data['kode_pendaftaran'] = $objgroup->generateRegistrationCode();
        
        $cekGroup = $objgroup->cekGroup($data['nama']);

        if ($cekGroup->num_rows > 0){
            echo "<script>
            alert('Gagal: Nama group sudah ada sudah ada');
            window.location.href='insert_group.php';
        </script>";
            exit();
        }

        $result = $objgroup->createGroup($data['username_pembuat'] ,$data['nama'], $data['deskripsi'], $data['tanggal_pembentukan'], $data['jenis'], $data['kode_pendaftaran']);

        if ($result) {
            echo "<script>
                alert('Insert Sukses');
                window.location.href='group_dosen.php';
            </script>";
            exit();
        } else {
            echo "<script>
                alert('Insert Gagal');
                window.location.href='group_dosen.php';
            </script>";
        }
    }
?>