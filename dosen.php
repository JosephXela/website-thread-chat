<?php 

	require_once("parent.php");

	class dosen extends orangtua {
		public function __construct(){
			parent::__construct();
		}
		public function selectDosen($start=null, $perpage=null){

			if($start ==""){
				$sql = "SELECT * FROM dosen";
		        $stmt = $this->con->prepare($sql);
		        $stmt->execute();
		        $result = $stmt->get_result();
			} else{
				$sql = "SELECT * FROM dosen LIMIT ?,?";
		        $stmt = $this->con->prepare($sql);
		        $stmt->bind_param("ii", $start,$perpage);
		        $stmt->execute();
		        $result = $stmt->get_result();
			}
		    return $result;
		}
		public function insertDosen($npk, $nama, $foto_extension){
			$sql = "INSERT INTO dosen(npk, nama, foto_extension) VALUES (?,?,?)";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("sss",$npk, $nama, $foto_extension);
			$stmt-> execute();
			return $stmt;
		}
		public function updateDosen($npk, $nama, $foto_extension){
			$sql = "UPDATE dosen set nama=?, foto_extension=? WHERE npk=?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("sss",$nama, $foto_extension, $npk);
			$stmt-> execute();
			return $stmt;
		}
		public function deleteDosen($npk){
			$sql = "DELETE FROM dosen WHERE npk=?";
			$stmt = $this->con->prepare($sql);
			$stmt->bind_param("s", $npk);
			$stmt->execute();
			return $stmt;
		}

		public function cekDosen($npk){
			$sql = "SELECT * FROM dosen WHERE npk=?";
	       	$stmt = $this->con->prepare($sql);
			$stmt->bind_param("s", $npk);
			$stmt->execute();
	        $result = $stmt->get_result();
		    return $result;
		}
	}
 ?>