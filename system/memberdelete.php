<?php
session_start();
if(isset( $_SESSION['username'])){
  if($_SESSION['userLevel']==1){
    if(isset( $_GET['memberId'])){
      $memberId=$_GET['memberId'];
      if($_SESSION['userLevel'] == 1){
        include_once('../conn.php');
        $sql = "DELETE FROM membertbl WHERE memberId ='".$memberId."'";
        $result = $conn->query($sql);
        $sql2 = "DELETE FROM membershipdata WHERE memberId ='".$memberId."'";
        $result2 = $conn->query($sql2);       
        $sql3 = "DELETE FROM paymenttbl WHERE memberId ='".$memberId."'";
        $result3 = $conn->query($sql3);
        $conn->close();
        if ($result && $result2 && $result3) {
            header("Location: ../system/membertable.php");
         };
    } else {
      header("Location: ../system/membertable.php");
    };
  } else {
    header("Location: ../system/membertable.php");
  };
} else {
  header("Location: ../system/index.php");
};
} else {
  header("Location: ../login.php");
};
?>