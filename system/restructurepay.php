<?php
session_start();

    function getrestructCount($memberId){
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
    
    
        $sqlresult = 'SELECT restructCount FROM membertbl WHERE memberId ='.$memberId;
         $results = $conn->query($sqlresult);
         
         while ($row = mysqli_fetch_array($results)) { 
            $count = $row["restructCount"];   
            return $count;       
            };
          
        };
if(isset( $_SESSION['username'])){
    if($_SESSION['userLevel']==1){
      

 if (isset($_POST['action'])){
    if($_POST['action']=="updateType"){
       $applicationFormNumber = $_POST['applicationFormNumber']; 
       $membershipId = $_POST['membershipId'];
       $employeeId = $_POST['referringId'];
       $currentType = $_POST['updateType'];
       $newType = $_POST['membershipType'];
       $modeOfPayment = $_POST['modeOfPayment'];
       $memberId = $_POST['memberId'];
       $userId = $memberId;
       $orNumber = "0"; 
       if ($currentType != $newType){
           // "update";
            include_once('../conn.php');
            $sql = "SELECT SUM(amount) AS totalAmount FROM paymenttbl WHERE memberId = $memberId AND status = 'paid'"; 
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {     
                $sumPaid = $row['totalAmount'];
                };
            };
            
          
            $goldVal=21600;
            $silverVal=12000;
            $goldpayAmount = 360;
            $silverpayAmount = 200;
            if ($newType == "Gold"){
                $remBalance = $goldVal - $sumPaid;
                
            }
            if ($newType == "Silver"){
                $remBalance = $silverVal - $sumPaid;
                
            }
            $paymentDate="";                       
            $status="unpaid";
            //echo $memberId."<br/>";
            //delete from payment table all unpaid schedules
            include_once('../conn.php');
            $sqlDelete = "DELETE FROM paymenttbl WHERE memberId = $userId AND status = 'unpaid'";
            $resultDel = $conn->query($sqlDelete);
            $conn->close();
            $dueDate = date('m/d/Y');
            if ($modeOfPayment == "Monthly"){
                $qt = 60;
                if ($newType=="Gold"){
                $payAmount = 360;
                }
                if ($newType=="Silver"){
                    $payAmount = 200;
                    }
            }
            if ($modeOfPayment == "Quarterly"){
                $qt = 20;
                if ($newType=="Gold"){
                    $payAmount = 1080;
                    }
                    if ($newType=="Silver"){
                        $payAmount = 600;
                        }    
            }
            if ($modeOfPayment == "Semi Annual"){
                $qt = 10;
                if ($newType=="Gold"){
                    $payAmount = 2160;
                    }
                    if ($newType=="Silver"){
                        $payAmount = 1200;
                        }
            }
            if ($modeOfPayment == "Annual"){
                $qt = 5;
                if ($newType=="Gold"){
                    $payAmount = 4320;
                    }
                    if ($newType=="Silver"){
                        $payAmount = 2400;
                        }
            }
            $i = $payAmount;
            include('../conn.php');
             $sql2 = "UPDATE membershipdata SET applicationFormNumber = '".$applicationFormNumber."' , membershipType ='".$newType."' WHERE  memberId =".$memberId;
            $result2 = $conn->query($sql2);            
            while ($i < $remBalance) {
                if($i>=$goldVal){   
                    break;  
                };
                include('../conn.php');
                $dueDates[] = $dueDate;
                $time = date('m/d/Y', strtotime('+1 month', strtotime($dueDate)));
                $dueDate = $time;
                
                
                //echo "<p>".$i."--".$dueDate."amount--".$amount."<br/>";
                $paysql = "INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber) VALUES ('$employeeId', '$userId', '$membershipId', '$dueDate', '$paymentDate', '$payAmount', '$status', '$orNumber')";
                //echo $paysql."<br/>";   
                $result = $conn->query($paysql);             
                $i=$i+$payAmount;  
              }
              $remAmount = $i-$remBalance;
              if($remAmount != 0){
                $paysql = "INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber) VALUES ('$employeeId', '$userId', '$membershipId', '$dueDate', '$paymentDate', '$remAmount', '$status', '$orNumber')";
                //echo $paysql."<br/>";
            }
                
                if ($conn->query($paysql) === TRUE) {
                    ?>
                      <meta http-equiv="refresh" content="1;url=coordinatortable.php"> 
                      <?php
                }
           /* for ($i = 0; $i < $qt; $i++)
            {
                include_once('../conn.php');
                $dueDates[] = $dueDate;
                $time = date('m/d/Y', strtotime('+1 month', strtotime($dueDate)));
                $dueDate = $time;
                $amount=$amount+$payAmount;
                //echo "<p>".$i."--".$dueDate."amount--".$amount."<br/>";
                $paysql = "INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber) VALUES ('$employeeId', '$memberId', '$membershipId', '$dueDate', '$paymentDate', '$payAmount', '$status', '$orNumber')";
               //echo $paysql."<br/>";
                if ($conn->query($paysql) === TRUE) {
                    ?>
                    
                    <?php
                };
            };*/
        }else{
            include('../conn.php');
            $sql2 = "UPDATE membershipdata SET applicationFormNumber = '".$applicationFormNumber."'  WHERE  memberId =".$memberId;
           $result2 = $conn->query($sql2);           
            ?>
            <meta http-equiv="refresh" content="1;url=coordinatortable.php"> 
            <?php
        }
    }


    /*$paymentId=$_GET['paymentId'];
    include_once('../conn.php');
    $payDate = date('m-d-Y');
    $sql = "UPDATE paymenttbl SET paymentDate = '$payDate', status='paid' WHERE paymentId='$paymentId'"; 
if($conn->query($sql) === true){ 
    echo "<script>alert('Payment Updated');</script>";
    ?>
    <meta http-equiv="refresh" content="1;url=paymentdue.php"> 
    <?php
 }*/
};
if (isset($_GET['action'])){
    if($_GET['action']=="restructure"){
        $employeeId = $_GET['employeeId'];
        $action = $_GET['action'];
        $memberId = $_GET['memberId'];
        $count = getrestructCount($memberId);
       if($count<=2){
        //echo $memberId;
        include('../conn.php');
        $sql = "SELECT * FROM membershipdata WHERE memberId ='".$memberId."'";
        $result = $conn->query($sql);        
        if ($result->num_rows > 0) {        
            while($row = $result->fetch_assoc()) {   
                $referringId  = $row["referringId"];   
                $membershipId = $row["membershipId"];          
                $applicationDate = $row["applicationDate"];
                $applicationFormNumber = $row["applicationFormNumber"];
                $membershipType = $row["membershipType"];
                $modeOfPayment = $row["modeOfPayment"];
                $paymentMethod = $row["paymentMethod"];                
                $referringId = $row["referringId"];
                $beneficiaryFullName = $row["beneficiaryFullName"];       
                $beneficiaryAge = $row["beneficiaryAge"];
                $beneficiaryAddress = $row["beneficiaryAddress"];
                $beneficiaryRelationship = $row["beneficiaryRelationship"];                        
            };
        };
        $sqlsum = "SELECT SUM(amount) AS totalAmount FROM paymenttbl WHERE memberId = $memberId AND status = 'paid'"; 
        $resultsum = $conn->query($sqlsum);
        if ($resultsum->num_rows > 0) {
            while($row = $resultsum->fetch_assoc()) {     
            $sumPaid = $row['totalAmount'];
            };
        };
        //echo $sumPaid;
        $orNumber = "0"; 
        $goldVal=21600;
        $silverVal=12000;
        $goldpayAmount = 360;
        $silverpayAmount = 200;
        if ($membershipType == "Gold"){
            $remBalance = $goldVal - $sumPaid;
            
        }
        if ($membershipType == "Silver"){
            $remBalance = $silverVal - $sumPaid;
            
        };
            $paymentDate="";                       
            $status="unpaid";
           
            include_once('../conn.php');
            $sqlDelete = "DELETE FROM paymenttbl WHERE memberId = $memberId AND status = 'unpaid'";
            $resultDel = $conn->query($sqlDelete);
            $conn->close();
            $dueDate = date('m/d/Y');
            if ($modeOfPayment == "Monthly"){
                $qt = 60;
                if ($membershipType=="Gold"){
                $payAmount = 360;
                }
                if ($membershipType=="Silver"){
                    $payAmount = 200;
                    }
            }
            if ($modeOfPayment == "Quarterly"){
                $qt = 20;
                if ($membershipType=="Gold"){
                    $payAmount = 1080;
                    }
                    if ($membershipType=="Silver"){
                        $payAmount = 600;
                        }    
            }
            if ($modeOfPayment == "Semi Annual"){
                $qt = 10;
                if ($membershipType=="Gold"){
                    $payAmount = 2160;
                    }
                    if ($membershipType=="Silver"){
                        $payAmount = 1200;
                        }
            }
            if ($modeOfPayment == "Annual"){
                $qt = 5;
                if ($membershipType=="Gold"){
                    $payAmount = 4320;
                    }
                    if ($membershipType=="Silver"){
                        $payAmount = 2400;
                        }
            }
            $i = $payAmount;
            
                    
            while ($i < $remBalance) {
                if($i>=$goldVal){   
                    break;  
                };
                include('../conn.php');
                $dueDates[] = $dueDate;
                $time = date('m/d/Y', strtotime('+1 month', strtotime($dueDate)));
                $dueDate = $time;
                
                
                //echo "<p>".$i."--".$dueDate."amount--".$amount."<br/>";
                $paysql = "INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber) VALUES ('$referringId', '$memberId', '$membershipId', '$dueDate', '$paymentDate', '$payAmount', '$status', '$orNumber')";
                //echo $paysql."<br/>";   
                $result = $conn->query($paysql);             
                $i=$i+$payAmount;  
              }
              $remAmount = $i-$remBalance;
              if($remAmount != 0){
                $paysql = "INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber) VALUES ('$referringId', '$memberId', '$membershipId', '$dueDate', '$paymentDate', '$remAmount', '$status', '$orNumber')";
                //echo $paysql."<br/>";
            }
                
                if ($conn->query($paysql) === TRUE) {
                    $count = $count + 1;
                    $sql = "UPDATE membertbl SET status ='Restructured', restructCount ='".$count."' WHERE  memberId =".$memberId;
                    include_once('../conn.php');   
                    if ($conn->query($sql) === TRUE) {
                    ?>
                      <meta http-equiv="refresh" content="1;url=memberlist.php?employeeId=<?php echo $referringId; ?>"> 
                      <?php
                };
            };
    }else{
        echo "<h3>Restructured 3 Times Already</h3>";
       
        header( "Refresh:3; url=memberlist.php?employeeId=".$employeeId, true, 303);
       ?>
       <script>
   // alert("Restructured 3 Times Already");
    
    </script>
    <?php
      
    };
    
};};
};
};


?>

