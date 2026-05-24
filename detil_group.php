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
    
    require_once("event.php");
    require_once("group.php");
    require_once("member.php");

    $objmember = new member();
    $objgroup = new group();

    if(isset($_GET['id'])) {
        $idGroup = $_GET['id'];
    }

    $isDosen = isset($_SESSION['npk']);
    $isMahasiswa = isset($_SESSION['nrp']);

    $isMember = false;
    $isOwner = false;

    if($isMahasiswa || $isDosen) {
        $username = $_SESSION['username'];
        $cekMember = $objmember->cekMember($idGroup,$username);
        if ($cekMember && $cekMember->num_rows > 0) {
            $isMember = true;
        }
    }
    if ($isDosen) {
        $username = $_SESSION['username'];
        $cekOwner = $objgroup->cekOwner($idGroup, $username);
        if ($cekOwner && $cekOwner->num_rows > 0) {
            $isOwner = true;
        }
    }
    if (($isMahasiswa && !$isMember) || ($isDosen && !$isMember && !$isOwner)) {
        header("Location: home_admin.php");
        exit();
    }
 ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"/>
    <script type="text/javascript" src="jquery-3.7.1.js"></script>
    <title>User</title>
    <style>
</style>
</head>
<body id="bodyDetilGroup">
    <div>
        <nav class="navbar">
            <div class="hamburger">☰</div>
            <div class="menu">
                <div class="li-navbar">
                    <a href="home_mahasiswa.php" class="a-navbar">Home</a>
                </div>
                <div class="li-navbar">
                    <a href="group_mahasiswa.php" class="a-navbar">Group</a>
                </div>
                <div class="li-navbar">
                    <a href="list_member.php?id=<?= $idGroup?>" class="a-navbar">Member</a>
                </div>
                <div class="li-navbar">
                    <a href="list_thread.php?id=<?= $idGroup?>" class="a-navbar">Thread</a>
                </div>
            </div>
        </nav>
    </div>
    <div id="detilGroup">
        <div id="headerDetilGroup">
            <h1>Group Details</h1>
        </div>
        
        <?php
            $objgroup = new group();
            //SQL detil group
            $detilGroup = $objgroup->getGroupDetail($idGroup);

            while ($row = $detilGroup->fetch_assoc()) {
                $idGroup = $row["idgrup"];
                $nama = $row["nama"];
                $deskripsi = $row["deskripsi"];
                $tglPembentukan = date("Y-m-d", strtotime($row["tanggal_pembentukan"]));
                $jenis = $row["jenis"];
                $kode = $row["kode_pendaftaran"];
            }
        ?>
        <div id="editDetilGroup">
            <div id='formEditDetilGroup'>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" id="idgrup" name="idgrup" value="<?= $idGroup ?>">
                    <div class="group">
                        <label>Nama:</label>
                        <div class="control">
                            <input type="text" id="nama" name="nama" value="<?=$nama?>">
                        </div>
                    </div>
                    <div class="group">
                        <label>Deskripsi:</label>
                        <div class="control">
                            <textarea name="deskripsi" rows="2" readonly><?= $deskripsi?></textarea>
                        </div>
                    </div>
                    <div class="group">
                        <label>Tanggal:</label>
                        <div class="control">
                            <input type="text" name="tanggal" value="<?=$tglPembentukan?>" readonly>
                        </div>
                    </div>
                    <div class="group">
                        <label>Jenis:</label>
                        <div class="control">
                            <select id="jenis" name="jenis">
                                <option value="Publik" <?= ($jenis == "Publik") ? "selected" : "" ?>>Publik</option>
                                <option value="Privat" <?= ($jenis == "Privat") ? "selected" : "" ?>>Privat</option>
                            </select>
                        </div>
                    </div>
                    <div>
                    </div>
                    <div class="group">
                        <label>Kode:</label>
                        <div class="control">
                            <input type="text" name="kode" value="<?=$kode?>" readonly>
                        </div>
                    </div>
                    <div id="submitEditDetilGroup">
                        <?php if($isMember): ?>
                        <div id="leave">
                            <button id="btnLeave" onclick="leaveGroup(<?= $idGroup ?>)">Leave Group</button>
                        </div>
                        <?php elseif($isDosen): ?>
                        <input type="button" id="btnsubmit" name="submit" value="Edit Group">
                        <?php endif; ?>
                        <script type="text/javascript">
                            function leaveGroup(idGroup) {
                                if(confirm("Apakah Anda yakin ingin leave group ini?")) {
                                    $.post("leave_group.php", {
                                        idGroup: idGroup
                                    })
                                    .done (function(data){
                                        let data_ = JSON.parse(data);
                                        alert(data_.message);
                                        if (data_.status === "success") {
                                            if (data_.role === "dosen") {
                                                window.location.href = "home_dosen.php";
                                            } else {
                                                window.location.href = "home_mahasiswa.php";
                                            }
                                        }
                                    });
                                }
                            }
                        </script>
                    </div>
                </form>
                <div id="hasilEditDetilGroup"></div>
                <script type="text/javascript">
                    $("#btnsubmit").click(function(){
                        var _nama = $("#nama").val();
                        var _jenis = $("#jenis").val();
                        var _idGroup = $("#idgrup").val();
                        $.post("edit_group_proses.php",{
                            nama: _nama,
                            jenis:_jenis,
                            idGroup: _idGroup
                        })
                        .done(function(data){
                            $("#hasilEditDetilGroup").html(data);
                        });
                    });
                </script>
            </div>
            <div id="indexDetilGroup">
                <?php if ($isMember && $isDosen): ?>
                    <a href="join_group_dosen.php">Back to Index</a>
                <?php elseif ($isMember && $isMahasiswa): ?>
                    <a href="group_mahasiswa.php">Back to Index</a>
                <?php elseif (!$isMember && $isDosen): ?>
                    <a href="group_dosen.php">Back to Index</a>
                <?php endif; ?>
            </div>
        </div>
        <div id="eventDetilGroup">
            <script>
                $(document).ready(function() {
                    loadMyEvent(1,3);
                });

                function loadMyEvent(page = 1, perpage = 3) {
                    $.post("my_event.php", {
                        idGroup : $("#idgrup").val(),
                        p: page,
                        cbopage: perpage
                    })
                    .done(function(html) {
                        $("#eventDetilGroup").html(html);
                    });
                }
            </script>
        </div>
    </div>
</body>
</html>