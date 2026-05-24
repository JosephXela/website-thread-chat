<?php 
    session_start();
    if(!isset($_SESSION['username'])){
        $domain = $_SERVER['HTTP_HOST'];
        $uri = $_SERVER['REQUEST_URI'];
        $url = "http://" . $domain . $uri;
        echo "<p>Session expired</p>";
        exit();
    }
    if($_SESSION['admin']){
        echo "<p>Session expired</p>";
        exit();
    }

    $perpage = isset($_POST['cbopage']) ? $_POST['cbopage'] : 3;
    $page    = isset($_POST['p']) ? $_POST['p'] : 1;

    if(isset($_POST['idGroup'])) {
        $idGroup = $_POST['idGroup'];
    }

    require_once("member.php");
    $objmember = new member();

    $isDosen = isset($_SESSION['npk']);
    $isMahasiswa = isset($_SESSION['nrp']);

    $isMember = false;
    if($isMahasiswa || $isDosen) {
        $username = $_SESSION['username'];
        $cekMember = $objmember->cekMember($idGroup,$username);
        if ($cekMember && $cekMember->num_rows > 0) {
            $isMember = true;
        }
    }

    $result = $objmember->getMembersByGroup($idGroup);
    $totalData = $result->num_rows;

    $start = ($page - 1) * $perpage;
    $resultLimit = $objmember->getMembersByGroup($idGroup, $start, $perpage);

    if ($result->num_rows > 0){
        echo '<div id="headerListMember"><h1>My Members!</h1></div>';
        echo "<div id='tableListMember' class='desktop-table'>";
        echo "<table border='1' class='responsive-table'>";
        echo "<tr>
                <th>Username</th>
                <th>Nama</th>
                <th>Tipe</th>";
        if (!$isMember && $isDosen) {
            echo "<th>Aksi</th>";
        }
        echo "</tr>";
        $rows = [];
        while ($row = $resultLimit->fetch_assoc()) {
            $rows[] = $row;
            $idGroup  = $row['idgrup'];
            $username = $row['username'];
            $nama     = $row['nama'];
            $tipe     = $row['tipe'];
            echo "<tr>";
            echo "<td>$username</td>";
            echo "<td>$nama</td>";
            echo "<td>$tipe</td>";
            if (!$isMember && $isDosen) {
                echo "<td class='tdDel'>
                        <a href='delete_group_proses.php?id=$idGroup'
                           onclick='return confirm(\"Delete Group?\")'>
                           Del
                        </a>
                      </td>";
            }
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
        echo "<div class='mobile-cards'>";
        foreach ($rows as $row) {
            $idGroup  = $row['idgrup'];
            $username = $row['username'];
            $nama     = $row['nama'];
            $tipe     = $row['tipe'];
            echo "<div class='student-card'>";
            echo "  <div class='card-header'>
                        <div class='student-info'>
                            <h3>$nama</h3>
                            <p class='student-nrp'>$tipe : $username</p>
                        </div>
                    </div>";
            echo "  <div class='card-details'>
                        <div class='detail-row'>
                            <span class='detail-label'>Username:</span>
                            <span class='detail-value'>$username</span>
                        </div>
                        <div class='detail-row'>
                            <span class='detail-label'>Tipe:</span>
                            <span class='detail-value'>$tipe</span>
                        </div>
                    </div>";
            if (!$isMember && $isDosen) {
                echo "<div class='card-actions'>
                        <a href='delete_group_proses.php?id=$idGroup'
                           onclick='return confirm(\"Delete Group?\")'
                           class='btn-action btn-delete btn-block'>
                           Hapus
                        </a>
                      </div>";
            }
            echo "</div>";
        }
        echo "</div>";
        echo "<div id='pageListMember'>";
        echo "<span>Page :</span>";
        $jumlahpage = ceil($totalData/$perpage);
        echo "<a href='#' onclick='loadMember(1,$perpage);return false;'>First</a>";
        if ($page == 1){
            echo "<a class='disabled'>Prev</a>";
        } else {
            $x = $page - 1;
            echo "<a href='#' onclick='loadMember($x,$perpage);return false;'>Prev</a>";
        }
        for ($i = 1; $i <= $jumlahpage; $i++) {
            if ($i == $page) {
                echo "<a class='active'>$i</a>";
            } else {
                echo "<a href='#' onclick='loadMember($i,$perpage);return false;'>$i</a>";
            }
        }
        if ($page == $jumlahpage){
            echo "<a class='disabled'>Next</a>";
        } else {
            $x = $page + 1;
            echo "<a href='#' onclick='loadMember($x,$perpage);return false;'>Next</a>";
        }
        echo "<a href='#' onclick='loadMember($jumlahpage,$perpage);return false;'>Last</a>";
        echo "</div>";
        echo '<div id="perPageListMember">';
        echo '  <span>Total per page :</span>';
        echo '  <select onchange="loadMember(1,this.value)">';
        echo '      <option value="3"'.($perpage==3?' selected':'').'>3</option>';
        echo '      <option value="4"'.($perpage==4?' selected':'').'>4</option>';
        echo '      <option value="5"'.($perpage==5?' selected':'').'>5</option>';
        echo '  </select>';
        echo '</div>';
        if (!$isMember) {
            echo '<div id="insertListMember">';
            echo '  <a href="#">Insert Member</a>';
            echo '</div>';
        }
    } else {
        echo '<div id="headerListMember"><h1>Not Members Yet!</h1></div>';
        if (!$isMember) {
            echo '<div id="insertListMember">';
            echo '  <a href="#">Insert Member</a>';
            echo '</div>';
        }
    }
?>
