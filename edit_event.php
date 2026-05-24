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

	if(isset($_GET['idE'])) {
        $idEvent = $_GET['idE'];
    }
    if(isset($_GET['idG'])) {
        $idGroup = $_GET['idG'];
    }
    $objevent = new event();

    //SQL get event
    $result = $objevent->getEvent($idEvent);

    while ($row = $result->fetch_assoc()) {
        $idGroup = $row["idgrup"];
        $judul = $row["judul"];
        $judulSlug = $row["judul-slug"];
        $tanggal = date("Y-m-d", strtotime($row["tanggal"]));
        $keterangan = $row["keterangan"];
        $jenis = $row["jenis"];
        $ext = $row["poster_extension"];
		$gambar = "poster/$judulSlug.$ext";
    }
    $objmember = new member();
    $objgroup = new group();

	$isDosen     = isset($_SESSION['npk']);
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
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit Event</title>
    <script type="text/javascript" src="jquery-3.7.1.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body id="bodyEditEvent">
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
            </div>
        </nav>
    </div>
	<div id="editEvent">
		<div id='headerEditEvent'>
			<h1>EDIT EVENT</h1>
		</div>
		<div id='formEditEvent'>
			<form method="post" enctype="multipart/form-data" action="edit_event_proses.php">
				<input type="hidden" id="idevent" name="idevent" value="<?= $idEvent ?>">
				<input type="hidden" id="idgrup" name="idgrup" value="<?= $idGroup ?>">
				<div class="group">
					<label>Judul:</label>
					<div class="control">
						<input type="text" name="judul" required value="<?=$judul?>">
					</div>
				</div>
				<div class="group">
					<label>Tangal:</label>
					<div class="control">
						<input type="date" name="tanggal" value="<?=$tanggal?>"><br><br>
					</div>
				</div>
				<div class="group">
					<label>Keterangan:</label>
					<div class="control">
						<textarea name="keterangan" rows="2"><?= $keterangan?></textarea>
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
				<div class="group">
					<label>Poster:</label>
					<div class="control">
						<input type="file" name="poster" accept="image/*">
					</div>
				</div>
				<div class="poster">
                	<img src='<?= $gambar?>' >
				</div>
				<?php if ($isDosen): ?>
				    <div id="submitEditEvent">
				        <input type="submit" name="submit" value="Edit Event">
				    </div>
				<?php endif; ?>
	   		</form>
		</div>
		<div id="indexEditEvent">
	    	<a href="detil_group.php?id=<?=$idGroup?>">Back to Index</a>
		</div>
	</div>
</body>
</html>