<?php
    require_once("parent.php");

	class group extends orangtua {
		public function __construct(){
			parent::__construct();
		}

		public function getGroupDetail($group_id) {
			$sql = "SELECT g.* FROM grup g JOIN akun a ON g.username_pembuat = a.username JOIN dosen d on a.npk_dosen = d.npk WHERE g.idgrup = ?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("i", $group_id);
			$stmt->execute();
			$result = $stmt->get_result();
			return $result;
		}

		public function createGroup($username_pembuat, $nama_group, $deskripsi, $tanggal_pembentukan, $jenis_group, $kode_pendaftaran) {
			
			$sql = "INSERT INTO grup (username_pembuat, nama, deskripsi, tanggal_pembentukan, jenis, kode_pendaftaran) 
					VALUES (?,?,?,?,?,?)";
			
			$stmt = $this->con->prepare($sql);
			 $stmt->bind_param("ssssss", $username_pembuat, $nama_group, $deskripsi, $tanggal_pembentukan, $jenis_group, $kode_pendaftaran);
			return $stmt->execute();
		}

		public function updateGroup($group_id, $nama_group, $jenis_group) {
			$sql = "UPDATE grup SET nama = ?, jenis = ? WHERE idgrup = ?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("ssi", $nama_group, $jenis_group, $group_id);
			return $stmt->execute();
		}

		public function deleteGroup($group_id) {
			$sql = "DELETE FROM grup WHERE idgrup = ?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("i", $group_id);
			return $stmt->execute();
		}

        public function generateRegistrationCode() {
			$kode = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 8);

			$sql = "SELECT * FROM grup WHERE kode_pendaftaran=?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("s", $kode);
			$stmt->execute();
			$result = $stmt->get_result();

			if ($result->num_rows > 0) {
			    return $this->generateRegistrationCode();
			}

			return $kode;
		}

		public function joinGroupByCode($kode_pendaftaran, $username) {
			$sql = "SELECT idgrup,username_pembuat FROM grup WHERE kode_pendaftaran = ? AND jenis = 'Publik'";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("s", $kode_pendaftaran);
			$stmt->execute();
			$result = $stmt->get_result();
			$group = $result->fetch_assoc();

			if ($group) {
				if($group["username_pembuat"] == $username){
					return ['success' => false,'message' => 'Tidak dapat join grup yang Anda buat sendiri!'];
				}
				require_once("member.php");
				$memberManager = new member();
				
				$result = $memberManager->addMember($group['idgrup'], $username);
				return ['success' => $result, 'message' => $result ? 'Berhasil masuk grup' : 'Gagal masuk grup'];				
			}
			
		}

		public function searchGroup($exclude_username,$keyword=null) {
			if ($keyword ===null){
				$sql = "SELECT g.*, d.nama as ownerNama
					FROM grup g JOIN akun a ON g.username_pembuat = a.username
					JOIN dosen d on a.npk_dosen = d.npk 
					WHERE g.jenis = 'Publik'";
				if ($exclude_username) {
					$sql .= " AND g.idgrup NOT IN (
								SELECT idgrup FROM member_grup WHERE username = ?
							) ";
					$stmt = $this->con->prepare($sql);
					$stmt->bind_param("s", $exclude_username);
				} else {
					$stmt = $this->con->prepare($sql);
				}
			}else{
				$sql = "SELECT g.*, d.nama as ownerNama
					FROM grup g JOIN akun a ON g.username_pembuat = a.username
					JOIN dosen d on a.npk_dosen = d.npk 
					WHERE g.jenis = 'Publik'
					AND g.kode_pendaftaran LIKE ?";
				if ($exclude_username) {
					$sql .= " AND g.idgrup NOT IN (
								SELECT idgrup FROM member_grup WHERE username = ?
							) ";
					$stmt = $this->con->prepare($sql);
					$stmt->bind_param("ss", $keyword, $exclude_username);
				} else {
					$stmt = $this->con->prepare($sql);
				}
			}
			
			
			$stmt->execute();
			$result = $stmt->get_result();
			return $result;
		}

		public function getGroupsByDosen($username_pembuat, $start = null, $perpage = null) {
			if ($start === null) {
				$sql = "SELECT g.* FROM grup g JOIN akun a ON g.username_pembuat = a.username JOIN dosen d on a.npk_dosen = d.npk WHERE g.username_pembuat = ? ORDER BY g.tanggal_pembentukan";
				$stmt = $this->con->prepare($sql);
				$stmt->bind_param("s", $username_pembuat);
			} else {
				$sql = "SELECT g.* FROM grup g JOIN akun a ON g.username_pembuat = a.username JOIN dosen d on a.npk_dosen = d.npk WHERE g.username_pembuat = ? ORDER BY g.tanggal_pembentukan LIMIT ?, ?";
				$stmt = $this->con->prepare($sql);
				$stmt->bind_param("sii", $username_pembuat, $start, $perpage);
			}
			$stmt->execute();
			$result = $stmt->get_result();
			return $result;

		}
		public function getGroupsDosenJoin($username, $start = null, $perpage = null) {
			if ($start === null) {
				$sql = "SELECT g.* FROM grup g JOIN akun a ON g.username_pembuat = a.username JOIN dosen d on a.npk_dosen = d.npk WHERE g.use = ? ORDER BY g.tanggal_pembentukan";
				$stmt = $this->con->prepare($sql);
				$stmt->bind_param("s", $username);
			} else {
				$sql = "SELECT g.* FROM grup g JOIN akun a ON g.username_pembuat = a.username JOIN dosen d on a.npk_dosen = d.npk WHERE g.username_pembuat = ? ORDER BY g.tanggal_pembentukan LIMIT ?, ?";
				$stmt = $this->con->prepare($sql);
				$stmt->bind_param("sii", $username, $start, $perpage);
			}
			$stmt->execute();
			$result = $stmt->get_result();
			return $result;

		}

		public function leaveGroup($group_id, $username) {
			$sql = "DELETE FROM member_grup WHERE idgrup = ? AND username = ?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("is", $group_id, $username);
			return $stmt->execute();
		}

		public function cekGroup($name){
		    $sql = "SELECT * FROM grup WHERE nama=?";
		    $stmt = $this->con->prepare($sql);
		    $stmt->bind_param("s", $name);
		    $stmt->execute();
		    $result = $stmt->get_result();

		    return $result;
		}
		public function cekOwner($idGroup, $username){
		    $sql = "SELECT * FROM grup WHERE idgrup = ? AND username_pembuat = ?";
		    $stmt = $this->con->prepare($sql);
		    $stmt->bind_param("is", $idGroup, $username);
		    $stmt->execute();
		    $result = $stmt->get_result();

		    return $result;
		}
    }
?>