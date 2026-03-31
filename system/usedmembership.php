<?php
session_start();

if (isset($_GET['membershipId'])){
   $membershipId = $_GET['membershipId'];
   $memberId = $_GET['memberId'];
   if($_GET['action']=="use"){
   $sql = "UPDATE membershipdata SET status ='used' WHERE membershipId = $membershipId";
   echo $sql ;
                  
    include_once('../conn.php');     
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Membership Data Updated Successfully');</script>";        
        header("Location: ../system/membershipdetail.php?memberId=". $memberId);                   
    } else {
        echo "<script>alert('Error Updating Membership Data');</script>";
        header("Location: ../system/membershipdetailedit.php?memberId=". $memberId);                         
    };  
    }
    if($_GET['action']=="unuse"){
        $sql = "UPDATE membershipdata SET status ='' WHERE membershipId = $membershipId";
        echo $sql ;
                    
       include_once('../conn.php');     
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Membership Data Updated Successfully');</script>";        
            header("Location: ../system/membershipdetail.php?memberId=". $memberId);                   
        } else {
            echo "<script>alert('Error Updating Membership Data');</script>";
            header("Location: ../system/membershipdetailedit.php?memberId=". $memberId);                         
        };
    }
};

   
?>