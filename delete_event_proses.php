<?php
    session_start();
    require_once("event.php");
    if(isset($_GET['idE'])) {
            $idEvent = $_GET['idE'];
    }
    if(isset($_GET['idG'])) {
            $idGroup = $_GET['idG'];
    }
    $con = new mysqli("localhost", "root", "", "fullstack");
    if ($con->connect_errno) {
        die("Connect Failed: " . $con->connect_error);
    }

    $objevent = new event();

    //SQL get event
    $result = $objevent->getEvent($idEvent);

    while ($row = $result->fetch_assoc()) {
        $judulSlug = $row["judul-slug"];
        $ext = $row["poster_extension"];
        $gambar = "poster/$judulSlug.$ext";
        $deleteEvent = $objevent->deleteEvent($idEvent);
        if (file_exists($gambar)) {
            unlink($gambar);
        }
        if($result) {
            echo "<script>
                alert('Delete Sukses');
                window.location.href='detil_group.php?id=$idGroup';
            </script>";
        } else {
            echo "<script>
                alert('Delete Gagal');
                window.location.href='detil_group.php?id=$idGroup';
            </script>";
        }
        $con->close();
    }
?>