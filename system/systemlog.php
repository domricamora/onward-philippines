<?php
//include_once('headfunctions.php');
session_start();
if(isset( $_SESSION['username'])){
    if($_SESSION['userLevel']==1){
   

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
                            <h3 class="mb-0">System Log</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                               Employees Log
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
                                    <h3 class="card-title"><a  class="btn btn-primary" href="systemlog.php?dateRange=daily">Daily Log Report</a> 
                                    <a  class="btn btn-primary" href="systemlog.php?dateRange=weekly">Weekly Log Report</a>                                   
                                    <a  class="btn btn-primary" href="systemlog.php?dateRange=monthly">Monthly Log Report</a> 
                                    <a  class="btn btn-primary" href="systemlog.php?dateRange=yearly">Yearly Log Report</a> </h3>
                                </div> <!-- /.card-header -->
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="width: 10%">Log Id</th>
                                                <th style="width: 30%">Employee Name</th>
                                                <th style="width: 20%">Time</th>
                                                <th style="width: 20%">Date</th>
                                                <th style="width: 20%">Action</th>
                                              
                                               
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            include_once('../conn.php');
                                            if (isset($_GET['dateRange'])){
                                            $dateRange= $_GET['dateRange'];
                                            if($dateRange == "daily"){
                                                $paymentDate = date('m/d/Y');
                                                $sqlresult = "SELECT * FROM systemlog WHERE date = '$paymentDate'";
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
                                                $sqlresult = "SELECT * FROM systemlog WHERE date = '$day1' OR  date = '$day2' OR  date = '$day3' OR  date = '$day4' OR  date = '$day5' OR  date = '$day6' OR  date = '$day7' ";
                                            };
                                            if($dateRange == "monthly"){
                                                $month = date('m');
                                                $year = date('Y');
                                                $sqlresult = "SELECT * FROM systemlog WHERE date LIKE '$month%$year' ";
                                            };
                                            if($dateRange == "yearly"){                                               
                                                $year = date('Y');
                                                $sqlresult = "SELECT * FROM systemlog WHERE date LIKE '%$year' ";
                                            };
                                            
                                            }else{
                                                $paymentDate = date('m/d/Y');
                                                $sqlresult = "SELECT * FROM systemlog WHERE date LIKE '$paymentDate'";
                                            };
                                            
                                            $results = $conn->query($sqlresult);
                                            $total = 0;
                                            while ($row = mysqli_fetch_array($results)) {
                                               echo "<tr class=\"align-middle\">";
                                                echo "<td>" .$row['logId']."</td><td>";
                                                 echo($row['name']); 
                                                  echo "</td><td>";     
                                                echo($row['date']);                                                
                                                echo "</td><td>";
                                                echo ($row['time']);                                                
                                                echo "</td><td>".$row['action']."</td>";
                                               
                                               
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
    };
} else {
    header("Location: ../login.php");
};
?>
