<?php
require_once("Mahasiswa.php");

if (isset($_GET['nrp'])) {
    $nrp_to_delete = $_GET['nrp'];
    
    $objMahasiswa = new Mahasiswa();
    $data_lama = $objMahasiswa->getMahasiswaByNRP($nrp_to_delete);
    
    if ($data_lama) {
        
        if ($objMahasiswa->deleteMahasiswa($nrp_to_delete)) {
            
            $ext_foto = $data_lama['foto_extention'];
            if (!empty($ext_foto)) {
                $file_path = "fotoMahasiswa/" . $nrp_to_delete . "." . $ext_foto;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
            echo "<script>
                alert('Delete Sukses');
                window.location.href='index_mahasiswa.php';
            </script>";
            exit();
        } else {
             echo "<script>
                alert('Delete Gagal');
                window.location.href='index_mahasiswa.php';
            </script>";
        }
    } else {
        header("location: index_mahasiswa.php");
        exit();
    }
} else {
    header("location: index_mahasiswa.php");
    exit();
}
?>