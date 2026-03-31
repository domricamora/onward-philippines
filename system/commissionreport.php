<?php
//include_once('headfunctions.php');
session_start();
if(isset( $_SESSION['username'])){


    function gettotalpayments($memberId){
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

        $sqlresult = "SELECT COUNT(*) AS numberofrecords FROM paymenttbl WHERE memberId = $memberId AND status = 'paid'" ;
 $result = $conn->query($sqlresult);
          
          if ($result->num_rows > 0) {
          
            while($row = $result->fetch_assoc()) {    
              return $row["numberofrecords"];   
             
            }

    }
}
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
        $fullName = $row["firstName"]." ".$row["middleName"]." ".$row["lastName"];   
        echo $fullName;       
        };
      
    };


?>
<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->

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
                            <h3 class="mb-0">Sales Report</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                Sales Report
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content Header--> <!--begin::App Content-->
            <div class="app-content"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6">
                                <div class="card-header">
                                    <h3 class="card-title"><a  class="btn btn-primary" href="commissionreport.php?dateRange=daily">Daily Sales Report</a> 
                                    <a  class="btn btn-primary" href="commissionreport.php?dateRange=weekly">Weekly Sales Report</a>                                   
                                    <a  class="btn btn-primary" href="commissionreport.php?dateRange=monthly">Monthly Sales Report</a> 
                                    <a  class="btn btn-primary" href="commissionreport.php?dateRange=yearly">Yearly Sales Report</a> </h3>
                                </div> <!-- /.card-header -->
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="width: 5%">#</th>
                                                <th style="width: 20%">Member Name</th>
                                                <th style="width: 20%">Referring Agent / Employee</th>
                                                 <th style="width: 5%">Agent Commission</th>                                              
                                                <th style="width: 10%">Payment Date</th>
                                                <th style="width: 5%">No. of Payments</th>
                                                <th style="width: 5%">Amount</th>
                                                 <th style="width: 20%">Processed By</th>


                                               
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            include_once('../conn.php');
                                            if (isset($_GET['dateRange'])){
                                            $dateRange= $_GET['dateRange'];
                                            if($dateRange == "daily"){
                                                $paymentDate = date('m/d/Y');
                                                $sqlresult = "SELECT * FROM paymenttbl WHERE paymentDate = '$paymentDate' AND status ='paid'";
                                            };
                                            if($dateRange == "weekly"){
                                                $paymentDate = date('m/d/Y');
                                                $day1 = date('m/d/Y', strtotime('-6 day', strtotime($paymentDate)));
                                                $day2 = date('m/d/Y', strtotime('-5 day', strtotime($paymentDate)));
                                                $day3 = date('m/d/Y', strtotime('-4 day', strtotime($paymentDate)));
                                                $day4 = date('m/d/Y', strtotime('-3 day', strtotime($paymentDate)));
                                                $day5 = date('m/d/Y', strtotime('-2 day', strtotime($paymentDate)));
                                                $day6 = date('m/d/Y', strtotime('-1 day', strtotime($paymentDate)));
                                                $day7 = date('m/d/Y');
                                                $sqlresult = "SELECT * FROM paymenttbl WHERE paymentDate = '$day1' OR  paymentDate = '$day2' OR  paymentDate = '$day3' OR  paymentDate = '$day4' OR  paymentDate = '$day5' OR  paymentDate = '$day6' OR  paymentDate = '$day7' AND status ='paid'";
                                            };
                                            if($dateRange == "monthly"){
                                                $month = date('m');
                                                $year = date('Y');
                                                $sqlresult = "SELECT * FROM paymenttbl WHERE paymentDate LIKE '$month%$year' AND status ='paid'";
                                            };
                                            if($dateRange == "yearly"){                                               
                                                $year = date('Y');
                                                $sqlresult = "SELECT * FROM paymenttbl WHERE paymentDate LIKE '%$year' AND status ='paid'";
                                            };
                                            
                                            }else{
                                             
                                             $paymentDate = date('m/d/Y');
                                       
                                           $sqlresult = "SELECT * FROM paymenttbl WHERE status = 'paid' AND paymentDate  LIKE '$paymentDate' ";}

                                            $results = $conn->query($sqlresult);
                                            $total = 0;
                                            while ($row = mysqli_fetch_array($results)) {
                                               echo "<tr class=\"align-middle\">";
                                                echo "<td>" .$row['memberId']."</td><td>";
                                                echo getmembername($row['memberId']);                                                
                                                echo "</td><td>";
                                                echo getemployeename($row['employeeId']);    
                                                echo "</td><td>";
                                                $totalpayments =  gettotalpayments($row['memberId']);
                                                if($totalpayments<=12){
                                                    $agentcommission = .50;
                                                }
                                                 if($totalpayments>=13){
                                                    $agentcommission = .25;
                                                }
                                                $commission = $row['amount']*$agentcommission;
                                                echo $commission;                                        
                                                echo "</td>" ;                                           
                                                echo "<td>".$row['paymentDate']."</td>";
                                                echo "<td>";
                                                echo $totalpayments;
                                                echo "</td><td>".$row['amount']."</td>";
                                                echo "</td><td>".$row['processedby']."</td>";
                                                $total = $total + $row['amount'];
                                               
                                            };
                                            echo "<tr><td colspan=\"6\" align=\"right\">Total</td><td>".$total."</td></tr>"
                                                ?>

                                        </tbody>
                                    </table>
                                </div> <!-- /.card-body -->
                                <div class="card-footer clearfix">
                                   <?php /* <ul class="pagination pagination-sm m-0 float-end">
                                        <li class="page-item"> <a class="page-link" href="#">&laquo;</a> </li>
                                        <li class="page-item"> <a class="page-link" href="#">1</a> </li>
                                        <li class="page-item"> <a class="page-link" href="#">2</a> </li>
                                        <li class="page-item"> <a class="page-link" href="#">3</a> </li>
                                        <li class="page-item"> <a class="page-link" href="#">&raquo;</a> </li>
                                    </ul>*/?>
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
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/browser/overlayscrollbars.browser.es6.min.js" integrity="sha256-H2VM7BKda+v2Z4+DRy69uknwxjyDRhszjXFhsL4gD3w=" crossorigin="anonymous"></script> <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha256-whL0tQWoY1Ku1iskqPFvmZ+CHsvmRWx/PIoEvIeWh4I=" crossorigin="anonymous"></script> <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha256-YMa+wAM6QkVyz999odX7lPRxkoYAan8suedu4k2Zur8=" crossorigin="anonymous"></script> <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="../../../dist/js/adminlte.js"></script> <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
        const SELECTOR_SIDEBAR_WRAPPER = ".sidebar-wrapper";
        const Default = {
            scrollbarTheme: "os-theme-light",
            scrollbarAutoHide: "leave",
            scrollbarClickScroll: true,
        };
        document.addEventListener("DOMContentLoaded", function() {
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
} else {
    header("Location: ../login.php");
};
?>
