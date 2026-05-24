<?php
    session_start();
    if(!isset($_SESSION['username'])) {
        echo json_encode([
            "status" => "error",
            "message" => "Akses ditolak"
        ]);
        exit();
    }

    $username = $_SESSION['username'];
    $idGroup = isset($_POST['idGroup']) ? (int)$_POST['idGroup'] : 0;

    if($idGroup == 0) {
       echo json_encode([
            "status" => "error",
            "message" => "Group tidak valid"
        ]);
        exit();
    }

    require_once("member.php");
    $objmember = new member();
    $result = $objmember->removeMember($idGroup,$username);

    if($result) {
         echo json_encode([
            "status" => "success",
            "role" => isset($_SESSION['npk']) ? "dosen" : "mahasiswa",
            "message" => "Berhasil keluar group"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal keluar group"
        ]);
    }
?>