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

function getmembername($memberId){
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


    $sqlresult = 'SELECT * FROM membertbl WHERE memberId ='.$memberId;
     $results = $conn->query($sqlresult);
     
     while ($row = mysqli_fetch_array($results)) { 
        $fullName = $row["firstName"]." ".$row["middleName"]." ".$row["lastName"];   
        return $fullName;       
        };
      
    };


?>


<?php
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
      
 // $paymentDate = date('m/d/Y');
    $paymentDate = date('m/d/Y');
                                             //   $day1 = date('m/d/Y', strtotime('-6 day', strtotime($paymentDate)));
                                             //   $day2 = date('m/d/Y', strtotime('-5 day', strtotime($paymentDate)));
                                             //   $day3 = date('m/d/Y', strtotime('-4 day', strtotime($paymentDate)));
                                            //    $day4 = date('m/d/Y', strtotime('-3 day', strtotime($paymentDate)));
                                           //     $day5 = date('m/d/Y', strtotime('-2 day', strtotime($paymentDate)));
                                           //     $day6 = date('m/d/Y', strtotime('-1 day', strtotime($paymentDate)));
                                          //      $day7 = date('m/d/Y');
                                              //  $sqlresult = "SELECT * FROM paymenttbl WHERE paymentDate = '$day1' OR  paymentDate = '$day2' OR  paymentDate = '$day3' OR  paymentDate = '$day4' OR  paymentDate = '$day5' OR  paymentDate = '$day6' OR  paymentDate = '$day7' AND status ='paid'";
                                           
 $sqlresult = "SELECT * FROM paymenttbl WHERE status = 'paid' AND paymentDate  LIKE '$paymentDate' ";
 $table_data = $conn->query($sqlresult);
$total = 0;
$message = '
<html>
<head>
    <title>Daily Sales Report';    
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
                <th>Transaction Id</th>
                <th>Member Name</th>
                <th>Referring Agent</th>               
                <th>Amount</th>
                <th>Processed By</th>
            </tr>
        </thead>
        <tbody>';

foreach ($table_data as $row) {
          $membername = getmembername($row['memberId']);
      $employeename = getemployeename($row['employeeId']);    
       $total = $total + $row['amount'];
    $message .= '<tr>';
     $message .='<td>' . $row['paymentId'] . '</td>';
      $message .='<td>';
       $message .=htmlspecialchars($membername) . '</td>';
     $message .='<td>';       
                                   
       $message .=htmlspecialchars($employeename) . '</td>';                                              
     $message .='<td>' .$row['amount'] . '</td>'; 
      $message .='<td>' .$row['processedby'] . '</td>';      
    $message .= '</tr>';
   
}
  $message .= '<tr>';
     $message .= '<td colspan="5" align="right">Total Sales:' . $total . '</td>';
       $message .= '<tr>';
$message .= '
        </tbody>
    </table>  
</body>
</html>';
?>


<?php

$to = 'markkadile@onwardphilippines.com, laikadile@onwardphilippines.com, nick@onwardphilippines.com';
$subject = 'Daily Sales Report';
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
