<?php 	

$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "store";
$store_url = "http://localhost/IVS/";
$currency = "UGX"; // Ugandan Shillings currency symbol
// db connection
$connect = new mysqli($localhost, $username, $password, $dbname);
// check connection
if($connect->connect_error) {
  die("Connection Failed : " . $connect->connect_error);
} else {
  // echo "Successfully connected";
}

?>