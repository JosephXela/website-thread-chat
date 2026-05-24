<?php
	session_start();
	
	require_once("group.php");

	$namaBaru = $_POST['nama'];
	$jenisBaru = $_POST['jenis'];
	$idGroup = $_POST['idGroup'];
	
	$objgroup = new group();
	
	$getGroup = $objgroup->getGroupDetail($idGroup);
	while ($row = $getGroup->fetch_assoc()) {
        $namaLama = $row["nama"];
        $jenisLama = $row["jenis"];
    }
    if ($namaBaru!=$namaLama){
		$cekGroup = $objgroup->cekGroup($namaBaru);

		if ($cekGroup->num_rows > 0){
			echo "<script>
				alert('Gagal: Nama group sudah ada sudah ada');
			</script>";
			exit();
		}
    }

	$result =$objgroup->updateGroup($idGroup,$namaBaru,$jenisBaru);

	if($result) {
	    echo "<script>
	    	alert('Edit Sukses');
	    </script>";
	} else {
	    echo "<script>
	    	alert('Edit Gagal');
	    </script>";
	}
?>