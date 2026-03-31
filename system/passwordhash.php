<?php
$dueDate = "10/30/2024";
$time = date('m/d/Y', strtotime('-1 day', strtotime($dueDate)));
//echo $time;
$password = password_hash($_GET["password"], PASSWORD_DEFAULT);
echo $password;

?>