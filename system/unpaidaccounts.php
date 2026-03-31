<?php
//include_once('headfunctions.php');


session_start();
if(isset( $_SESSION['username'])){
   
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

    function getpaidtotal($membershipId	){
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
     
        $sql = "SELECT SUM(amount) AS count 
        FROM paymenttbl WHERE memberId = $membershipId and status ='paid'";

        $result = $conn->query($sql);

        $sumResult = mysqli_fetch_array($result);
        $total = $sumResult['count'];
        echo $total;
        };
    
?>
<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->

<?php
include_once('head.php');
?>
 <!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> <!--begin::App Wrapper-->
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script>
$(function() {
  $('input[name="setDueDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    minYear: 1901,
    maxYear: 2100
  }, function(start, end, label) {
    var years = moment().diff(start, 'years');
    $('#age').val(years);
    
  });
});
</script>

    <div class="app-wrapper"> 
    <?php include_once('header.php'); ?>  
    <?php include_once('sidebar.php'); ?>
        
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Unpaid Accounts</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                Unpaid Accounts
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content Header--> <!--begin::App Content-->
            <div class="app-content"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                          
                    <div class="card mb-4">
                                <div class="card-header border-0">
                               
                                             
                                    <div class="card-tools"> <a href="#" class="btn btn-tool btn-sm"> <i class="bi bi-download"></i> </a> <a href="#" class="btn btn-tool btn-sm"> <i class="bi bi-list"></i> </a> </div>
                                </div>
                                <div class="card-body table-responsive p-0">
                                    <table class="table table-striped align-middle">
                                        <thead>
                                            <tr>
                                                <th><a href="unpaidaccounts.php?sortby=memberId">Member Id</a></th>
                                                <th>Name</th>
                                                <th>Due Amount</th>
                                                <th><a href="unpaidaccounts.php?sortby=dueDate">Due Date</a></th>
                                                <th>Paid Amount</th>
                                                <th>Pay Now</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                         
                                         include_once('../conn.php');
                                         if (isset($_GET['sortby'])){
                                            if ($_GET['sortby']=="dueDate"){
                                                $sqlresult = "SELECT * FROM paymenttbl WHERE  status = 'unpaid' ORDER BY 'dueDate'";
                                            }
                                            if ($_GET['sortby']=="memberId"){
                                                $sqlresult = "SELECT * FROM paymenttbl WHERE  status = 'unpaid' ORDER BY 'memberId'";
                                            }
                                         }else{
                                            $sqlresult = "SELECT * FROM paymenttbl WHERE  status = 'unpaid'"; 
                                        }


                                            
                                           
                                            $results = $conn->query($sqlresult);                                            
                                            while ($row = mysqli_fetch_array($results)) {
                                                echo "<tr class=\"align-middle\">";
                                                echo "<td>" .$row['memberId']."</td><td>";
                                                echo getmembername($row['memberId']);                                                
                                                echo "</td><td>";
                                                echo $row['amount'];
                                                echo "</td><td>";
                                                echo $row['dueDate'];
                                                echo "</td>";
                                                echo "</td><td>";
                                                getpaidtotal($row['membershipId']);
                                                echo "</td>";
                                                if($row['status']=="unpaid"){
                                                echo "<td><a class=\"btn btn-success btn-sm\" href=\"addpayment.php?paymentId=".$row['paymentId']."\">Pay Now</a></td></tr>";   
                                                }else{
                                                echo "<td>Paid</td></tr>";       
                                                };   
                                                                                      
                                            
                                         };                                        
                                            
                                           
                                        ?>
                                        
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            
                       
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
