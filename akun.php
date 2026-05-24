<?php 

	require_once("parent.php");

	class akun extends orangtua {
		public function __construct(){
			parent::__construct();
		}
		public function selectAkun($username){
			$sql="SELECT * FROM akun where username=?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("s", $username);
			$stmt->execute();
			$result = $stmt->get_result();
		    return $result;
		}
		public function insertAkun($username,$password, $nrp, $npk){
			$result = $this->selectAkun($username);
			if ($result->num_rows > 0) {
				return false;
			}else{
				$sql = "INSERT INTO akun (username, password, nrp_mahasiswa, npk_dosen, isadmin) VALUES (?,?,?,?,0)";
				$stmt = $this->con->prepare($sql);
				$stmt->bind_param("ssss",$username, $password, $nrp, $npk);
				$stmt-> execute();
				return $stmt;
			}
		}
		public function updateAkunPassword ($password, $username){
			$sql = "UPDATE akun set password=? WHERE username=?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("ss",$password, $username);
			$stmt-> execute();
			return $stmt;
		}

		public function cekAkun($username){
			$sql = "SELECT * FROM akun WHERE username = ?";
	       	$stmt = $this->con->prepare($sql);
			$stmt->bind_param("s", $username);
			$stmt->execute();
	        $result = $stmt->get_result();
		    return $result;
		}
	}
 ?>