<?php 
	session_start();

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
	$idGroup = $_POST['idGroup'] ?? 0;

	require_once("event.php");
	require_once("group.php");
	require_once("member.php");

	$objevent  = new event();
	$objgroup  = new group();
	$objmember = new member();

	$isDosen     = isset($_SESSION['npk']);
	$isMahasiswa = isset($_SESSION['nrp']);
	$isMember    = false;

	if ($isMahasiswa || $isDosen) {
	    $username = $_SESSION['username'];
	    $cekMember = $objmember->cekMember($idGroup, $username);
	    if ($cekMember && $cekMember->num_rows > 0) {
	        $isMember = true;
	    }
	}

	/* TOTAL DATA */
	$resultTotal = $objevent->getEventsByGroup($idGroup);
	$totalData   = $resultTotal->num_rows;

	/* DATA PER PAGE */
	$start  = ($page - 1) * $perpage;
	$result = $objevent->getEventsByGroup($idGroup, $start, $perpage);

	if ($result->num_rows > 0) {

	    echo '<div id="headerEventDetilGroup"><h2>My Events!</h2></div>';

	    echo '<div class="desktop-table">';
	    echo '<div id="tableEventDetilGroup">';
	    echo '<table border="1">';
	    echo '<tr>
	            <th>Judul</th>
	            <th>Tanggal</th>
	            <th>Keterangan</th>
	            <th>Jenis</th>
	            <th colspan="2">Aksi</th>
	          </tr>';
	    $rows = [];
	    while ($row = $result->fetch_assoc()) {
	        $rows[] = $row;
	        $idEvent    = $row['idevent'];
	        $judul      = $row['judul'];
	        $tanggal    = date("F j, Y", strtotime($row['tanggal']));
	        $keterangan = $row['keterangan'];
	        $jenis      = $row['jenis'];
	        echo "<tr>
	                <td>$judul</td>
	                <td>$tanggal</td>
	                <td>$keterangan</td>
	                <td>$jenis</td>";
	        if ($isDosen) {
		        echo "<td>
		                <a href='edit_event.php?idE=$idEvent&idG=$idGroup'>Edit</a>
		              </td>";
		        echo "<td class='tdDel'>
		                <a href='delete_event_proses.php?idE=$idEvent&idG=$idGroup'
		                   onclick='return confirm(\"Delete Event?\")'>Del</a>
		              </td>";
		    } else {
		        echo "<td colspan='2'>
		                <a href='edit_event.php?idE=$idEvent&idG=$idGroup'>Detail</a>
		              </td>";
		    }
		    echo "</tr>";
	    }
	    echo '</table>';
	    echo '</div>';
	    echo '</div>';
	    echo '<div class="mobile-cards">';
	    foreach ($rows as $row) {
	        $idEvent    = $row['idevent'];
	        $judul      = $row['judul'];
	        $tanggal    = date("d/m/Y", strtotime($row['tanggal']));
	        $keterangan = $row['keterangan'];
	        $jenis      = $row['jenis'];
	        echo '
			    <div class="student-card">
			        <div class="card-header">
			            <div class="student-info">
			                <h3>'.$judul.'</h3>
			                <p class="student-nrp">Jenis: '.$jenis.'</p>
			            </div>
			        </div>
			        <div class="card-details">
			            <div class="detail-row">
			                <span class="detail-label">Tanggal:</span>
			                <span class="detail-value">'.$tanggal.'</span>
			            </div>
			            <div class="detail-row">
			                <span class="detail-label">Keterangan:</span>
			                <span class="detail-value">'.$keterangan.'</span>
			            </div>
			        </div>
			        <div class="card-actions">';
			if ($isDosen) {
			    echo '<a href="edit_event.php?idE='.$idEvent.'&idG='.$idGroup.'" 
			               class="btn-action btn-edit btn-block">Edit</a>
			          <a href="delete_event_proses.php?idE='.$idEvent.'&idG='.$idGroup.'" 
			               onclick="return confirm(\'Delete Event?\')" 
			               class="btn-action btn-delete btn-block">Hapus</a>';
			} else {
			    echo '<a href="edit_event.php?idE='.$idEvent.'&idG='.$idGroup.'" 
			               class="btn-action btn-edit btn-block">Detail</a>';
			}
			echo '
			        </div>
			    </div>';
	    }
	    echo '</div>';
	    echo '<div id="pageEventDetilGroup">';
	    echo '<span>Page : </span>';
	    $jumlahpage = ceil($totalData / $perpage);
	    echo "<a href='#' onclick='loadMyEvent(1,$perpage);return false;'>First</a>";
	    if ($page == 1) {
	        echo "<a class='disabled'>Prev</a>";
	    } else {
	        echo "<a href='#' onclick='loadMyEvent(".($page-1).",$perpage);return false;'>Prev</a>";
	    }
	    for ($i=1; $i<=$jumlahpage; $i++) {
	        if ($i == $page) {
	            echo "<a class='active'>$i</a>";
	        } else {
	            echo "<a href='#' onclick='loadMyEvent($i,$perpage);return false;'>$i</a>";
	        }
	    }
	    if ($page == $jumlahpage) {
	        echo "<a class='disabled'>Next</a>";
	    } else {
	        echo "<a href='#' onclick='loadMyEvent(".($page+1).",$perpage);return false;'>Next</a>";
	    }
	    echo "<a href='#' onclick='loadMyEvent($jumlahpage,$perpage);return false;'>Last</a>";
	    echo '</div>';
	    echo '<div id="perPageEventDetilGroup">
	            <span>Total per page :</span>
	            <select onchange="loadMyEvent(1,this.value)">
	                <option value="3" '.($perpage==3?'selected':'').'>3</option>
	                <option value="4" '.($perpage==4?'selected':'').'>4</option>
	                <option value="5" '.($perpage==5?'selected':'').'>5</option>
	            </select>
	          </div>';
	    if (!$isMember) {
	        echo '<div id="insertEventDetilGroup">
	                <a href="insert_Event.php?id='.$idGroup.'">Insert Event</a>
	              </div>';
	    }
	} else {
	    echo '<div id="headerEventDetilGroup"><h2>Not Events Yet!</h2></div>';

	    if (!$isMember) {
	        echo '<div id="insertEventDetilGroup">
	                <a href="insert_Event.php?id='.$idGroup.'">Insert Event</a>
	              </div>';
	    }
	}
?>
