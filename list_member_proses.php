<?php
session_start();

$tipe    = $_POST['tipe'];
$idGroup = $_POST['idGroup'];

if (!isset($_SESSION['username'])) {
    $domain = $_SERVER['HTTP_HOST'];
    $uri    = $_SERVER['REQUEST_URI'];
    $url    = "http://" . $domain . $uri;
    header("Location: index.php?urlbalik=$url");
    exit();
}
if ($_SESSION['admin']) {
    header("Location: home_admin.php");
    exit();
}

require_once("member.php");
$objmember = new member();

$keyword = null;
if (isset($_POST['keyword'])) {
    $keyword = "%" . $_POST['keyword'] . "%";
}
if ($tipe == "") {
    exit();
}

$result = $objmember->getAvailableMembers($idGroup, $tipe, $keyword);
echo '<div class="desktop-table">';
echo '<div id="tableData">';
echo '<table border="1">';
if ($tipe == "mahasiswa") {
    echo '<tr>
            <th>NRP</th>
            <th>Username</th>
            <th>Nama</th>
            <th>Aksi</th>
          </tr>';
} else {
    echo '<tr>
            <th>NPK</th>
            <th>Username</th>
            <th>Nama</th>
            <th>Aksi</th>
          </tr>';
}
$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
    $id       = $row["tipe"];
    $username = $row["username"];
    $nama     = $row["nama"];
    echo "<tr>";
    echo "<td>$id</td>";
    echo "<td>$username</td>";
    echo "<td>$nama</td>";
    echo "<td>
            <a href='tambah_member.php?id=$idGroup&usr=$username'
               onclick='return confirm(\"Tambah Member?\")'>
               Tambah
            </a>
          </td>";
    echo "</tr>";
}
echo "</table>";
echo "</div>";
echo "</div>";
?>
<div class="mobile-cards">
<?php foreach ($rows as $row): ?>
    <div class="student-card">
        <div class="card-header">
            <div class="student-info">
                <h3><?php echo $row["nama"]; ?></h3>
                <p class="student-nrp">
                    <?php echo ($tipe == "mahasiswa") ? "NRP" : "NPK"; ?> :
                    <?php echo $row["tipe"]; ?>
                </p>
            </div>
        </div>
        <div class="card-details">
            <div class="detail-row">
                <span class="detail-label">Username:</span>
                <span class="detail-value"><?php echo $row["username"]; ?></span>
            </div>
        </div>

        <div class="card-actions">
            <a href="tambah_member.php?id=<?php echo $idGroup; ?>&usr=<?php echo $row['username']; ?>"
               onclick="return confirm('Tambah Member?')"
               class="btn-action btn-edit btn-block">
               Tambah
            </a>
        </div>
    </div>
<?php endforeach; ?>
</div>
