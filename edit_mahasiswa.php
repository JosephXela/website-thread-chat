<?php
    session_start();
    require_once("mahasiswa.php");
    if(!isset($_SESSION['username'])){
        $domain = $_SERVER['HTTP_HOST'];
        $uri = $_SERVER['REQUEST_URI'];
        $url = "http://" . $domain . $uri;
        header("Location: index.php?urlbalik=$url");
        exit();
    }

    if (isset($_SESSION['npk'])) {
        header("Location: home_dosen.php");
        exit();
    }
    if (isset($_SESSION['nrp'])) {
        header("Location: home_mahasiswa.php");
        exit(); 
    }

    if (!isset($_GET['nrp']) || empty($_GET['nrp'])) {
        die("NRP tidak ditemukan.");
    }
    $nrp = $_GET['nrp'];
    $objMasiswa = new Mahasiswa();

    $data_lama = $objMasiswa->getMahasiswaByNRP($nrp);

    if (!$data_lama) {
        die("Data mahasiswa tidak ditemukan.");
    }

    $P_checked = ($data_lama['gender'] == 'Pria') ? 'checked' : '';
    $W_checked = ($data_lama['gender'] == 'Wanita') ? 'checked' : '';

    $ext = $data_lama['foto_extention'];
    $nr = $data_lama['nrp'];
    $ext = $ext;
    $path_foto = "fotoMahasiswa/" . $nrp . "." . $ext;

    $output_foto = !empty($data_lama['foto_extention']) ? 
        '<img src="' . $path_foto . '" width="100" alt="Foto Mahasiswa">'
        : 
        '<p>Tidak Ada Foto</p>';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body id="bodyEditMahasiswa">
    <div>
        <nav class="navbar">
            <div class="hamburger">☰</div>
            <div class="menu">
              <div class="li-navbar">
                <a href="home_admin.php" class="a-navbar">Home</a>
              </div>
              <div class="li-navbar">
                <a href="index_mahasiswa.php" class="a-navbar">Mahasiswa</a>
              </div>
              <div class="li-navbar">
                <a href="index_dosen.php" class="a-navbar">Dosen</a>
              </div>
            </div>
        </nav>  
    </div>
    <div id="editMahasiswa">
        <div id='headerEditMahasiswa'>
			<h1>Edit Student Data</h1>
		</div>
        <div id="formEditMahasiswa">
            <form action="edit_mahasiswa_proses.php" method="POST" enctype="multipart/form-data">

                <div id="fotoEditMahasiswa">
                    <label>Current Photo:</label><br>
                    <?php echo $output_foto; ?>
                    <?php if (!empty($data_lama['foto_extention'])): ?>
                    <?php endif; ?>
                </div>

                <input type="hidden" name="nrp" value="<?php echo $data_lama['nrp']; ?>">
                <input type="hidden" name="foto_extention" value="<?php echo $data_lama['foto_extention']; ?>">

                <div class="group">
                    <label for="nrp_display">NRP:</label>
                    <div class="control">
                        <input type="text" id="nrp_display" maxlength="9" value="<?php echo $data_lama['nrp']; ?>" readonly>
                    </div>
                </div> 

                <div class="group">
                    <label for="nama">Nama:</label>
                    <div class="control">
                        <input type="text" id="nama" name="nama" value="<?php echo $data_lama['nama']; ?>" required>
                    </div>
                </div>

                <div class="group">
                    <label>Gender:</label>
                    <div class="rdbutton"> 
                        <label for="Pria" style="font-weight: normal; margin-right: -10px; width: auto;">Pria</label>
                        <input type="radio" id="Pria" name="gender" value="Pria" <?php echo $P_checked; ?> required>

                        <label for="Wanita" style="font-weight: normal; margin-right: -10px; width: auto;">Wanita</label>
                        <input type="radio" id="Wanita" name="gender" value="Wanita" <?php echo $W_checked; ?>>
                    </div>
                </div>

                <div class="group">
                    <label for="tanggal_lahir">Tanggal Lahir:</label>
                    <div class="control">
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo htmlspecialchars($data_lama['tanggal_lahir']); ?>" required>
                    </div>
                </div>

                <div class="group">
                    <label for="angkatan">Angkatan:</label>
                    <div class="control">
                    <input type="number" id="angkatan" name="angkatan" value="<?php echo htmlspecialchars($data_lama['angkatan']); ?>" required>
                    </div>
                </div>

                <div class="group">
                    <label for="foto_upload">Pilih Foto Baru:</label>
                    <div class="control">
                        <input type="file" id="foto_upload" name="foto_upload">
                    </div>
                </div>

                <div id="submitEditMahasiswa">
                    <button type="submit">Save Changes</button>
                </div>
            </form>
            <br>
        </div>
        <div id="indexEditMahasiswa">
            <a href="index_mahasiswa.php">Back to Index</a>
        </div>
    </div>
</body>
</html>