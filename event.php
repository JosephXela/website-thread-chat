<?php
    require_once("parent.php");

	class event extends orangtua {
		public function __construct(){
			parent::__construct();
		}

		public function getEvent($event_id) {
			$sql = "SELECT * FROM event e WHERE idevent = ?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("i", $event_id);
			$stmt->execute();
			$result = $stmt->get_result();
			return $result;
		}

		public function getEventsByGroup($group_id, $start = null, $perpage = null) {
			if ($start === null){
				$sql = "SELECT * FROM event WHERE idgrup = ? ORDER BY tanggal";
				$stmt = $this->con->prepare($sql);
				$stmt->bind_param("i", $group_id);
				
			}else{
				$sql = "SELECT * FROM event WHERE idgrup = ? ORDER BY tanggal LIMIT ?,?";
				$stmt = $this->con->prepare($sql);
				$stmt->bind_param("iii", $group_id,$start,$perpage);
			}
			$stmt->execute();
			$result = $stmt->get_result();
			return $result;
			
		}

		public function addEvent($group_id, $nama_event, $nama_event_slug, $tanggal, $deskripsi, $jenis, $ext) {
			$sql = "INSERT INTO event (idgrup, judul, `judul-slug`, tanggal, keterangan, jenis, poster_extension) 
					VALUES (?, ?, ?, ?, ?, ?, ?)";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("issssss", $group_id, $nama_event, $nama_event_slug, $tanggal, $deskripsi, $jenis, $ext);
			return $stmt->execute();
		}

		public function editEvent($idEvent, $group_id, $nama_event, $nama_event_slug, $tanggal, $deskripsi, $jenis, $ext = null) {
		    if ($ext === null) {
		        $sql = "UPDATE event SET idgrup = ?, judul = ?, `judul-slug` = ?, tanggal = ?, keterangan = ?, jenis = ? WHERE idevent = ?";
		                
		        $stmt = $this->con->prepare($sql);
		        $stmt->bind_param("isssssi", $group_id, $nama_event, $nama_event_slug, $tanggal, $deskripsi, $jenis, $idEvent);
		    } else {
		        $sql = "UPDATE event SET idgrup = ?, judul = ?, `judul-slug` = ?, tanggal = ?,  keterangan = ?, jenis = ?, poster_extension = ? WHERE idevent = ?";
		        $stmt = $this->con->prepare($sql);
		        $stmt->bind_param("issssssi", $group_id, $nama_event, $nama_event_slug, $tanggal, $deskripsi, $jenis, $ext, $idEvent);
		    }
		    return $stmt->execute();
		}

		public function deleteEvent($event_id) {
			$sql = "DELETE FROM event WHERE idevent = ?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("i", $event_id);
			return $stmt->execute();
		}

		public function cekEvent($judul){
		    $sql = "SELECT * FROM event WHERE judul=?";
		    $stmt = $this->con->prepare($sql);
		    $stmt->bind_param("s", $judul);
		    $stmt->execute();
		    $result = $stmt->get_result();

		    return $result;
		}
    }
?>