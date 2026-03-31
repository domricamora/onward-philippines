<?php
session_start();
if(isset( $_SESSION['username'])){
    if($_SESSION['userLevel']==1){
        

 if (isset($_GET['paymentId'])){
    $paymentId=$_GET['paymentId'];
    include_once('../conn.php');
    $payDate = date('m-d-Y');
    $sql = "UPDATE paymenttbl SET paymentDate = '$payDate', status='paid' WHERE paymentId='$paymentId'"; 
if($conn->query($sql) === true){ 
    echo "<script>alert('Payment Updated');</script>";
    ?>
    <meta http-equiv="refresh" content="1;url=paymentdue.php"> 
    <?php
 }
}
}
}


?>

