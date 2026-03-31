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
 $query = "SELECT  COUNT(DISTINCT memberId) as total FROM paymenttbl";   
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
        ? "<li class=\"page-item active\"><a class=\"page-link\" href='coordinatorards.php?employeeId=$employeeId&page=$i'>$i</a></li>"
        : "$page ";

    }else{
  $links .= ($i != $page ) 
            ? "<li class=\"page-item \"><a class=\"page-link\" href='coordinatorards.php?employeeId=$employeeId&page=$i'>$i</a></li>"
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
    function checkcommission($memberId,$paidAmount){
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
         $month = date('m');
         $year = date('Y');
        $sqlresult="SELECT payAgent, count(memberId) as count FROM paymenttbl WHERE memberId = $memberId AND status = 'paid' GROUP BY payAgent";
         $results = $conn->query($sqlresult);
         while ($row = mysqli_fetch_array($results)) { 
            $count = $row["count"]; 
            if($row["payAgent"]=="Coordinator"){
            if($count<=12){
                $commission = $paidAmount * .50;
                return $commission;
            } else {
                 $commission = $paidAmount * .25;
                return $commission;
            }}else{
                 $commission = 0;
                return $commission;
            }
             
            };

    }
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
                                    <h3 class="mb-0"><?php getemployeename($_GET['employeeId']);?>'s ARDS</h3>
                                </div>
                                <div class="col-sm-6">
                                    <ol class="breadcrumb float-sm-end">
                                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">
                                            ARDS
                                        </li>
                                    </ol>
                                </div>
                            </div> <!--end::Row-->
                        </div> <!--end::Container-->
                        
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
                                                            <th style="width: 2%" onclick="sortTable(0)">#</th>
                                                            <th style="width: 25%" onclick="sortTable(1)">Member Name</th>   
                                                             <th style="width: 15%">Due Date</th>                                                       
                                                            <th style="width: 15%">Payment Date</th>
                                                            <th style="width: 20%">Pay Agent</th>
                                                            <th style="width: 10%">Amount Paid</th>
                                                            <th style="width: 10%">Commission</th>
                                                             <th style="width: 10%">Net</th>
                                                        </tr>
                                                   
                                                    <tbody>
                                                        <?php
                                                         if(isset($_GET['employeeId'])){
                                                       $employeeId = $_GET['employeeId'];
                                                        include_once('../conn.php');
                                                        $year = date('Y');
                                                        $month = date('m');   
                                                        $sqlresult = "SELECT * FROM paymenttbl WHERE employeeId = $employeeId AND dueDate LIKE '$month%$year' AND status = 'paid' ";                                                        
                                                        $results = $conn->query($sqlresult);
                                                        while ($row = mysqli_fetch_array($results)) {
                                                            echo "<tr>";
                                                            echo "<td>" . $row['memberId'] . "</td><td>";
                                                           getmembername($row['memberId']);
                                                          
                                                            echo " </td>";
                                                            echo "<td>".$row['dueDate']."</td>";
                                                             echo "<td>".$row['paymentDate']."</td>";
                                                             echo "<td>".$row['payAgent']."</td>";
                                                             echo "<td>".$row['amount']."</td>";
                                                             echo "<td>". checkcommission($row['memberId'],$row['amount'])."</td>";
                                                             echo "<td>";
                                                             $net = $row['amount']-checkcommission($row['memberId'],$row['amount']);
                                                             echo $net;
                                                             echo "</td></tr>";
                                                          

                                                        };
                                                    }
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