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
    require_once("dosen.php");
 ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"/>
    <title>Admin</title>
</head>
<body id="bodyIndexDosen">
    <div class="container">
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
    <div id="indexDosen">
        <div id="headerIndexDosen">
            <h1>Lecturer List</h1>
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

            $objdosen = new dosen();

            //SQL JUMLAH DATA
            $result = $objdosen->selectDosen();

            $totalData = $result->num_rows;

            //SQL LIMIT DATA
            $start = ($page - 1) * $perpage;
            $result = $objdosen->selectDosen($start, $perpage);
        ?>
        <div class="desktop-table">
            <?php
                echo "<div id='tableIndexDosen'>";
                echo "<table border='1'>";
                echo "<tr>
                    <th>NPK</th>
                    <th id='nama'>Nama</th>
                    <th>Foto</th>
                    <th colspan='2'>Aksi</th>
                    </tr>";

                $rows = [];
                while ($row = $result->fetch_assoc()) {
                    $rows[] = $row;
                    
                    $npk = $row["npk"];
                    $nama = $row["nama"];
                    $fotoExt = $row["foto_extension"];
                    $foto = "fotoDosen/$npk.$fotoExt";

                    echo "<tr>";
                    echo "<td>$npk</td>";
                    echo "<td>$nama</td>";
                    echo "<td><img src='$foto' width=60; height=75></td>";
                    echo "<td><a class='btn-action btn-edit' href='edit_dosen.php?id=$npk'>Edit</a></td>";
                    echo "<td class='tdDel'><a class='btn-action btn-delete' href='delete_dosen_proses.php?id=$npk' onclick='return confirm(\"Delete Dosen?\")'>Del</a></td>";
                    echo "</tr>";
                }
                echo "</table>";
                echo "</div>";
            ?>
        </div>

        <div class="mobile-cards">
            <?php 
                foreach ($rows as $row): 
                    $npk = $row["npk"];
                    $nama = $row["nama"];
                    $fotoExt = $row["foto_extension"];
                    $foto = "fotoDosen/$npk.$fotoExt";
            ?>
            <div class="student-card">
                <div class="card-header">
                    <div class="student-photo">
                        <img src='<?php echo $foto; ?>' alt='<?php echo $nama; ?>'>
                    </div>
                    <div class="student-info">
                        <h3><?php echo $nama; ?></h3>
                        <p class="student-nrp">NPK: <?php echo $npk; ?></p>
                    </div>
                </div>
                
                <div class="card-details">
                    <div class="detail-row">
                        <span class="detail-label">NPK:</span>
                        <span class="detail-value"><?php echo $npk; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Nama:</span>
                        <span class="detail-value"><?php echo $nama; ?></span>
                    </div>
                </div>
                
                <div class="card-actions">
                    <a href='edit_dosen.php?id=<?php echo $row['npk']; ?>' class='btn-action btn-edit btn-block'>Edit</a>
                    <a href='delete_dosen_proses.php?id=<?php echo $row['npk']; ?>' 
                       onclick='return confirm("Delete Dosen?")' class='btn-action btn-delete btn-block'>Hapus</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div id="insertIndexDosen">
            <a href='insert_dosen.php'>Insert Data</a><br><br>
        </div>
        <?php    
            //tampilkan page
            echo "<div id='pageIndexDosen'>";
            echo "<span>Page : ";
            $jumlahpage = ceil($totalData/$perpage);

            echo "<a href = 'index_dosen.php?p=1&cbopage=$perpage'> First </a>";
            if ($page == 1){
                echo "<a class='disabled'>Prev</a>";
            } else{
                $x = $page - 1;
                echo "<a href = 'index_dosen.php?p=$x&cbopage=$perpage'> Prev </a>";
            }

            for ($i=1; $i <= $jumlahpage; $i++) { 
                echo "<a href = 'index_dosen.php?p=$i&cbopage=$perpage'> $i </a>";
            }

            if ($page == $jumlahpage){
                echo "<a class='disabled'>Next</a>";
            } else{
                $x = $page + 1;
                echo "<a href = 'index_dosen.php?p=$x&cbopage=$perpage'> Next </a>";
            }
            echo "<a href = 'index_dosen.php?p=$jumlahpage&cbopage=$perpage'> Last </a>";
            echo "</div>";
        ?>
        <div id="perPageIndexDosen">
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