<?php
session_start();
function noMembers($employeeId){
   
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
     
        $sql="SELECT COUNT(DISTINCT memberId) as C FROM paymenttbl WHERE employeeId = $employeeId";
        $result=mysqli_query($conn,$sql);
if($result)
{
    while($row=mysqli_fetch_assoc($result))
    {
        return $row['C'];
    }       
}
       
    
};
if(isset( $_SESSION['username'])){ 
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
                            <h3 class="mb-0">Coordinator List</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                Coordinator List
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
                <div class="container-fluid">
                            <div class="col-md-12"> <!--begin::Quick Example-->
                                </div>

                                                <div class="card card-warning card-outline mb-4"> <!--begin::Header-->
                                                    <div class="card-header">
                                                        <div class="card-title">Search</div>
                                                        </div> <!--end::Header--> <!--begin::Form-->
                                                            <form action="coordinatortable.php" method="POST"> <!--begin::Body-->
                                                                <div class="card-body">
                                                                    <div class="row mb-2">
                                                                        <label for="search" class="col-sm-2 col-form-label">Coordinator Name</label>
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
                   
            </div> <!--end::App Content Header--> <!--begin::App Content-->
            <div class="app-content"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6">
                                <div class="card-header">
                                    <h3 class="card-title">Onward Philippines Coordinators</h3>
                                    
                                </div> <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="myTable" class="table table-bordered">
                                     
                                            <tr>
                                                <th style="width: 10px" onclick="sortTable(0)">#</th>
                                                <th onclick="sortTable(2)">Name</th>
                                                <th onclick="sortTable(3)">Cellphone</th>
                                                <th onclick="sortTable(4)">Address</th>                                                
                                              <?php //  <th onclick="sortTable(5)">Member Count</th> ?>
                                                <th onclick="sortTable(6)">Company ID No.</th>
                                                <th>Action</th>
                                            </tr>
                                       
                                        <tbody>
                                        <?php
                                          if (isset($_POST['search'])){

                                            include_once('../conn.php');
                                            $search = $_POST['search'] ?? '';
                                            $sqlresult = "SELECT * FROM employeetbl WHERE userLevel = 4 AND fullName LIKE ?";
                                          $stmt = $conn->prepare($sqlresult);
                                                        $searchTerm = "%" . $search . "%"; // To match any products containing the search term
                                                        $stmt->bind_param("s", $searchTerm);
                                            
                                                        $stmt->execute();
                                            
                                                        $result = $stmt->get_result();
                                            while ($row = $result->fetch_assoc()) {
                                               echo "<tr class=\"align-middle\">";
                                                echo "<td>" .$row['employeeId']."</td><td>".$row['fullName']."</td><td>".$row['phoneNumber']."</td><td>".$row['address']."</td>";
                                               
                                                //echo "<td>".noMembers($row['employeeId'])."</td>";
                                                echo "<td>".$row['currentId']."</td><td>";
                                                if($_SESSION['userLevel']<=3){                                
                                                    echo "<a class=\"btn btn-primary btn-sm\" href=\"employeedetail.php?employeeId=".$row['employeeId']."\">View</a> <a class=\"btn btn-warning btn-sm\" href=\"employeeedit.php?employeeId=".$row['employeeId']."\">Edit</a> <a class=\"btn btn-danger btn-sm\" href=\"employeedelete.php?employeeId=".$row['employeeId']."\">Delete</a> <a class=\"btn btn-success btn-sm\" href=\"memberlist.php?employeeId=".$row['employeeId']."\">View Members</a> ";
                                                }else{
                                                    echo "<i>You are not authorize to</i>";
                                                };
                                                echo "</td></tr>";       
                                            };}else{
                                      
                                            include_once('../conn.php');
                                            $sqlresult = "SELECT * FROM employeetbl WHERE userLevel = 4";
                                            $results = $conn->query($sqlresult);
                                            while ($row = mysqli_fetch_array($results)) {
                                               echo "<tr class=\"align-middle\">";
                                                echo "<td>" .$row['employeeId']."</td><td>".$row['fullName']."</td><td>".$row['phoneNumber']."</td><td>".$row['address']."</td>";
                                               
                                                //echo "<td>".noMembers($row['employeeId'])."</td>";
                                                echo "<td>".$row['currentId']."</td><td>";
                                                if($_SESSION['userLevel']<=3){                                
                                                    echo "<a class=\"btn btn-primary btn-sm\" href=\"employeedetail.php?employeeId=".$row['employeeId']."\">View</a> <a class=\"btn btn-warning btn-sm\" href=\"employeeedit.php?employeeId=".$row['employeeId']."\">Edit</a> <a class=\"btn btn-danger btn-sm\" href=\"employeedelete.php?employeeId=".$row['employeeId']."\">Delete</a> <a class=\"btn btn-success btn-sm\" href=\"memberlist.php?employeeId=".$row['employeeId']."\">View Members</a> ";
                                                }else{
                                                    echo "<i>You are not authorize to</i>";
                                                };
                                                echo "</td></tr>";       
                                            };};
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
                                <div class="card-footer clearfix"><a role="button"  class="btn btn-success" href="<?php echo $_SERVER['HTTP_REFERER']; ?>">Back</a> 
                                <?php /* <ul class="pagination pagination-sm m-0 float-end">
                                        <li class="page-item"> <a class="page-link" href="#">&laquo;</a> </li>
                                        <li class="page-item"> <a class="page-link" href="#">1</a> </li>
                                        <li class="page-item"> <a class="page-link" href="#">2</a> </li>
                                        <li class="page-item"> <a class="page-link" href="#">3</a> </li>
                                        <li class="page-item"> <a class="page-link" href="#">&raquo;</a> </li>
                                    </ul> */?>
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
    echo "<script>alert('Error not logged in');</script>"; 
    header("Location: ../login.php");
};
?>