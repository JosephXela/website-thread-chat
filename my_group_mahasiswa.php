<?php
    session_start();

    if (!isset($_SESSION['username'])) {
        $domain = $_SERVER['HTTP_HOST'];
        $uri = $_SERVER['REQUEST_URI'];
        $url = "http://" . $domain . $uri;
        header("Location: index.php?urlbalik=$url");
        exit();
    }

    if ($_SESSION['admin']) {
        header("Location: home_admin.php");
        exit();
    }

    if (isset($_SESSION['npk'])) {
        header("Location: home_dosen.php");
        exit();
    }

    require_once("group.php");
    require_once("member.php");

    $objgroup  = new group();
    $objmember = new member();

    $perpage = isset($_POST['cbopage']) ? $_POST['cbopage'] : 3;
    $page    = isset($_POST['p']) ? $_POST['p'] : 1;

    /* TOTAL DATA */
    $resultTotal = $objmember->getMembersMahasiswaByUsername($_SESSION['username']);
    $totalData   = $resultTotal->num_rows;

    /* DATA PER PAGE */
    $start  = ($page - 1) * $perpage;
    $result = $objmember->getMembersMahasiswaByUsername($_SESSION['username'], $start, $perpage);

    if ($result->num_rows > 0) {

        echo '<div id="headerMahasiswaJoinGroup"><h1>My Groups!</h1></div>';

        echo '<div class="desktop-table">';
        echo '<div id="tableMahasiswaJoinGroup">';
        echo '<table border="1">';
        echo '<tr>
                <th>Nama Pembuat</th>
                <th>Nama Group</th>
                <th>Deskripsi</th>
                <th>Tanggal Dibuat</th>
                <th>Aksi</th>
              </tr>';
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
            $idGroup        = $row['idgrup'];
            $namaPembuat   = $row['ownerNama'];
            $namaGroup     = $row['groupNama'];
            $deskripsi     = $row['deskripsi'];
            $tglPembentukan = date("F j, Y", strtotime($row['tanggal_pembentukan']));
            echo "<tr>
                    <td>$namaPembuat</td>
                    <td>$namaGroup</td>
                    <td>$deskripsi</td>
                    <td>$tglPembentukan</td>
                    <td><a href='detil_group.php?id=$idGroup'>Detil</a></td>
                  </tr>";
        }
        echo '</table>';
        echo '</div>';
        echo '</div>';
        echo '<div class="mobile-cards">';
        foreach ($rows as $row) {
            $idGroup        = $row['idgrup'];
            $namaPembuat   = $row['ownerNama'];
            $namaGroup     = $row['groupNama'];
            $deskripsi     = $row['deskripsi'];
            $tglPembentukan = date("d/m/Y", strtotime($row['tanggal_pembentukan']));
            echo '
            <div class="student-card">
                <div class="card-header">
                    <div class="student-info">
                        <h3>'.$namaGroup.'</h3>
                        <p class="student-nrp">Owner: '.$namaPembuat.'</p>
                    </div>
                </div>

                <div class="card-details">
                    <div class="detail-row">
                        <span class="detail-label">Deskripsi:</span>
                        <span class="detail-value">'.$deskripsi.'</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Tanggal:</span>
                        <span class="detail-value">'.$tglPembentukan.'</span>
                    </div>
                </div>

                <div class="card-actions">
                    <a href="detil_group.php?id='.$idGroup.'" class="btn-action btn-edit btn-block">Detil
                    </a>
                </div>
            </div>';
        }
        echo '</div>';
        echo '<div id="pageMahasiswaJoinGroup">';
        echo '<span>Page : </span>';
        $jumlahpage = ceil($totalData / $perpage);
        echo "<a href='#' onclick='loadMyGroup(1, $perpage); return false;'>First</a>";
        if ($page == 1) {
            echo "<a class='disabled'>Prev</a>";
        } else {
            $x = $page - 1;
            echo "<a href='#' onclick='loadMyGroup($x, $perpage); return false;'>Prev</a>";
        }
        for ($i = 1; $i <= $jumlahpage; $i++) {
            if ($i == $page) {
                echo "<a class='active'>$i</a>";
            } else {
                echo "<a href='#' onclick='loadMyGroup($i, $perpage); return false;'>$i</a>";
            }
        }
        if ($page == $jumlahpage) {
            echo "<a class='disabled'>Next</a>";
        } else {
            $x = $page + 1;
            echo "<a href='#' onclick='loadMyGroup($x, $perpage); return false;'>Next</a>";
        }
        echo "<a href='#' onclick='loadMyGroup($jumlahpage, $perpage); return false;'>Last</a>";
        echo '</div>';
        echo '<div id="perPageMahasiswaJoinGroup">
                <span>Total per page :</span>
                <select onchange="loadMyGroup(1, this.value)">
                    <option value="3" '.($perpage==3?'selected':'').'>3</option>
                    <option value="4" '.($perpage==4?'selected':'').'>4</option>
                    <option value="5" '.($perpage==5?'selected':'').'>5</option>
                </select>
              </div>';
    } else {
        echo '<div id="headerMahasiswaJoinGroup"><h1>Not Yet in Any Groups!</h1></div>';
    }
?>
