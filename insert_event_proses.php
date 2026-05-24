<?php
    session_start();

    require_once("event.php");



    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $idGroup = $_POST['idgrup'];
        $objevent = new event();
        $data = array();
        $data['judul'] = $_POST['judul'];
        $data['judulSlug'] = strtolower(str_replace(" ", "-", $data['judul']));
        $data['tanggal'] = $_POST['tanggal'];
        $data['keterangan'] = $_POST['keterangan'];
        $data['jenis'] = $_POST['jenis'];
        $data['poster'] = $_FILES['poster'];
        $data['ext'] = pathinfo($data['poster']['name'], PATHINFO_EXTENSION);
        
        $cekEvent = $objevent->cekEvent($data['judul']);

        if ($cekEvent->num_rows > 0){
            echo "<script>
            alert('Gagal: Judul event sudah ada sudah ada');
            window.location.href='insert_group.php?id=$idGroup';
        </script>";
            exit();
        }

        $result = $objevent->addEvent($idGroup, $data['judul'] ,$data['judulSlug'], $data['tanggal'], $data['keterangan'], $data['jenis'], $data['ext']);

        if ($result) {
            $dst = "poster/" . $data['judulSlug']."." .$data['ext'];
            move_uploaded_file($data['poster']['tmp_name'], $dst);
            echo "<script>
                alert('Insert Sukses');
                window.location.href='detil_group.php?id=$idGroup';
            </script>";
            exit();
        } else {
            echo "<script>
                alert('Insert Gagal');
                window.location.href='insert_group.php?id=$idGroup';
            </script>";
        }
    }
?>