<?php
session_start();
if(isset( $_SESSION['username'])){
    if(isset( $_GET['memberId'])){
        $memberId=$_GET['memberId'];
      
        
        include_once('../conn.php');     
        $sql = "SELECT * FROM membertbl WHERE memberId ='".$memberId."'";
        $result = $conn->query($sql);        
        if ($result->num_rows > 0) {        
            while($row = $result->fetch_assoc()) {
                $fullName =$row["firstName"]." ".$row["middleName"]." ".$row["lastName"]." ". $row["suffix"];
                $cellPhone1 = $row["cellPhone1"];
                $cellPhone2 = $row["cellPhone2"];
                $birthDate = $row["birthDate"];
                $birthPlace = $row["birthPlace"];
                $age = $row["age"];
                $sex = $row["sex"];
                $civilStatus = $row["civilStatus"];
                $nationality = $row["nationality"];       
                $facebook = $row["facebook"];
                $address = $row["address"];
                $occupation = $row["occupation"];
                $employer = $row["employer"];
                $workAddress = $row["workAddress"];
                $workId = $row["workId"];    
                $note = $row["note"]; 
                $upload = $row["upload"];
                $status = $row["status"];                
            };
        } else {        
            header("Location: ../system/membertable.php");
        };

function checkmembership($memberId){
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
    $sql = "SELECT membershipId FROM membershipdata WHERE 	memberId ='".$memberId."'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      return true;
    };
};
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
                            <h3 class="mb-0">Member Detail</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                   Member Detail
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
                                    
                                    <h5 class="card-title h5 member-name"><?php echo $fullName; ?></h5>
                                </div> <!-- /.card-header -->
                                <div class="card-body">
                                <?php if($upload){ ?>
                                    <img style="max-width:150px; height:auto;margin:20px 20px;" src="uploads/<?php echo $upload; ?>" />
                                    <?php } ?>
                                  
                                    <ul class="list-group">
                                        <li class="list-group-item active">Personal Information</li>
                                        <li class="list-group-item"><table class="table table-bordered"><tr><td><p class="font-weight-bold">Address: </p><?php echo $address;?> </td></tr></table></li>
                                        <li class="list-group-item"><table class="table table-bordered"><tr><td><p class="font-weight-bold">Cell Phone 1: </p><?php echo $cellPhone1;?> </td><td><p class="font-weight-bold">Cell Phone 2:</p> <?php echo $cellPhone2;?> </td></tr></table></li>
                                   
                                        <li class="list-group-item"><table class="table table-bordered"><tr><td><p class="font-weight-bold">Birth Date: </p><?php echo $birthDate;?></td><td><p class="font-weight-bold">Birth Place:</p> <?php echo $birthPlace;?></td></tr></table></li>
                                       
                                        <li class="list-group-item"><table class="table table-bordered"><tr><td><p class="font-weight-bold">Age:</p> <?php echo $age;?></td><td><p class="font-weight-bold">Sex: </p><?php echo $sex;?></td><td><p class="font-weight-bold">Civil Status: </p><?php echo $civilStatus;?></td><td><p class="font-weight-bold">Nationality:</p> <?php echo $nationality;?></td><td><p class="font-weight-bold">Facebook Profile: </p> <?php echo $facebook;?></td></tr></table></li>
                                        <li class="list-group-item list-group-item-success">Employment Information</li>                                 
                                        <li class="list-group-item"><table class="table table-bordered"><tr><td><p class="font-weight-bold">Employer: </p><?php echo $employer;?></td><td><p class="font-weight-bold">Occupation: </p><?php echo $occupation;?></td><td><p class="font-weight-bold">Work ID No.:</p> <?php echo $workId;?></td></tr></table></li>
                                        <li class="list-group-item"><span><p class="font-weight-bold">Work Address: </p><?php echo $workAddress;?></span></li>
                                        <li class="list-group-item list-group-item-danger">Note</li>
                                        <li class="list-group-item"><span><p ><?php echo $note; ?> </p><?php echo $workAddress;?></span></li> 
                                        <li class="list-group-item ">Status</li>    
                                        <li class="list-group-item 
                                        <?php 
                                        if($status=="Active"){ echo "list-group-item-success";}; 
                                        if($status=="Used"){ echo "list-group-item-danger";}; 
                                        if($status=="Forfeited"){ echo "list-group-item-warning";}; 
                                        ?>
                                        "><h4 ><?php echo $status; ?> </h4></li>    
                                    </ul>
                                </div> <!-- /.card-body -->
                                <?php 
                                if(isset($_GET['employeeId']))
                                {
                                  $employeeId=$_GET['employeeId'];
                                  ?>
                                <div class="card-footer"> <a role="button"  class="btn btn-success" href="../system/memberlist.php?employeeId=<?php echo $employeeId;?>">Back To Member List</a>  <a role="button"  class="btn btn-warning" href="memberedit.php?memberId=<?php echo $memberId;?>">Edit Member Data</a>   </div>

                                <?php }else{
                                    ?>
                                <div class="card-footer"> <a role="button"  class="btn btn-success" onclick="javascript:history.go(-1)">Back To Member List</a>  <a role="button"  class="btn btn-warning" href="memberedit.php?memberId=<?php echo $memberId;?>">Edit Member Data</a>   </div>   
                               <?php
                                }
                        ?>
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