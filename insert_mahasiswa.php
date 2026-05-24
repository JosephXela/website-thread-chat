<?php 
    session_start();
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
 ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="bodyInsertMahasiswa">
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
    <div id="insertMahasiswa">
        <div id='headerInsertMahasiswa'>
			<h1>Insert Student Data</h1>
		</div>
        <div id="formInsertMahasiswa">
            <form action="insert_mahasiswa_proses.php" method="POST" enctype="multipart/form-data">
                <div class="group">
                    <label for="nrp">NRP:</label>
                    <div class="control">
                        <input type="text" id="nrp" name="nrp" maxlength="9" required>
                    </div>
                </div> 

                <div class="group">
                    <label for="nama">Nama:</label>
                    <div class="control">
                        <input type="text" id="nama" name="nama" required>
                    </div>
                </div>

                <div class="group">
                    <label>Gender:</label>
                    <div class="rdbutton"> 
                        <label for="Pria" style="font-weight: normal; margin-right: -10px; width: auto;">Pria</label>
                        <input type="radio" id="Pria" name="gender" value="Pria" required>

                        <label for="Wanita" style="font-weight: normal; margin-right: -10px; width: auto;">Wanita</label>
                        <input type="radio" id="Wanita" name="gender" value="Wanita">
                    </div>
                </div>

                <div class="group">
                    <label for="tanggal_lahir">Tanggal Lahir:</label>
                    <div class="control">
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
                    </div>
                </div>

                <div class="group">
                    <label for="angkatan">Angkatan:</label>
                    <div class="control">
                        <input type="number" id="angkatan" name="angkatan" required>
                    </div>
                </div>

                <div class="group">
                    <label for="foto_upload">Pilih Foto:</label>
                    <div class="control">
                        <input type="file" id="foto_upload" name="foto_upload" accept=".jpg, .jpeg, .png, .gif">
                    </div>
                </div>
                <div id="submitInsertMahasiswa">
                    <button type="submit">Simpan Data</button>
                </div>
            </form>
            <br>
        </div>
        <div id="indexInsertMahasiswa">
            <a href="index_mahasiswa.php">Back to Index</a>
        </div>
    </div>
</body>
</html>