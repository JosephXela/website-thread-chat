<?php
    session_start();
    require_once("group.php");
    if(isset($_GET['id'])) {
            $idGroup = $_GET['id'];
    }
    $con = new mysqli("localhost", "root", "", "fullstack");
    if ($con->connect_errno) {
        die("Connect Failed: " . $con->connect_error);
    }

    $objgroup = new group();

    //SQL get event
    $result = $objgroup->deleteGroup($idGroup);

    if($result) {
        echo "<script>
            alert('Delete Sukses');
            window.location.href='group_dosen.php';
        </script>";
    } else {
        echo "<script>
            alert('Delete Gagal');
            window.location.href='group_dosen.php';
        </script>";
    }
    $con->close();
?>