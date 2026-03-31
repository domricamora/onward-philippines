<?php
session_start();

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
      
  $date = date('m/d/Y');
   
  $sqlresult = "SELECT * FROM systemlog WHERE date LIKE '$date'";

 $table_data = $conn->query($sqlresult);

$message = '
<html>
<head>
    <title>Daily System Log';    
    $message .= $message.'</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
   
    <table>
        <thead>
            <tr>
                <th>Log Id</th>
                <th>Employee Name</th>
                <th>Date</th>
                <th>Time</th>               
                <th>Action</th>
            </tr>
        </thead>
        <tbody>';

foreach ($table_data as $row) {

    $message .= '<tr>';
     $message .='<td>' . $row['logId'] . '</td>';    
     $message .='<td>' . $row['name'] . '</td>';         
      $message .='<td>' . $row['date'] . '</td>';  
        $message .='<td>' . $row['time'] . '</td>';   
        $message .='<td>' . $row['action'] . '</td>';                                     
      $message .= '</tr>';   
}

$message .= '
        </tbody>
    </table>
  
</body>
</html>';
?>


<?php

$to = 'markkadile@onwardphilippines.com, laikadile@onwardphilippines.com, nick@onwardphilippines.com';
$subject = 'Daily System Log';
$headers = 'From: info@onwardphilippines.com' . "\r\n";
$headers .= 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
?>
<?php
if (mail($to, $subject, $message, $headers)) {
    echo 'Email sent successfully.';
} else {
    echo 'Email sending failed.';
}
?>
