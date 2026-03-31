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
        $fullName = $row["firstName"]."  ".$row["lastName"];   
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
                            <h3 class="mb-0">Payments List</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                Payments List
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content Header--> <!--begin::App Content-->
            <div class="app-content"> <!--begin::Container-->
                <div class="container-fluid">
                    <h4 class="mb-2">Per Agent</h4>
                   
                    <div class="row g-4 mb-4">
                        <?php
                        
                         include_once('../conn.php');
                         $sqlresult = "SELECT * FROM employeetbl";
                         $results = $conn->query($sqlresult);
                         while ($row = mysqli_fetch_array($results)) {

                        ?>  
                       
                        <div class="col-md-4">
                            <div class="card card-success">
                                <div class="card-header">
                                    <h3 class="card-title"><?php echo $row['fullName'];?></h3>
                                    <div class="card-tools"> <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse"> <i data-lte-icon="expand" class="bi bi-plus-lg"></i> <i data-lte-icon="collapse" class="bi bi-dash-lg"></i> </button> </div> <!-- /.card-tools -->
                                </div> <!-- /.card-header -->
                                <div class="card-body">
                                    <table>
                                    <?php
                                      include_once('../conn.php');
                                      echo "<tr><td style=\"width: 5%\">#</td><td style=\"width: 30%\">Date</td><td style=\"width: 15ds%\">Amt.</td><td style=\"width: 50%\">Member Name</td></tr>";
                                      $sql = "SELECT * FROM paymenttbl WHERE status = 'paid' AND employeeId =".$row['employeeId'];
                                      $result = $conn->query($sql);
                                      while ($rows = mysqli_fetch_array($result)) {
                                      
                                            echo "<tr><td>".$rows['paymentId']."</td>";
                                            echo "<td>".$rows['dueDate']."</td>";
                                            echo "<td>".$rows['amount']."</td><td>";
                                            echo "<a href=\"memberpaymentlist.php?memberId=".$rows['memberId']."\">";
                                            getmembername($rows['memberId']);
                                            echo "</a></td></tr>";
                                      }
                                      ?>


                                    </table>
                                </div> <!-- /.card-body -->
                            </div> <!-- /.card -->
                        </div> <!-- /.col -->
                        <!-- /.col -->
                       <?php
                    };
                    ?>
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
    <script src="dist/js/adminlte.js"></script> <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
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
