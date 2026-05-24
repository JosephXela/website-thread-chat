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
    $idThread = isset($_POST['idthread']) ? (int)$_POST['idthread'] : 0;

    if($idThread == 0) {
       echo json_encode([
            "status" => "error",
            "message" => "Group tidak valid"
        ]);
        exit();
    }

    require_once("thread.php");
    $objthread = new thread();
    $result = $objthread->cekThread($idThread);

    if($result) {
        $row = $result->fetch_assoc();
        $status = $row['status'];
        if ($status == "Open") {
            $objthread->closeThread($idThread,$username);
            $newStatus = "Close";
        } else {
            $objthread->openThread($idThread,$username);
            $newStatus = "Open";
        }

        echo json_encode([
            "status" => "success",
            "thread_status" => $newStatus,
            "message" => "Berhasil ubah Status"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal Ubah Status"
        ]);
    }
?>