<?php 
		session_start();
		require_once("akun.php");
		$objakun = new akun();
		if(isset($_POST['submit'])){
			$username = $_POST['username'];
			$password = $_POST['password'];

			$result =$objakun->selectAkun($username);

			if($row = $result->fetch_assoc()){
				$isCocok = password_verify($password, $row['password']);
				if($isCocok){
					$_SESSION['username'] = $row['username'];
					$_SESSION['password'] = $row['password'];
					$_SESSION['admin'] = $row['isadmin'];
					$_SESSION['npk'] = $row['npk_dosen'];
					$_SESSION['nrp'] = $row['nrp_mahasiswa'];

					if (isset($_GET['urlbalik'])){
						header("Location: ". $_GET['urlbalik']);
					}else{
						header("Location: home_admin.php");
					}
				}else{
					echo "<script>
				    	alert('Login Gagal');
				    	window.location.href='index.php';
				    </script>";
				}
			}else{
				echo "<script>
			    	alert('Username/Password Salah');
			    	window.location.href='index.php';
			    </script>";
			}
		}
	 ?>