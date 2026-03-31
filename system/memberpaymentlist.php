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
                            <h3 class="mb-0">Member Payments List</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                Member Payments List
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
                                    <h3 class="card-title">Member Payment List</h3>
                                </div> <!-- /.card-header -->
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="width: 3%">#</th>
                                                <th style="width: 5%">Payment No</th>
                                                <th style="width: 20%">Member Name</th>
                                                <th style="width: 20%">Referring Agent / Employee</th>                                                
                                                <th style="width: 10%">Due Date</th>
                                                <th style="width: 10%">Payment Date</th>
                                                <th style="width: 10%">OR Number</th>
                                                <th style="width: 5%">Amount</th>
                                                <th style="width: 10%">Status</th>
                                               
                                               
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            include_once('../conn.php');
                                            $memberId = $_GET['memberId'];
                                            $sqlresult = "SELECT * FROM paymenttbl WHERE memberId ='".$memberId."' ORDER BY paymentId ASC";
                                            $results = $conn->query($sqlresult);
                                            $paymentNo=1;
                                            while ($row = mysqli_fetch_array($results)) {
                                               echo "<tr class=\"align-middle\">";
                                                echo "<td>" .$row['paymentId']."</td><td>".$paymentNo."<td>";
                                               
                                                  $paymentNo=$paymentNo+1;
                                                echo getmembername($row['memberId']);                                                
                                                echo "</td><td>";
                                                echo getemployeename($row['employeeId']); 
                                                                                                    
                                                echo "</td><td>".$row['dueDate']."</td><td>".$row['paymentDate']."</td><td>".$row['orNumber']."</td><td>".$row['amount']."</td>";
                                                if($row['status']=="unpaid"){
                                                    echo "<td><a class=\"btn btn-success btn-sm\" href=\"addpayment.php?paymentId=".$row['paymentId']."\">Pay Due Now</a></td></tr>";   
                                                    }else{
                                                    echo "<td><a class=\"btn btn-warning btn-sm\" href=\"editpayment.php?paymentId=".$row['paymentId']."\">Edit Payment</a></td></tr>";       
                                                    };         
                                                /*echo "<td><a class=\"btn btn-primary btn-sm\" href=\"memberdetail.php?memberId=".$row['memberId']."\">View Member Details</a> <a class=\"btn btn-warning btn-sm\" href=\"memberedit.php?memberId=".$row['memberId']."\">Edit Information</a> ";
                                                if (checkmembership($row['memberId'])){
                                                     echo " <a class=\"btn btn-success btn-sm\" href=\"viewmembership.php?memberId=".$row['memberId']."\">View Membership Info</a>";
                                                    
                                                    }else{
                                                      echo " <a class=\"btn btn-success btn-sm\" href=\"newmembership.php?memberId=".$row['memberId']."\">Apply For Membership</a>";
                                                    };
                                               echo " <a class=\"btn btn-danger btn-sm\" href=\"memberdelete.php?memberId=".$row['memberId']."\">Delete Member</a></td></tr>";                                              
                                               
                                                }*/
                                            };
                                                ?>
                                        </tbody>
                                    </table>
                                </div> <!-- /.card-body -->
                                <div class="card-footer clearfix">
                                <a role="button"  class="btn btn-success" href="<?php echo $_SERVER['HTTP_REFERER']; ?>">Back To Member List</a>  
                                <?php /*    <ul class="pagination pagination-sm m-0 float-end">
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
