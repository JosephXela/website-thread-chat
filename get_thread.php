<?php 
    session_start();
    date_default_timezone_set("Asia/Jakarta");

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

    $perpage = isset($_POST['cbopage']) ? $_POST['cbopage'] : 3;
    $page    = isset($_POST['p']) ? $_POST['p'] : 1;

    if(isset($_POST['idGroup'])) {
        $idGroup = $_POST['idGroup'];
    }

    require_once("member.php");
    require_once("thread.php");

    $objmember = new member();
    $objthread = new thread();

    $isDosen = isset($_SESSION['npk']);
    $isMahasiswa = isset($_SESSION['nrp']);

    $isMember = false;
    $usernameSession = $_SESSION['username'];

    if($isMahasiswa || $isDosen) {
        $cekMember = $objmember->cekMember($idGroup,$usernameSession);
        if ($cekMember && $cekMember->num_rows > 0) {
            $isMember = true;
        }
    }

    $result = $objthread->getThreads($idGroup);
    $totalData = $result->num_rows;

    $start = ($page - 1) * $perpage;
    $resultLimit = $objthread->getThreads($idGroup, $start, $perpage);

    if ($result->num_rows > 0){
        echo '<div id="headerListThread"><h1>Thread Lists!</h1></div>';
        echo "<div id='tableListThread' class='desktop-table'>";
        echo "<table border='1' class='responsive-table'>";
        echo "<tr>
                <th>Username</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>";
        $rows = [];
        while ($row = $resultLimit->fetch_assoc()) {
            $rows[] = $row;
            $idThread = $row['idthread'];
            $username = $row['username'];
            $tanggal  = date('F j, Y', strtotime($row['tanggal']));
            $status   = $row['status'];
            $bgColor  = ($status === "Open") ? "rgb(40, 146, 215)" : "rgb(221, 4, 38)";
            echo "<tr>";
            echo "<td>$username</td>";
            echo "<td>$tanggal</td>";
            echo "<td class='tdStatus'>
                    <button style='background-color:$bgColor'
                            onclick=\"changeStatus($idThread,'$username',this)\">
                            $status
                    </button>
                  </td>";
            if ($status == "Open") {
                echo "<td><a href='page_chat.php?id=$idThread&idG=$idGroup'>Chat</a></td>";
            } else {
                echo "<td><a class='disabled'>Chat</a></td>";
            }
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
        echo "<div class='mobile-cards'>";
        foreach ($rows as $row) {
            $idThread = $row['idthread'];
            $username = $row['username'];
            $tanggal  = date('F j, Y', strtotime($row['tanggal']));
            $status   = $row['status'];
            $bgColor  = ($status === "Open") ? "rgb(40, 146, 215)" : "rgb(221, 4, 38)";
            echo "<div class='student-card'>";
            echo "  <div class='card-header'>
                        <div class='student-info'>
                            <h3>$username</h3>
                            <p class='student-nrp'>$tanggal</p>
                        </div>
                    </div>";
            echo "  <div class='card-details'>
                        <div class='detail-row'>
                            <span class='detail-label'>Status:</span>
                            <span class='detail-value'>
                                <button style='background-color:$bgColor'
                                        onclick=\"changeStatus($idThread,'$username',this)\">
                                    $status
                                </button>
                            </span>
                        </div>
                    </div>";
            echo "  <div class='card-actions'>";
            if ($status == "Open") {
                echo "<a href='page_chat.php?id=$idThread&idG=$idGroup'
                         class='btn-action btn-edit btn-block'>Chat</a>";
            } else {
                echo "<a class='btn-action btn-block disabled'>Chat</a>";
            }
            echo "  </div>";
            echo "</div>";
        }
        echo "</div>";
        echo "<div id='pageListThread'>";
        echo "<span>Page :</span>";
        $jumlahpage = ceil($totalData/$perpage);
        echo "<a href='#' onclick='loadThread(1,$perpage);return false;'>First</a>";
        if ($page == 1){
            echo "<a class='disabled'>Prev</a>";
        } else {
            echo "<a href='#' onclick='loadThread(".($page-1).",$perpage);return false;'>Prev</a>";
        }
        for ($i = 1; $i <= $jumlahpage; $i++) {
            echo ($i == $page)
                ? "<a class='active'>$i</a>"
                : "<a href='#' onclick='loadThread($i,$perpage);return false;'>$i</a>";
        }
        if ($page == $jumlahpage){
            echo "<a class='disabled'>Next</a>";
        } else {
            echo "<a href='#' onclick='loadThread(".($page+1).",$perpage);return false;'>Next</a>";
        }
        echo "<a href='#' onclick='loadThread($jumlahpage,$perpage);return false;'>Last</a>";
        echo "</div>";
        echo '<div id="perPageListThread">';
        echo '  <span>Total per page :</span>';
        echo '  <select onchange="loadThread(1,this.value)">';
        echo '      <option value="3"'.($perpage==3?' selected':'').'>3</option>';
        echo '      <option value="4"'.($perpage==4?' selected':'').'>4</option>';
        echo '      <option value="5"'.($perpage==5?' selected':'').'>5</option>';
        echo '  </select>';
        echo '</div>';
        echo '<div id="insertListThread">';
        echo '  <a href="tambah_thread.php?id='.$idGroup.'&usr='.$usernameSession.'"
                    onclick="return confirm(\'Tambah Thread?\')">
                    Insert Thread
                </a>';
        echo '</div>';
    } else {
        echo '<div id="headerListThread"><h1>Not Threads Yet!</h1></div>';
        echo '<div id="insertListThread">';
        echo '  <a href="tambah_thread.php?id='.$idGroup.'&usr='.$usernameSession.'"
                    onclick="return confirm(\'Tambah Thread?\')">
                    Insert Thread
                </a>';
        echo '</div>';
    }
?>
