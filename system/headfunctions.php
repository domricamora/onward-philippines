<?php
session_start();
if(isset( $_SESSION['username'])){
   
include_once('../conn.php');

$username = $_SESSION['username'];
$sql = "SELECT * FROM employeetbl WHERE username ='".$username."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

  while($row = $result->fetch_assoc()) {
    $id = $row["employeeId"];
    $fullName = $row["fullName"];
    $userLevel = $row["userLevel"]; 
    $dateRegistered = $row["dateRegistered"];
    $position = $row["position"];
    $currentId = $row["currentId"];
  }

} else {
  
    header("Location: ../index.php");
}

function checkmembership($memberId){
  $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
  if( gethostname()=="Nick-Desktop"){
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

    $sql = "SELECT membershipId FROM membershipdata WHERE 	memberId ='".$memberId."'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      return true;
    };
};
function getmembername($memberId){
  $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
  if( gethostname()=="Nick-Desktop"){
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


  $sqlresult = 'SELECT * FROM membertbl WHERE memberId ='.$memberId;
   $results = $conn->query($sqlresult);
   
   while ($row = mysqli_fetch_array($results)) { 
      $fullName = $row["firstName"]." ".$row["middleName"]." ".$row["lastName"];   
      echo $fullName;       
      };
    
  };

function getemployeename($employeeId){

  $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
  if( gethostname()=="Nick-Desktop"){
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

    $sql = "SELECT * FROM employeetbl WHERE employeeId ='".$employeeId."'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
    
      while($row = $result->fetch_assoc()) {    
        echo $row["fullName"];   
       
      }
    
    }
}
}
?>