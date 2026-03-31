<?php
session_start();

if (isset($_GET['paymentId'])){
   $paymentId = $_GET['paymentId'];  
   if($_GET['action']=="deletepayment"){
    include_once('../conn.php');     
    $sql = "DELETE FROM paymenttbl WHERE paymentId ='".$paymentId."'";
    $result = $conn->query($sql);                  
  
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('payment Data Updated Successfully');</script>";        
        header("Location: ../system/paymentlist.php");                   
    } else {
        echo "<script>alert('Error Updating payment Data');</script>";
        header("Location: ../system/paymentlist.php");                         
    };  
    }
   
};

   
?>