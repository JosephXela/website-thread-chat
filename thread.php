<?php
    require_once("parent.php");

	class thread extends orangtua {
		public function __construct(){
			parent::__construct();
		}

        public function createThread($idGrup, $usernamePembuat) {
            $sql = "INSERT INTO thread (idgrup, username_pembuat, `status`, tanggal_pembuatan) 
                    VALUES (?, ?, 'Open', NOW())";
            
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param('is', $idGrup, $usernamePembuat);
            if ($stmt->execute()) {
                return true;
            } else {
                return false;
            }
        }

        public function getThreads($idGrup, $usernamePembuat=null, $start = null, $perpage = null,$keywordLike = null) {
            if ($keywordLike ==null){
                if($start === null || $perpage === null){
                    if($usernamePembuat==null){
                        $sql = "SELECT 
                            t.idthread,
                            t.idgrup,
                            t.username_pembuat as username,
                            t.tanggal_pembuatan as tanggal,
                            t.status as status
                        FROM thread t 
                        JOIN akun a ON t.username_pembuat = a.username
                        JOIN grup g ON t.idgrup = g.idgrup
                        WHERE t.idgrup = ? ORDER BY t.tanggal_pembuatan";
                        $stmt = $this->con->prepare($sql);
                        $stmt->bind_param('i', $idGrup);
                        $stmt->execute();
                    }else{
                        $sql = "SELECT 
                            t.idthread,
                            t.idgrup,
                            t.username_pembuat as username,
                            t.tanggal_pembuatan as tanggal,
                            t.status as status
                        FROM thread t 
                        JOIN akun a ON t.username_pembuat = a.username
                        JOIN grup g ON t.idgrup = g.idgrup 
                        WHERE t.idgrup = ? AND t.username_pembuat = ? ORDER BY t.tanggal_pembuatan";
                        $stmt = $this->con->prepare($sql);
                        $stmt->bind_param('is', $idGrup, $usernamePembuat);
                        $stmt->execute();
                    }
                }else{
                   if($usernamePembuat==null){
                        $sql = "SELECT 
                            t.idthread,
                            t.idgrup,
                            t.username_pembuat as username,
                            t.tanggal_pembuatan as tanggal,
                            t.status as status
                        FROM thread t 
                        JOIN akun a ON t.username_pembuat = a.username
                        JOIN grup g ON t.idgrup = g.idgrup
                        WHERE t.idgrup = ? ORDER BY t.tanggal_pembuatan LIMIT ?,?";
                        $stmt = $this->con->prepare($sql);
                        $stmt->bind_param('iii', $idGrup,$start,$perpage);
                        $stmt->execute();
                    }else{
                       $sql = "SELECT 
                            t.idthread,
                            t.idgrup,
                            t.username_pembuat as username,
                            t.tanggal_pembuatan as tanggal,
                            t.status as status
                        FROM thread t 
                        JOIN akun a ON t.username_pembuat = a.username
                        JOIN grup g ON t.idgrup = g.idgrup
                        WHERE t.idgrup = ? AND t.username_pembuat = ? ORDER BY t.tanggal_pembuatan LIMIT ?,?";
                        $stmt = $this->con->prepare($sql);
                        $stmt->bind_param('isii', $idGrup, $usernamePembuat,$start,$perpage);
                        $stmt->execute();
                    }
                }
            }else {
                if ($start === null || $perpage === null) {
                    if ($usernamePembuat == null) {
                        $sql = "SELECT 
                                    t.idthread,
                                    t.idgrup,
                                    t.username_pembuat AS username,
                                    t.tanggal_pembuatan AS tanggal,
                                    t.status AS status
                                FROM thread t
                                JOIN akun a ON t.username_pembuat = a.username
                                JOIN grup g ON t.idgrup = g.idgrup
                                WHERE t.idgrup = ?
                                  AND (t.username_pembuat LIKE ? OR t.status LIKE ?)
                                ORDER BY t.tanggal_pembuatan";
                        $stmt = $this->con->prepare($sql);
                        $stmt->bind_param('iss', $idGrup, $keywordLike, $keywordLike);
                        $stmt->execute();
                    } else {
                        $sql = "SELECT 
                                    t.idthread,
                                    t.idgrup,
                                    t.username_pembuat AS username,
                                    t.tanggal_pembuatan AS tanggal,
                                    t.status AS status
                                FROM thread t
                                JOIN akun a ON t.username_pembuat = a.username
                                JOIN grup g ON t.idgrup = g.idgrup
                                WHERE t.idgrup = ?
                                  AND t.username_pembuat = ?
                                  AND (t.username_pembuat LIKE ? OR t.status LIKE ?)
                                ORDER BY t.tanggal_pembuatan";
                        $stmt = $this->con->prepare($sql);
                        $stmt->bind_param('isss', $idGrup, $usernamePembuat, $keywordLike, $keywordLike);
                        $stmt->execute();
                    }

                } else {
                    if ($usernamePembuat == null) {
                        $sql = "SELECT 
                                    t.idthread,
                                    t.idgrup,
                                    t.username_pembuat AS username,
                                    t.tanggal_pembuatan AS tanggal,
                                    t.status AS status
                                FROM thread t
                                JOIN akun a ON t.username_pembuat = a.username
                                JOIN grup g ON t.idgrup = g.idgrup
                                WHERE t.idgrup = ?
                                  AND (t.username_pembuat LIKE ? OR t.status LIKE ?)
                                ORDER BY t.tanggal_pembuatan
                                LIMIT ?,?";
                        $stmt = $this->con->prepare($sql);
                        $stmt->bind_param('issii', $idGrup, $keywordLike, $keywordLike, $start, $perpage);
                        $stmt->execute();
                    } else {
                        $sql = "SELECT 
                                    t.idthread,
                                    t.idgrup,
                                    t.username_pembuat AS username,
                                    t.tanggal_pembuatan AS tanggal,
                                    t.status AS status
                                FROM thread t
                                JOIN akun a ON t.username_pembuat = a.username
                                JOIN grup g ON t.idgrup = g.idgrup
                                WHERE t.idgrup = ?
                                  AND t.username_pembuat = ?
                                  AND (t.username_pembuat LIKE ? OR t.status LIKE ?)
                                ORDER BY t.tanggal_pembuatan
                                LIMIT ?,?";
                        $stmt = $this->con->prepare($sql);
                        $stmt->bind_param('isssii', $idGrup, $usernamePembuat, $keywordLike, $keywordLike, $start, $perpage);
                        $stmt->execute();
                    }
                }
            }
            $result = $stmt->get_result();
            return $result;
        }

        public function closeThread($idThread, $usernamePembuat) {
            $sql = "UPDATE thread 
                    SET status = 'Close' 
                    WHERE idthread = ? AND username_pembuat = ?";
            
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param('is', $idThread, $usernamePembuat);   
            $stmt->execute();
            
            $success = $stmt->affected_rows > 0;

            return $success;
        }
        public function openThread($idThread, $usernamePembuat) {
            $sql = "UPDATE thread 
                    SET status = 'Open' 
                    WHERE idthread = ? AND username_pembuat = ?";
            
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param('is', $idThread, $usernamePembuat);   
            $stmt->execute();
            
            $success = $stmt->affected_rows > 0;

            return $success;
        }

        public function sendChat($idThread, $userId, $message) {
            $checkSql = "SELECT status FROM thread WHERE idthread = ?";
            $stmtCheck = $this->con->prepare($checkSql);
            $stmtCheck->bind_param('i', $idThread);
            $stmtCheck->execute();
            
            $res = $stmtCheck->get_result();
            $threadData = $res->fetch_assoc();    
            $stmtCheck->close();

            if (!$threadData || $threadData['status'] === 'Close') {
                return false;
            }

            $sql = "INSERT INTO chat (idthread, username_pembuat, isi, tanggal_pembuatan) 
                    VALUES (?, ?, ?, NOW())";
            
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param('iss', $idThread, $userId, $message);
            
            if ($stmt->execute()) {
                return true;
            } else {
                return false;
            }
        }

        public function getNewChats($idThread, $lastChatId = 0) {
            $sql = "SELECT 
                        c.idchat,
                        c.isi, 
                        c.tanggal_pembuatan, 
                        c.username_pembuat,
                        COALESCE(m.nama, d.nama, c.username_pembuat) AS nama_penulis
                    FROM chat c
                    JOIN akun a ON c.username_pembuat = a.username
                    LEFT JOIN mahasiswa m ON a.nrp_mahasiswa = m.nrp
                    LEFT JOIN dosen d ON a.npk_dosen = d.npk
                    WHERE c.idthread = ? AND c.idchat > ?
                    ORDER BY c.tanggal_pembuatan";

            $stmt = $this->con->prepare($sql);
            $stmt->bind_param('ii', $idThread, $lastChatId);    
            $stmt->execute();
            
            $result = $stmt->get_result();

            return $result;
        }
        public function cekThread($thread_id){
            $sql = "SELECT * FROM thread WHERE idthread = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("i", $thread_id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;
        }
    }
?>