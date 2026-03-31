<?php
session_start();
function getemployeename($employeeId){

        $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
        if( gethostname()=="Spectre"){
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
              return $row["fullName"];   
             
            }
          
          }
      }

 // log the timestamp user off the system 
         if( gethostname()=="Spectre"){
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
          date_default_timezone_set('Asia/Manila');
        $logindate =  date('m/d/Y');
        $logintime = date('H:i:s');
        $fullname =  getemployeename($_SESSION['employeeId']);
 $agentsql = "INSERT INTO systemlog (date, time, name, action) VALUES ('$logindate', '$logintime', '$fullname' ,'Logged Out')";
 $conn->query($agentsql);
session_destroy();
// or...
unset($_SESSION['username']);

header('Location:../index.php');

?>