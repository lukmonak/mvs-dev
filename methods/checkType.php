<?php  
@session_start();
include_once 'config.php';
$cfg= new $config();
$conn = $cfg->conn;
   
    function checkUsertype($conn,$email,$usertypeid){
      $query = "SELECT * FROM users WHERE email = '$email' and usertypeid = '$usertypeid' and isDeleted =0";
      $result = mysqli_query($conn, $query);      
      return (($result) && (mysqli_num_rows($result) > 0));
    }
?>