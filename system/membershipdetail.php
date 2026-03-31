<?php
session_start();
if(isset( $_SESSION['username'])){
    if(isset( $_GET['memberId'])){
        $memberId=$_GET['memberId'];
        include_once('../conn.php');     
        $sql = "SELECT * FROM membershipdata WHERE memberId ='".$memberId."'";
        $result = $conn->query($sql);        
        if ($result->num_rows > 0) {        
            while($row = $result->fetch_assoc()) {  
                $membershipId =  $row["membershipId"];            
                $applicationDate = $row["applicationDate"];
                $applicationFormNumber = $row["applicationFormNumber"];
                $membershipType = $row["membershipType"];
                $modeOfPayment = $row["modeOfPayment"];
                $paymentMethod = $row["paymentMethod"];
                $status = $row["status"];
                $referringId = $row["referringId"];
                $beneficiaryFullName = $row["beneficiaryFullName"];       
                $beneficiaryAge = $row["beneficiaryAge"];
                $beneficiaryAddress = $row["beneficiaryAddress"];
                $beneficiaryRelationship = $row["beneficiaryRelationship"];                        
            };
        } else {        
            header("Location: ../system/membertable.php");
        };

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
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    };
    $sql = "SELECT * FROM membertbl WHERE 	memberId ='".$memberId."'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {               
            $fullName = $row["firstName"]." ".$row["middleName"]." ".$row["lastName"];
            return $fullName;
            };
    };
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
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    };
    $sql = "SELECT * FROM employeetbl WHERE employeeId ='".$employeeId."'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {               
            $fullName = $row["fullName"];
            return $fullName;
            };
    };
}
?>
<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->

<?php
include_once('head.php');
?>
 <!--begin::Body-->
<style>
    .font-weight-bold{
        font-weight:bold;

    }
    .member-name{
        font-weight:bold;
        margin-left:10px;
    }
</style>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> <!--begin::App Wrapper-->


    <div class="app-wrapper"> 
    <?php include_once('header.php'); ?>  
    <?php include_once('sidebar.php'); ?>
        
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Membership Detail</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                Membership Detail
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
                            <div class="card card-info card-outline mb-6">
                                <div class="card-header">
                                    <h5 class="card-title h5 member-name"><?php echo getmembername($memberId); ?></h5> <?php if ($status=='used'){
                                         ?> <p class="text-md-end fw-bolder text-danger"> USED MEMBERSHIP</p>
                                    <?php
                                }
                                ?>
                                </div> <!-- /.card-header -->
                                <div class="card-body">
                                    <ul class="list-group">
                                        <li class="list-group-item active">Membership Information</li>
                                        <li class="list-group-item"><table class="table table-bordered"><tr><td><p class="font-weight-bold">Application Date: </p><?php echo $applicationDate ;?> </td></tr></table></li>
                                        <li class="list-group-item"><table class="table table-bordered"><tr><td><p class="font-weight-bold">Application No.: </p><?php echo $applicationFormNumber;?> </td>
                                        <td><p class="font-weight-bold">Membership Type:</p> <?php echo $membershipType;?> </td></tr></table></li>
                                   
                                        <li class="list-group-item"><table class="table table-bordered"><tr><td><p class="font-weight-bold">Mode of Payment: </p><?php echo $modeOfPayment;?></td>
                                        <td><p class="font-weight-bold">Payment Method:</p> <?php echo $paymentMethod;?></td></tr></table></li>
                                       
                                        <li class="list-group-item"><table class="table table-bordered"><tr>
                                        <td><p class="font-weight-bold">Referred By: </p><?php echo getemployeename($referringId);?></td>
                                       </tr></table></li>
                                        <li class="list-group-item list-group-item-success">Beneficiary Information</li>                                 
                                        <li class="list-group-item"><table class="table table-bordered"><tr>
                                            <td><p class="font-weight-bold">Beneficiary Name: </p><?php echo $beneficiaryFullName;?></td>
                                            <td><p class="font-weight-bold">Age: </p><?php echo $beneficiaryAge;?></td>
                                            <td><p class="font-weight-bold">Relationship:</p> <?php echo $beneficiaryRelationship;?></td></tr></table></li>
                                        <li class="list-group-item"><span><p class="font-weight-bold">Address: </p><?php echo $beneficiaryAddress;?></span></li>
                                        
                                    </ul>
                                </div> <!-- /.card-body -->
                                <div class="card-footer">  <a role="button"  class="btn btn-success" href="<?php echo $_SERVER['HTTP_REFERER']; ?>">Back To Member List</a> 
                                <?php if ($status=='used'){
                                         ?> <a role="button"  class="btn btn-danger" href="usedmembership.php?membershipId=<?php echo $membershipId; ?>&memberId=<?php echo $memberId;?>&action=unuse"> Used Membership</a>
                                    <?php
                                }else{
                                    ?> <a role="button"  class="btn btn-warning" href="usedmembership.php?membershipId=<?php echo $membershipId; ?>&memberId=<?php echo $memberId;?>&action=use">Set as Used Membership</a>
                                    <?php
                                }
                                ?>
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
        header("Location: ../system/membertable.php");
    }
}else{
    header("Location: ../index.php");
}
?>