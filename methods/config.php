   <?php
	if (!class_exists("config")) {
		class config
		{
			public $conn;
			/**
			 *Default Database
			 * @var string $dbName 
			 */
			public $dbServer = "localhost";
			public $dbName = "mvs";
			public $dbUser = "root";
			public $dbPass = "";

			public function __construct()
			{
				if (!isset($this->conn)) {
					$this->conn = mysqli_connect($this->dbServer, $this->dbUser, $this->dbPass, $this->dbName) or die("Error in connection" . mysqli_error($this->conn));
					if (!$this->conn){
						echo "Database Connection error : " . mysqli_error($this->conn);
					}
				}
				return $this->conn;
			}

		
		}
	}


$config = new config();

?>
