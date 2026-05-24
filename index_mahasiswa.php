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

    require_once("mahasiswa.php");
    $objMahasiswa = new Mahasiswa();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> 
    <title>Admin</title>
</head>
<body id="bodyIndexMahasiswa">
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
    <div id="indexMahasiswa">
        <div id="headerIndexMahasiswa">
            <h1>Student List</h1>
        </div>
        <?php
            if (isset($_GET['cbopage'])){
                $perpage = $_GET['cbopage'];
            } else {
                $perpage = 3;
            }

            if (isset($_GET['p'])){
                $page = $_GET['p'];
            } else {
                $page = 1;
            }

            $result = $objMahasiswa->getAllMahasiswa();

            $totalData = $result->num_rows;

            //SQL LIMIT DATA
            $start = ($page - 1) * $perpage;
            $result = $objMahasiswa->selectMahasiswa($start, $perpage);

        ?>
        <div class="desktop-table">
            <?php
                echo "<div id='tableIndexMahasiswa'>";
                echo "<table id='' border='1'>";
                echo "<tr>
                    <th>NRP</th>
                    <th>Nama</th>
                    <th>Gender</th>
                    <th>Tgl. Lahir</th>
                    <th>Angkatan</th>
                    <th>Foto</th>
                    <th colspan='2'>Aksi</th>
                    </tr>";
                
                $rows = [];
                while ($row = $result->fetch_assoc()) {
                    $rows[] = $row;
                    
                    $nrp = $row["nrp"];
                    $nama = $row["nama"];
                    $gender = $row["gender"];
                    $tgl_format = date('d F Y', strtotime($row['tanggal_lahir']));
                    $angkatan = $row["angkatan"];
                    $fotoExt = $row["foto_extention"];
                    $path_foto = "fotoMahasiswa/" . $row['nrp'] . "." . $fotoExt;

                    echo "<tr>";
                    echo "<td>$nrp</td>";
                    echo "<td>$nama</td>";
                    echo "<td>$gender</td>";
                    echo "<td>$tgl_format</td>";
                    echo "<td>$angkatan</td>";
                    echo "<td><img src='$path_foto' width=60; height=75;></td>";
                    echo "<td><a href='edit_mahasiswa.php?nrp=" . $row['nrp'] . "'>Edit</a></td>";
                    echo "<td class='tdDel'><a href='delete_mahasiswa_proses.php?nrp=" . $row['nrp'] . 
                            "' onclick='return confirm(\"Delete Mahasiswa?\")'>Del</a></td>";
                    echo "</tr>";
                
                }
                echo "</table>";
                echo "</div>";
            ?>
        </div>

        <div class="mobile-cards">
            <?php 
                foreach ($rows as $row): 
                    $nrp = $row["nrp"];
                    $nama = $row["nama"];
                    $gender = $row["gender"];
                    $tgl_format = date('d/m/Y', strtotime($row['tanggal_lahir']));
                    $angkatan = $row["angkatan"];
                    $fotoExt = $row["foto_extention"];
                    $path_foto = "fotoMahasiswa/" . $row['nrp'] . "." . $fotoExt;
            ?>
            <div class="student-card">
                <div class="card-header">
                    <div class="student-photo">
                        <img src='<?php echo $path_foto; ?>' alt='<?php echo $nama; ?>'>
                    </div>
                    <div class="student-info">
                        <h3><?php echo $nama; ?></h3>
                        <p class="student-nrp">NRP: <?php echo $nrp; ?></p>
                    </div>
                </div>
                
                <div class="card-details">
                    <div class="detail-row">
                        <span class="detail-label">Gender:</span>
                        <span class="detail-value"><?php echo $gender; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Tgl Lahir:</span>
                        <span class="detail-value"><?php echo $tgl_format; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Angkatan:</span>
                        <span class="detail-value"><?php echo $angkatan; ?></span>
                    </div>
                </div>
                
                <div class="card-actions">
                    <a href='edit_mahasiswa.php?nrp=<?php echo $row['nrp']; ?>' class='btn-action btn-edit btn-block'>Edit</a>
                    <a href='delete_mahasiswa_proses.php?nrp=<?php echo $row['nrp']; ?>' 
                       onclick='return confirm("Delete Mahasiswa?")' class='btn-action btn-delete btn-block'>Hapus</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div id="insertIndexMahasiswa">
            <a href="insert_mahasiswa.php">Insert Data</a>
        </div>

        <?php    
            //tampilkan page
            echo "<div id='pageIndexMahasiswa'>";
            echo "<span>Page : ";
            $jumlahpage = ceil($totalData/$perpage);

            echo "<a href = 'index_mahasiswa.php?p=1&cbopage=$perpage'> First </a>";
            if ($page == 1){
                echo "<a class='disabled'>Prev</a>";
            } else{
                $x = $page - 1;
                echo "<a href = 'index_mahasiswa.php?p=$x&cbopage=$perpage'> Prev </a>";
            }

            for ($i=1; $i <= $jumlahpage; $i++) { 
                echo "<a href = 'index_mahasiswa.php?p=$i&cbopage=$perpage'> $i </a>";
            }

            if ($page == $jumlahpage){
                echo "<a class='disabled'>Next</a>";
            } else{
                $x = $page + 1;
                echo "<a href = 'index_mahasiswa.php?p=$x&cbopage=$perpage'> Next </a>";
            }
            echo "<a href = 'index_mahasiswa.php?p=$jumlahpage&cbopage=$perpage'> Last </a>";
            echo "</div>";
        ?>

        <div id="perPageIndexMahasiswa">
            <form method="get" action="">
                <span>Total per page :
                <select name="cbopage">
                    <option value="3"<?php if ($perpage==3) echo "selected"; ?>>3</option>
                    <option value="4"<?php if ($perpage==4) echo "selected"; ?>>4</option>
                    <option value="5"<?php if ($perpage==5) echo "selected"; ?>>5</option>
                </select>
                <input type="submit" name="submit" value="Process">        
            </form>
        </div>
    </div>
</body>
</html>