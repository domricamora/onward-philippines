<?php
session_start();
if(isset( $_SESSION['username'])){
  if($_SESSION['userLevel']==1){
    if(isset( $_GET['employeeId'])){
      $employeeId=$_GET['employeeId'];
      if($_SESSION['userLevel'] == 1){
        include_once('../conn.php');
        $sql = "DELETE FROM employeetbl WHERE employeeId ='".$employeeId."'";
        $result = $conn->query($sql);  
        $conn->close();    
        if ($result) {
            header("Location: ../system/employeetable.php");
         };
      };
    } else {
      header("Location: ../system/employeetable.php");
    };
  } else {
    header("Location: ../index.php");
  };
};
?>