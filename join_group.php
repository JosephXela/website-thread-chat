<?php
    session_start();
    if(!isset($_SESSION['username'])){
        $domain = $_SERVER['HTTP_HOST'];
        $uri = $_SERVER['REQUEST_URI'];
        $url = "http://" . $domain . $uri;
        header("Location: index.php?urlbalik=$url");
        exit();
    }
    if($_SESSION['admin']){
        header("Location: home_admin.php");
        exit();
    }

    require_once("group.php");
    $objgroup = new group();

    if (isset($_POST['username'])){
        $username = $_POST['username'];
    }
    if (isset($_POST['kode'])){
        $kode = $_POST['kode'];
    }
    $join = $objgroup->joinGroupByCode($kode,$username);
    echo json_encode($join);
?>