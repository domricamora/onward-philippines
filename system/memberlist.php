<?php
session_start();
if(isset( $_GET['employeeId'])){
$employeeId = $_GET['employeeId'];
};
$perPage = 150;
$page = (isset($_GET['page'])) ? (int)$_GET['page'] : 1;
$startAt = $perPage * ($page - 1);
include('../conn.php');


if(isset( $_GET['employeeId'])){
$query = "SELECT  COUNT(DISTINCT memberId) as total FROM paymenttbl WHERE employeeId = $employeeId";

}else{
 $query = "SELECT  COUNT(DISTINCT memberId) as total FROM membershipdata";   
}
$result = $conn->query($query);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {     
    $total = $row['total'];
    };
};

$totalPages = ceil($total/ $perPage);
$links = "";
for ($i = 1; $i <= $totalPages; $i++) {
    if($page==$i){
        $links .= ($i != $page ) 
        ? "<li class=\"page-item active\"><a class=\"page-link\" href='memberlist.php?employeeId=$employeeId&page=$i'>$i</a></li>"
        : "$page ";

    }else{
  $links .= ($i != $page ) 
            ? "<li class=\"page-item \"><a class=\"page-link\" href='memberlist.php?employeeId=$employeeId&page=$i'>$i</a></li>"
            : "$page ";
    }
};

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
          echo $row["fullName"];   
         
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
        $fullName = $row["firstName"]."  ".$row["lastName"];   
        echo $fullName;       
        };
      
    };

    function getnote($memberId){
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
    
    
        $sqlresult = 'SELECT note FROM membertbl WHERE memberId ='.$memberId;
         $results = $conn->query($sqlresult);
         
         while ($row = mysqli_fetch_array($results)) { 
            $note = $row["note"];   
            return $note;       
            };
          
        };

        function getstatus($memberId){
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
        
        
            $sqlresult = 'SELECT status FROM membertbl WHERE memberId ='.$memberId;
             $results = $conn->query($sqlresult);
             
             while ($row = mysqli_fetch_array($results)) { 
                $status = $row["status"];   
                return $status;       
                };
              
            };

    function checkmembership($memberId)
        {
            $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
            if (gethostname() == "Spectre") {
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "gofdb";
            } else {
                $servername = "localhost";
                $username = "jeakadpz_admin";
                $password = 'V!d--$-l$yxU';
                $dbname = "jeakadpz_gohDb";
            }
            ;
            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);
            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            $sql = "SELECT membershipId FROM membershipdata WHERE 	memberId ='" . $memberId . "'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                return true;
            };
        };
if (isset($_SESSION['username'])) {
    if ($_SESSION['userLevel'] <= 3) {
        
        
        
       
        ?>
        <!DOCTYPE html>
        <html lang="en"> <!--begin::Head-->
        <style>
table {
  border-spacing: 0;
  width: 100%;
  border: 1px solid #ddd;
}

th {
  cursor: pointer;
}

th, td {
  text-align: left;
  padding: 16px;
}

tr:nth-child(even) {
  background-color: #f2f2f2
}
.used{
    border-color: #e14040 !important;
}
.activeuser{
    border-color: #caff97 !important;
}
</style>
        <?php
        include_once('head.php');
        ?>
        <!--begin::Body-->

        <body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> <!--begin::App Wrapper-->


            <div class="app-wrapper">
                <?php include_once('header.php'); ?>
                <?php include_once('sidebar.php'); ?>

                <main class="app-main"> <!--begin::App Content Header-->
                    <div class="app-content-header"> <!--begin::Container-->
                        <div class="container-fluid"> <!--begin::Row-->
                            <div class="row">
                                <div class="col-sm-6">
                                    <h3 class="mb-0"><?php getemployeename($_GET['employeeId']);?>'s Members List</h3>
                                </div>
                                <div class="col-sm-6">
                                    <ol class="breadcrumb float-sm-end">
                                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">
                                            Members List
                                        </li>
                                    </ol>
                                </div>
                            </div> <!--end::Row-->
                        </div> <!--end::Container-->
                         <div class="container-fluid">
                                             <div class="row"> <!--begin::Col-->
                                                     <div class="col-lg-3 col-6"> <!--begin::Small Box Widget 1-->
                            <div class="small-box text-bg-success">
                                <div class="inner">
                                    <h3>Paid</h3>
                                    <p>Members Who Paid Today</p>
                                </div> <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
                                </svg> <a href="memberlist.php?action=paid&employeeId=<?php echo $employeeId;?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i> </a>
                            </div> <!--end::Small Box Widget 1-->
                        </div> <!--end::Col-->

                         <div class="col-lg-3 col-6"> <!--begin::Small Box Widget 1-->
                            <div class="small-box text-bg-danger">
                                <div class="inner">
                                    <h3>Unpaid</h3>
                                    <p>Unpaid Members For Today</p>
                                </div> <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
                                </svg> <a href="memberlist.php?action=unpaid&employeeId=<?php echo $employeeId;?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i> </a>
                            </div> <!--end::Small Box Widget 1-->
                        </div> <!--end::Col-->
</div>
                                                <div class="card card-warning card-outline mb-4"> <!--begin::Header-->
                                                    <div class="card-header">
                                                        <div class="card-title">Search</div>
                                                    </div> <!--end::Header--> <!--begin::Form-->
                                                    <?php  $employeeId = $_GET['employeeId']; ?>
                                                    <form action="memberlist.php?employeeId=<?php echo $employeeId;?>" method="POST"> <!--begin::Body-->
                                                        <div class="card-body">
                                                            <div class="row mb-2">
                                                                <label for="search" class="col-sm-2 col-form-label">Member Name</label>
                                                                <div class="col-sm-3">
                                                                    <input type="text" class="form-control" id="search" name="search"> 
                                                                </div>
                                                                <div class="col-sm-1">
                                                                    <button type="submit" class="btn btn-warning">Search</button>
                                                                </div>
                                                            </div>
                                                            
                                                           
                                                            
                                                        </div> <!--end::Body--> <!--begin::Footer-->
                                                        <div class="card-footer"> </div> <!--end::Footer-->
                                                    </form> <!--end::Form-->
                                                </div> <!--end::Horizontal Form-->
                                            </div> <!-- /.card-header -->  
                    <div class="app-content"> <!--begin::Container-->
                        <div class="container-fluid"> <!--begin::Row-->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card mb-6">
                                        <div class="card-header">
                                            <h3 class="card-title">Members</h3>
                                            
                                            <div class="card-body">
                                                <table id="myTable" class="table table-bordered">
                                                   
                                                        <tr>
                                                            <th style="width: 2%" ></th>
                                                            <th style="width: 2%" onclick="sortTable(0)">#</th>
                                                            <th style="width: 15%" onclick="sortTable(1)">Member Name</th>                                                          
                                                            <th style="width: 28%">User Actions</th>
                                                            <th style="width: 45%">Member Actions</th>
                                                            <th style="width: 10%" onclick="sortTable(2)">Note</th>
                                                            <th style="width: 45%">Status</th>
                                                        </tr>
                                                   
                                                    <tbody>
                                                        <?php
                                                       
                                                         if (isset($_POST['search'])){
                                                             $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
                                                            if (gethostname() == "Spectre") {
                                                                $host =  "localhost";
                                                                $user = "root";
                                                                $pass = "";
                                                                $dbname = "gofdb";
                                                            } else {
                                                            $host = "localhost";
                                                                $user = "jeakadpz_admin";
                                                                $pass = 'V!d--$-l$yxU';
                                                                $dbname = "jeakadpz_gohDb";                                                        }
      
  
                                                            // Create connection
                                                            $conn = new mysqli($host, $user, $pass, $dbname);
                                            
                                                            // Check connection
                                                            if ($conn->connect_error) {
                                                                die("Connection failed: " . $conn->connect_error);
                                                            }
                                                        $employeeId = $_GET['employeeId'];
                                                      
                                                         $search = $_POST['search'] ?? '';
                                                        $sqlresult = "SELECT * FROM membertbl INNER JOIN membershipdata ON membertbl.memberId = membershipdata.memberId WHERE CONCAT_WS('', membertbl.firstName, membertbl.lastName) LIKE ?";
                                                       $stmt = $conn->prepare($sqlresult);
                                                        $searchTerm = "%" . $search . "%"; // To match any products containing the search term
                                                        $stmt->bind_param("s", $searchTerm);
                                            
                                                        $stmt->execute();
                                            
                                                        $result = $stmt->get_result();
                                                       
                                                        echo "<h2>Search Results</h2>";
                                            
                                                            if ($result->num_rows > 0) {                                                      
                                                       
                                                        $membercount = 0;
                                                       while ($row = $result->fetch_assoc()) {
                                                            echo "<tr>";
                                                            $membercount=$membercount+1;
                                                            echo "<td>".$membercount."</td>";
                                                            echo "<td>" . $row['memberId'] . "</td><td>";
                                                           getmembername($row['memberId']);
                                                          
                                                            echo " </td>";
                                                            echo "<td><a class=\"btn btn-primary btn-sm\" href=\"memberdetail.php?employeeId=".$employeeId."&memberId=" . $row['memberId'] . "\">View Member Details</a> <a class=\"btn btn-warning btn-sm\" href=\"memberedit.php?employeeId=".$employeeId."&memberId=" . $row['memberId'] . "\">Edit Information</a>";
                                                            if($_SESSION['userLevel'] ==1){ echo "<a class=\"btn btn-danger btn-sm\" href=\"memberdelete.php?memberId=" . $row['memberId'] . "\">Delete Member</a></td> "; };
                                                            echo "<td>";
                                                            if (checkmembership($row['memberId'])) {                                                               
                                                                echo " <a class=\"btn btn-success btn-sm\" href=\"membershipdetail.php?memberId=" . $row['memberId'] . "\">View Membership Info</a>";
                                                                echo " <a class=\"btn btn-warning btn-sm\" href=\"membershipdetailedit.php?memberId=" . $row['memberId'] . "\">Edit Membership Info</a>";
                                                                echo " <a class=\"btn btn-primary btn-sm\" href=\"memberpaymentlist.php?memberId=" . $row['memberId'] . "\">View Payment Schedule</a>";
                                                                echo " <a class=\"btn btn-danger btn-sm\" href=\"restructurepay.php?employeeId=".$employeeId."&action=restructure&memberId=" . $row['memberId'] . "\">Restructure Payment</a>";
                                                                echo " <a class=\"btn btn-success btn-sm\" href=\"paidpaymentlist.php?memberId=" . $row['memberId'] . "\">View Paid Payments</a>";
                                                            } else {
                                                                echo " <a class=\"btn btn-success btn-sm\" href=\"newmembership.php?memberId=" . $row['memberId'] . "\">Apply For Membership</a>";
                                                            }
                                                            ;
                                                            $status = getstatus($row['memberId']);
                                                            if($status=="Active"){
                                                                $text = '<h6 style="color:#42e55d;font-weight:bold;">'.$status.'</h6>';
                                                            }elseif($status=="Used"){
                                                                $text = '<h6 style="color:#ff0000;font-weight:bold;">'.$status.'</h6>';
                                                            }elseif($status=="Forfeited"){
                                                                $text = '<h6 style="color:#ff7800;font-weight:bold;">'.$status.'</h6>';
                                                            }elseif($status=="Restructured"){
                                                            $text = '<h6 style="color:#348aeb;font-weight:bold;">'.$status.'</h6>';
                                                            }else{
                                                                $text = '';
                                                            }
                                                            $note = getnote($row['memberId']);
                                                            echo "</td><td>".$note."</td><td>".$text."</td>";
                                                        
                                                          echo "</tr>";

                                                        };
                                                            } else {
                                                                echo "No results found.";
                                                            }
                                                            $stmt->close();
                                                            $conn->close();
                                                    }elseif((isset($_GET['employeeId']))&&(!isset($_GET['action']))){
                                                       $employeeId = $_GET['employeeId'];
                                                        include_once('../conn.php');
                                                        $sqlresult = "SELECT DISTINCT memberId FROM paymenttbl WHERE employeeId = $employeeId LIMIT $startAt, $perPage"; 
                                                        //$sqlresult = "SELECT  memberId FROM membershipdata WHERE referringId = $employeeId LIMIT $startAt, $perPage";                                                         
                                                        $results = $conn->query($sqlresult);
                                                        $membercount = 0;
                                                        while ($row = mysqli_fetch_array($results)) {
                                                            echo "<tr>";
                                                            $membercount=$membercount+1;
                                                            echo "<td>".$membercount."</td>";
                                                            echo "<td>" . $row['memberId'] . "</td><td>";
                                                           getmembername($row['memberId']);
                                                          
                                                            echo " </td>";
                                                            echo "<td><a class=\"btn btn-primary btn-sm\" href=\"memberdetail.php?employeeId=".$employeeId."&memberId=" . $row['memberId'] . "\">View Member Details</a> <a class=\"btn btn-warning btn-sm\" href=\"memberedit.php?employeeId=".$employeeId."&memberId=" . $row['memberId'] . "\">Edit Information</a>";
                                                            if($_SESSION['userLevel'] ==1){ echo "<a class=\"btn btn-danger btn-sm\" href=\"memberdelete.php?memberId=" . $row['memberId'] . "\">Delete Member</a></td> "; };
                                                            echo "<td>";
                                                            if (checkmembership($row['memberId'])) {                                                               
                                                                echo " <a class=\"btn btn-success btn-sm\" href=\"membershipdetail.php?memberId=" . $row['memberId'] . "\">View Membership Info</a>";
                                                                echo " <a class=\"btn btn-warning btn-sm\" href=\"membershipdetailedit.php?memberId=" . $row['memberId'] . "\">Edit Membership Info</a>";
                                                                echo " <a class=\"btn btn-primary btn-sm\" href=\"memberpaymentlist.php?memberId=" . $row['memberId'] . "\">View Payment Schedule</a>";
                                                                echo " <a class=\"btn btn-danger btn-sm\" href=\"restructurepay.php?employeeId=".$employeeId."&action=restructure&memberId=" . $row['memberId'] . "\">Restructure Payment</a>";
                                                                echo " <a class=\"btn btn-success btn-sm\" href=\"paidpaymentlist.php?memberId=" . $row['memberId'] . "\">View Paid Payments</a>";
                                                            } else {
                                                                echo " <a class=\"btn btn-success btn-sm\" href=\"newmembership.php?memberId=" . $row['memberId'] . "\">Apply For Membership</a>";
                                                            }
                                                            ;
                                                            $status = getstatus($row['memberId']);
                                                            if($status=="Active"){
                                                                $text = '<h6 style="color:#42e55d;font-weight:bold;">'.$status.'</h6>';
                                                            }elseif($status=="Used"){
                                                                $text = '<h6 style="color:#ff0000;font-weight:bold;">'.$status.'</h6>';
                                                            }elseif($status=="Forfeited"){
                                                                $text = '<h6 style="color:#ff7800;font-weight:bold;">'.$status.'</h6>';
                                                            }elseif($status=="Restructured"){
                                                            $text = '<h6 style="color:#348aeb;font-weight:bold;">'.$status.'</h6>';
                                                            }else{
                                                                $text = '';
                                                            }
                                                            $note = getnote($row['memberId']);
                                                            echo "</td><td>".$note."</td><td>".$text."</td>";
                                                        
                                                          echo "</tr>";

                                                        };
                                                    }elseif(isset($_GET['action'])){
                                                         if(isset($_GET['employeeId'])){
                                                       $employeeId = $_GET['employeeId'];
                                                         $action = $_GET['action'];
                                                        include_once('../conn.php');
                                                        $paymentdate = date('m/d/Y');
                                                        if($action=="paid"){
                                                        $sqlresult = "SELECT DISTINCT memberId FROM paymenttbl WHERE employeeId = $employeeId AND status = '$action' AND paymentDate = '$paymentdate' LIMIT $startAt, $perPage"; 
                                                        }
                                                        if($action=="unpaid"){
                                                         $sqlresult = "SELECT DISTINCT memberId FROM paymenttbl WHERE employeeId = $employeeId AND status = '$action' AND dueDate = '$paymentdate' LIMIT $startAt, $perPage"; 
                                                        }
                                                        //$sqlresult = "SELECT  memberId FROM membershipdata WHERE referringId = $employeeId LIMIT $startAt, $perPage";                                                         
                                                        $results = $conn->query($sqlresult);
                                                        $membercount = 0;
                                                        while ($row = mysqli_fetch_array($results)) {
                                                            echo "<tr>";
                                                            $membercount=$membercount+1;
                                                            echo "<td>".$membercount."</td>";
                                                            echo "<td>" . $row['memberId'] . "</td><td>";
                                                           getmembername($row['memberId']);
                                                          
                                                            echo " </td>";
                                                            echo "<td><a class=\"btn btn-primary btn-sm\" href=\"memberdetail.php?employeeId=".$employeeId."&memberId=" . $row['memberId'] . "\">View Member Details</a> <a class=\"btn btn-warning btn-sm\" href=\"memberedit.php?employeeId=".$employeeId."&memberId=" . $row['memberId'] . "\">Edit Information</a>";
                                                            if($_SESSION['userLevel'] ==1){ echo "<a class=\"btn btn-danger btn-sm\" href=\"memberdelete.php?memberId=" . $row['memberId'] . "\">Delete Member</a></td> "; };
                                                            echo "<td>";
                                                            if (checkmembership($row['memberId'])) {                                                               
                                                                echo " <a class=\"btn btn-success btn-sm\" href=\"membershipdetail.php?memberId=" . $row['memberId'] . "\">View Membership Info</a>";
                                                                echo " <a class=\"btn btn-warning btn-sm\" href=\"membershipdetailedit.php?memberId=" . $row['memberId'] . "\">Edit Membership Info</a>";
                                                                echo " <a class=\"btn btn-primary btn-sm\" href=\"memberpaymentlist.php?memberId=" . $row['memberId'] . "\">View Payment Schedule</a>";
                                                                echo " <a class=\"btn btn-danger btn-sm\" href=\"restructurepay.php?employeeId=".$employeeId."&action=restructure&memberId=" . $row['memberId'] . "\">Restructure Payment</a>";
                                                                echo " <a class=\"btn btn-success btn-sm\" href=\"paidpaymentlist.php?memberId=" . $row['memberId'] . "\">View Paid Payments</a>";
                                                            } else {
                                                                echo " <a class=\"btn btn-success btn-sm\" href=\"newmembership.php?memberId=" . $row['memberId'] . "\">Apply For Membership</a>";
                                                            }
                                                            ;
                                                            $status = getstatus($row['memberId']);
                                                            if($status=="Active"){
                                                                $text = '<h6 style="color:#42e55d;font-weight:bold;">'.$status.'</h6>';
                                                            }elseif($status=="Used"){
                                                                $text = '<h6 style="color:#ff0000;font-weight:bold;">'.$status.'</h6>';
                                                            }elseif($status=="Forfeited"){
                                                                $text = '<h6 style="color:#ff7800;font-weight:bold;">'.$status.'</h6>';
                                                            }elseif($status=="Restructured"){
                                                            $text = '<h6 style="color:#348aeb;font-weight:bold;">'.$status.'</h6>';
                                                            }else{
                                                                $text = '';
                                                            }
                                                             $note = getnote($row['memberId']);
                                                            echo "</td><td>".$note."</td><td>".$text."</td>";
                                                        
                                                          echo "</tr>";

                                                        };
                                                    }}
                                                        ?>
                                                    </tbody>
                                                </table>
                                                <script>
function sortTable(n) {
 
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
  table = document.getElementById("myTable");
  switching = true;
  //Set the sorting direction to ascending:
  dir = "asc"; 
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/
      if (dir == "asc") {
        if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      //Each time a switch is done, increase this count by 1:
      switchcount ++;      
    } else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && dir == "asc") {
        dir = "desc";
        switching = true;
      }
    }
  }
}
</script>
                                            </div> <!-- /.card-body -->
                                            <div class="card-footer clearfix">
                                            <a role="button"  class="btn btn-success" href="<?php echo $_SERVER['HTTP_REFERER']; ?>">Back To Coordinator List</a>
                                            <ul class="pagination pagination-sm m-0 float-end">
                                               <?php 
                                                echo $links;
                                                ?>
                                        
                                       </ul> 
                                            </div>
                                        </div> <!-- /.card -->

                                    </div> <!-- /.col -->

                                </div> <!--end::Row-->
                            </div> <!--end::Container-->
                        </div> <!--end::App Content-->
                </main> <!--end::App Main-->
                <?php
                include_once('footer.php');
                ?>
            </div> <!--end::App Wrapper--> <!--begin::Script--> <!--begin::Third Party Plugin(OverlayScrollbars)-->
            <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/browser/overlayscrollbars.browser.es6.min.js"
                integrity="sha256-H2VM7BKda+v2Z4+DRy69uknwxjyDRhszjXFhsL4gD3w=" crossorigin="anonymous"></script>
            <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
                integrity="sha256-whL0tQWoY1Ku1iskqPFvmZ+CHsvmRWx/PIoEvIeWh4I=" crossorigin="anonymous"></script>
            <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
                integrity="sha256-YMa+wAM6QkVyz999odX7lPRxkoYAan8suedu4k2Zur8=" crossorigin="anonymous"></script>
            <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
            <script src="../../../dist/js/adminlte.js"></script>
            <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
            <script>
                const SELECTOR_SIDEBAR_WRAPPER = ".sidebar-wrapper";
                const Default = {
                    scrollbarTheme: "os-theme-light",
                    scrollbarAutoHide: "leave",
                    scrollbarClickScroll: true,
                };
                document.addEventListener("DOMContentLoaded", function () {
                    const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
                    if (
                        sidebarWrapper &&
                        typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== "undefined"
                    ) {
                        OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                            scrollbars: {
                                theme: Default.scrollbarTheme,
                                autoHide: Default.scrollbarAutoHide,
                                clickScroll: Default.scrollbarClickScroll,
                            },
                        });
                    }
                });
            </script> <!--end::OverlayScrollbars Configure--> <!--end::Script-->
        </body><!--end::Body-->

        </html>
        <?php
    }
    ;
} else {
    echo "<script>alert('Error not logged in');</script>";
    header("Location: ../login.php");
}
;
?>