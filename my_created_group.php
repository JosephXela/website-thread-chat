<?php 
    session_start();

    if (!isset($_SESSION['username'])) {
        $domain = $_SERVER['HTTP_HOST'];
        $uri = $_SERVER['REQUEST_URI'];
        $url = "http://" . $domain . $uri;
        header("Location: index.php?urlbalik=$url");
        exit();
    }

    if (isset($_SESSION['admin']) && $_SESSION['admin']) {
        header("Location: home_admin.php");
        exit();
    }

    if (isset($_SESSION['nrp'])) {
        header("Location: home_mahasiswa.php");
        exit(); 
    }

    require_once("group.php");
    require_once("member.php");

    $objgroup  = new group();
    $objmember = new member();

    $perpage = isset($_POST['cbopage']) ? $_POST['cbopage'] : 3;
    $page    = isset($_POST['p']) ? $_POST['p'] : 1;

    /* TOTAL DATA */
    $resultTotal = $objgroup->getGroupsByDosen($_SESSION['username']);
    $totalData   = $resultTotal->num_rows;

    /* DATA PER PAGE */
    $start  = ($page - 1) * $perpage;
    $result = $objgroup->getGroupsByDosen($_SESSION['username'], $start, $perpage);

    if ($result->num_rows > 0) {
        echo '<div id="headerGDosen"><h1>Group List!</h1></div>';
        echo '<div class="desktop-table">';
        echo '<div id="tableGDosen">';
        echo '<table border="1">';
        echo '<tr>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th colspan="2">Aksi</th>
              </tr>';
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
            $idGroup   = $row['idgrup'];
            $nama      = $row['nama'];
            $deskripsi = $row['deskripsi'];

            echo "<tr>
                    <td>$nama</td>
                    <td>$deskripsi</td>
                    <td><a href='detil_group.php?id=$idGroup'>Detil</a></td>
                    <td class='tdDel'>
                        <a href='delete_group_proses.php?id=$idGroup'
                           onclick='return confirm(\"Delete Group?\")'>Del</a>
                    </td>
                  </tr>";
        }
        echo '</table>';
        echo '</div>';
        echo '</div>';
        echo '<div class="mobile-cards">';
        foreach ($rows as $row) {
            $idGroup   = $row['idgrup'];
            $nama      = $row['nama'];
            $deskripsi = $row['deskripsi'];
            $tgl       = date("d/m/Y", strtotime($row['tanggal_pembentukan']));
            echo '
            <div class="student-card">
                <div class="card-header">
                    <div class="student-info">
                        <h3>'.$nama.'</h3>
                        <p class="student-nrp">Created: '.$tgl.'</p>
                    </div>
                </div>

                <div class="card-details">
                    <div class="detail-row">
                        <span class="detail-label">Deskripsi:</span>
                        <span class="detail-value">'.$deskripsi.'</span>
                    </div>
                </div>

                <div class="card-actions">
                    <a href="detil_group.php?id='.$idGroup.'" 
                       class="btn-action btn-edit btn-block">Detil</a>

                    <a href="delete_group_proses.php?id='.$idGroup.'"
                       onclick="return confirm(\'Delete Group?\')" 
                       class="btn-action btn-delete btn-block">Del</a>
                </div>
            </div>';
        }
        echo '</div>';
        echo "<div id='pageGDosen'>";
        echo "<span>Page : </span>";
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
        echo "</div>";
        echo '<div id="perPageGDosen">
                <span>Total per page :</span>
                <select onchange="loadMyGroup(1, this.value)">
                    <option value="3" '.($perpage==3?'selected':'').'>3</option>
                    <option value="4" '.($perpage==4?'selected':'').'>4</option>
                    <option value="5" '.($perpage==5?'selected':'').'>5</option>
                </select>
              </div>';
    } else {
        echo '<div id="headerGDosen"><h1>There are no groups</h1></div>';
    }
?>
