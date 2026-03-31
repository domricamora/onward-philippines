<?php
$host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
if( $host=="Spectre"){
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "gofdb";  
  }else{
  $servername = "localhost";
  $username = "jeakadpz_admin";
  $password = 'V!d--$-l$yxU';
  $dbname = "jeakadpz_gohDb";
  };

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>