<?php
	session_start();
	require_once("event.php");

	$con = new mysqli("localhost", "root", "", "fullstack");

	if($con->connect_errno) {
	    die("Connect Failed: ".$con->connect_error);
	}
    $objevent = new event();

    $idGroup = $_POST['idgrup'];
	$idEvent = $_POST['idevent'];

	$getEvent = $objevent->getEvent($idEvent);

	while ($row = $getEvent->fetch_assoc()) {
        $judulLama = $row["judul"];
        $judulSlugLama = $row['judul-slug'];
        $extLama = $row['poster_extension'];
    }

	
    $data = array();
    $data['judul'] = $_POST['judul'];

    if ($data['judul']!=$judulLama){
		$cekEvent = $objevent->cekEvent($data['judul']);
		if ($cekEvent->num_rows > 0){
	        echo "<script>
	        alert('Gagal: Judul event sudah ada sudah ada');
	       	window.location.href='edit_event.php?idE=$idEvent&idG=$idGroup';
	    </script>";
	        exit();
	    }
    }
    
    $data['judulSlug'] = strtolower(str_replace(" ", "-", $data['judul']));
    $data['tanggal'] = $_POST['tanggal'];
    $data['keterangan'] = $_POST['keterangan'];
    $data['jenis'] = $_POST['jenis'];
    if (!empty($_FILES['poster']['name'])){
		$data['poster'] = $_FILES['poster'];
		$data['ext'] = pathinfo($data['poster']['name'], PATHINFO_EXTENSION);
		$dst_lama = "poster/$judulSlugLama.$extLama";
	    $dst_baru = "poster/".$data['judulSlug'].".".$data['ext'];
		if (file_exists($dst_lama)){
	    	unlink($dst_lama);
	    	move_uploaded_file($data['poster']['tmp_name'], $dst_baru);
	    }
	}else{
		$data['ext'] = null;
	}
	
    $result = $objevent->editEvent($idEvent, $idGroup, $data['judul'] ,$data['judulSlug'], $data['tanggal'], $data['keterangan'], $data['jenis'], $data['ext']);

	if($result) {
	    echo "<script>
	    	alert('Edit Sukses');
	    	window.location.href='detil_group.php?id=$idGroup';
	    </script>";
	} else {
	    echo "<script>
	    	alert('Edit Gagal');
	    	window.location.href='edit_event.php?idE=$idEvent&idG=$idGroup';
	    </script>";
	}

	$con->close();
?>