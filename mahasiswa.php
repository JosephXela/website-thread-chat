<?php
require_once("parent.php");

class Mahasiswa extends OrangTua {

    public function __construct() {
        parent::__construct();
    }

    public function selectMahasiswa($start=null, $perpage=null) {
        if (is_null($start) || $start === "") {
            $sql = "SELECT * FROM mahasiswa ORDER BY angkatan DESC";
            $stmt = $this->con->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $sql = "SELECT * FROM mahasiswa ORDER BY angkatan DESC LIMIT ?,?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ii", $start, $perpage);
            $stmt->execute();
            $result = $stmt->get_result();
        }
        return $result;
    }

    public function getAllMahasiswa() {
        $sql = "SELECT * FROM mahasiswa ORDER BY angkatan DESC";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    public function getMahasiswaByNRP($nrp) {
        $sql = "SELECT * FROM mahasiswa WHERE nrp = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param('s', $nrp);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        
        return $data;
    }

    public function insertMahasiswa($data) {
        $sql = "INSERT INTO mahasiswa (nrp, nama, gender, tanggal_lahir, angkatan, foto_extention) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param('ssssis', $data['nrp'], $data['nama'], $data['gender'], 
                            $data['tanggal_lahir'], $data['angkatan'], $data['foto_extention']);
        $insert = $stmt->execute();
        return $insert;
    }

    public function updateMahasiswa($data, $nrp_lama) {
        $sql = "UPDATE mahasiswa SET nama = ?, gender = ?, tanggal_lahir = ?, angkatan = ?, foto_extention = ? WHERE nrp = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param('sssiss', $data['nama'], $data['gender'], $data['tanggal_lahir'], 
                        $data['angkatan'], $data['foto_extention'], $nrp_lama);
        $update = $stmt->execute();
        return $update;
    }

    public function updateMahasiswaPhotoExtension($nrp, $ext) {
        $sql = "UPDATE mahasiswa SET foto_extention = ? WHERE nrp = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param('ss', $ext, $nrp);
        $updatephoto = $stmt->execute();
        return $updatephoto;
    }

    public function deleteMahasiswa($nrp) {
        $sql = "DELETE FROM mahasiswa WHERE nrp = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param('s', $nrp);
        $delete = $stmt->execute(); 
        return $delete;
    }

    public function cekMahasiswa($nrp){
        $sql = "SELECT * FROM mahasiswa WHERE nrp=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $nrp);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }
}
?>