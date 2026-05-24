<?php 
	require_once("data.php");
	class orangtua{
		protected $con;
		public function __construct(){
			$this->con = new mysqli(SERVER_NAME, USER_NAME, PASSWORD, DB_NAME);
		}
	}
 ?>