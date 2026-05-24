<?php
    require_once("parent.php");

	class member extends orangtua {
		public function __construct(){
			parent::__construct();
		}

		public function getMembersByGroup($group_id, $start = null, $perpage = null) {
			if ($start == null || $perpage == null){
				$sql = "
			        (SELECT mg.idgrup, mg.username, m.nama, 'mahasiswa' AS tipe
			         FROM member_grup mg 
			         JOIN akun a on mg.username = a.username
			         JOIN mahasiswa m ON  a.nrp_mahasiswa= m.nrp
			         WHERE mg.idgrup = ?)

			        UNION

			        (SELECT mg.idgrup, mg.username, d.nama, 'dosen' AS tipe
			         FROM member_grup mg 
			         JOIN akun a on mg.username = a.username
			         JOIN dosen d ON a.npk_dosen = d.npk
			         WHERE mg.idgrup = ?)
			    ";
			    $stmt = $this->con->prepare($sql);
		    	$stmt->bind_param("ii", $group_id, $group_id);
			}else{
				$sql = "
			        (SELECT mg.idgrup, mg.username, m.nama, 'mahasiswa' AS tipe
			         FROM member_grup mg 
			         JOIN akun a on mg.username = a.username
			         JOIN mahasiswa m ON  a.nrp_mahasiswa= m.nrp
			         WHERE mg.idgrup = ?)

			        UNION ALL

			        (SELECT mg.idgrup, mg.username, d.nama, 'dosen' AS tipe
			         FROM member_grup mg 
			         JOIN akun a on mg.username = a.username
			         JOIN dosen d ON a.npk_dosen = d.npk
			         WHERE mg.idgrup = ?)

			        LIMIT ?, ?
			    ";
			    $stmt = $this->con->prepare($sql);
		    	$stmt->bind_param("iiii", $group_id, $group_id, $start, $perpage);
			}
			
		    $stmt->execute();

		    return $stmt->get_result();
		}

		public function getAvailableMembers($group_id, $tipe, $keyword = null) {
		    if ($keyword == null){
		    	if ($tipe == "mahasiswa") {
			        $sql = "
			            SELECT m.nrp AS tipe, a.username, m.nama
			            FROM akun a JOIN mahasiswa m ON a.nrp_mahasiswa = m.nrp
			            LEFT JOIN member_grup mg 
	        			ON mg.username = a.username AND mg.idgrup = ?
						WHERE mg.username IS NULL
			            ORDER BY m.nrp
			        ";
			    } else if ($tipe == "dosen") {
			        $sql = "
			            SELECT d.npk AS tipe , a.username, d.nama
			            FROM akun a JOIN dosen d ON a.npk_dosen = d.npk
			           	LEFT JOIN member_grup mg 
	        			ON mg.username = a.username AND mg.idgrup = ?
						WHERE mg.username IS NULL
			            ORDER BY d.npk
			        ";
			    }
			    $stmt = $this->con->prepare($sql);
		    	$stmt->bind_param("i", $group_id);
		    }else{
		    	if ($tipe == "mahasiswa") {
			        $sql = "
			            SELECT m.nrp AS tipe, a.username, m.nama
			            FROM akun a JOIN mahasiswa m ON a.nrp_mahasiswa = m.nrp
			            LEFT JOIN member_grup mg 
	        			ON mg.username = a.username AND mg.idgrup = ?
						WHERE mg.username IS NULL
						AND (
							m.nama LIKE ?
							OR m.nrp LIKE ?
							OR a.username LIKE ?
						)
			            ORDER BY m.nrp
			        ";
			    } else if ($tipe == "dosen") {
			        $sql = "
				            SELECT d.npk AS tipe , a.username, d.nama
				            FROM akun a JOIN dosen d ON a.npk_dosen = d.npk
				           	LEFT JOIN member_grup mg 
		        			ON mg.username = a.username AND mg.idgrup = ?
							WHERE mg.username IS NULL
							AND (
								d.nama LIKE ?
								OR d.npk LIKE ?
								OR a.username LIKE ?
							)
				            ORDER BY d.npk
			        ";
			    }
			    $stmt = $this->con->prepare($sql);
		    	$stmt->bind_param("isss", $group_id, $keyword, $keyword , $keyword);
		    }

		    $stmt->execute();

		    return $stmt->get_result();
		}

		public function getMembersMahasiswaByUsername($username, $start = null, $perpage = null) {
			if ($start === null || $perpage === null){
				$sql = "
			        SELECT 
			        	g.idgrup,
					    g.username_pembuat AS ownerUsername,
					    d.nama AS ownerNama,
					    g.nama AS groupNama,
					    g.deskripsi,
					    g.tanggal_pembentukan
					FROM member_grup mg
					JOIN grup g ON mg.idgrup = g.idgrup
					JOIN akun a ON g.username_pembuat = a.username
					JOIN dosen d ON a.npk_dosen = d.npk
					WHERE mg.username = ?
			    ";
			    $stmt = $this->con->prepare($sql);
		    	$stmt->bind_param("s", $username);
			}else{
				$sql = "
			        SELECT 
			        	g.idgrup,
					    g.username_pembuat AS ownerUsername,
					    d.nama AS ownerNama,
					    g.nama AS groupNama,
					    g.deskripsi,
					    g.tanggal_pembentukan
					FROM member_grup mg
					JOIN grup g ON mg.idgrup = g.idgrup
					JOIN akun a ON g.username_pembuat = a.username
					JOIN dosen d ON a.npk_dosen = d.npk
					WHERE mg.username = ?
			        LIMIT ?, ?
			    ";
			    $stmt = $this->con->prepare($sql);
		    	$stmt->bind_param("sii", $username, $start, $perpage);
			}
			
		    $stmt->execute();

		    return $stmt->get_result();
		}

		public function getMembersDosenByUsername($username, $start = null, $perpage = null) {
			if ($start  === null || $perpage  === null){
				$sql = "
			        SELECT 
		                g.idgrup,
		                g.username_pembuat AS ownerUsername,
		                d.nama AS ownerNama,
		                g.nama AS groupNama,
		                g.deskripsi,
		                g.tanggal_pembentukan
		            FROM member_grup mg
		            JOIN grup g ON mg.idgrup = g.idgrup
		            JOIN akun a ON g.username_pembuat = a.username
		            JOIN dosen d ON a.npk_dosen = d.npk
		            WHERE mg.username = ?
		            ORDER BY g.tanggal_pembentukan
			    ";
			    $stmt = $this->con->prepare($sql);
		    	$stmt->bind_param("s", $username);
			}else{
				$sql = "
			        SELECT 
		                g.idgrup,
		                g.username_pembuat AS ownerUsername,
		                d.nama AS ownerNama,
		                g.nama AS groupNama,
		                g.deskripsi,
		                g.tanggal_pembentukan
		            FROM member_grup mg
		            JOIN grup g ON mg.idgrup = g.idgrup
		            JOIN akun a ON g.username_pembuat = a.username
		            JOIN dosen d ON a.npk_dosen = d.npk
		            WHERE mg.username = ?
		            ORDER BY g.tanggal_pembentukan
			        LIMIT ?, ?
			    ";
			    $stmt = $this->con->prepare($sql);
		    	$stmt->bind_param("sii", $username, $start, $perpage);
			}
			
		    $stmt->execute();

		    return $stmt->get_result();
		}


		public function addMember($group_id, $username) {
			$sql = "INSERT INTO member_grup (idgrup, username) VALUES (?, ?)";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("is", $group_id, $username);
			return $stmt->execute();
		}

		public function removeMember($group_id, $username) {
			$sql = "DELETE FROM member_grup WHERE idgrup = ? AND username = ?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("is", $group_id, $username);
			return $stmt->execute();
		}
		public function cekMember($group_id,$username){
	        $sql = "SELECT * FROM member_grup WHERE idgrup = ? AND username = ?";
	        $stmt = $this->con->prepare($sql);
        	$stmt->bind_param("is", $group_id, $username);
	        $stmt->execute();
	        $result = $stmt->get_result();
	        return $result;
	    }
    }
?>