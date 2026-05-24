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

    require_once("group.php");
    $objgroup = new group();

    $keyword  = $_POST['keyword']  ?? null;
    $username = $_POST['username'] ?? null;

    $publicG = $objgroup->searchGroup($username, $keyword);

    if ($publicG->num_rows > 0) {
        echo '<div class="desktop-table">';
        echo '<table border="1" style="margin-top:10px;">';
        echo '<tr>
                <th>Nama Pembuat</th>
                <th>Nama Group</th>
                <th>Deskripsi</th>
              </tr>';
        $rows = [];
        while ($row = $publicG->fetch_assoc()) {
            $rows[] = $row;
            echo '<tr>
                    <td>'.$row['ownerNama'].'</td>
                    <td>'.$row['nama'].'</td>
                    <td>'.$row['deskripsi'].'</td>
                  </tr>';
        }
        echo '</table>';
        echo '</div>';
        echo '<div class="mobile-cards">';
        foreach ($rows as $row) {
            echo '
            <div class="student-card">
                <div class="card-header">
                    <div class="student-info">
                        <h3>'.$row['nama'].'</h3>
                        <p class="student-nrp">Owner: '.$row['ownerNama'].'</p>
                    </div>
                </div>

                <div class="card-details">
                    <div class="detail-row">
                        <span class="detail-label">Deskripsi:</span>
                        <span class="detail-value">'.$row['deskripsi'].'</span>
                    </div>
                </div>
            </div>';
        }
        echo '</div>';
    } else {
        echo '<p>There are no public groups available.</p>';
    }
?>
