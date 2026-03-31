<?php
session_start();
if (isset($_POST['update'])){
    $memberId = $_POST['update'];
    $referringId = $_POST['referringId'];
    $beneficiaryFullName = $_POST['beneficiaryFullName'];
    $beneficiaryAge = $_POST['beneficiaryAge'];
    $beneficiaryRelationship = $_POST['beneficiaryRelationship'];
    $beneficiaryAddress = $_POST['beneficiaryAddress'];
    $sql = "UPDATE membershipdata SET beneficiaryFullName ='".$beneficiaryFullName."', beneficiaryAge ='".$beneficiaryAge."', beneficiaryRelationship ='".$beneficiaryRelationship."', beneficiaryAddress ='".$beneficiaryAddress."', referringId ='".$referringId."' WHERE  memberId =".$memberId;
    $sql2 = "UPDATE paymenttbl SET employeeId ='".$referringId."' WHERE  memberId =".$memberId;
                          
    include_once('../conn.php');    
    $result = $conn->query($sql2);       
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Membership Data Updated Successfully');</script>";        
        header("Location: ../system/membershipdetail.php?memberId=". $memberId);                   
    } else {
        echo "<script>alert('Error Updating Membership Data');</script>";
        header("Location: ../system/membershipdetailedit.php?memberId=". $memberId);                         
    };  


   
}else{
if(isset( $_SESSION['username'])){
   
    if(isset( $_GET['memberId'])){
        $memberId=$_GET['memberId'];
        include_once('../conn.php');     
        $sql = "SELECT * FROM membershipdata WHERE memberId ='".$memberId."'";
        $result = $conn->query($sql);        
        if ($result->num_rows > 0) {        
            while($row = $result->fetch_assoc()) {   
                $referringId  = $row["referringId"];   
                $membershipId = $row["membershipId"];          
                $applicationDate = $row["applicationDate"];
                $applicationFormNumber = $row["applicationFormNumber"];
                $membershipType = $row["membershipType"];
                $modeOfPayment = $row["modeOfPayment"];
                $paymentMethod = $row["paymentMethod"];
                
                $referringId = $row["referringId"];
                $beneficiaryFullName = $row["beneficiaryFullName"];       
                $beneficiaryAge = $row["beneficiaryAge"];
                $beneficiaryAddress = $row["beneficiaryAddress"];
                $beneficiaryRelationship = $row["beneficiaryRelationship"];                        
            };
        } else {        
           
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
                                    <h5 class="card-title h5 member-name"><?php echo getmembername($memberId); ?></h5>
                                </div> <!-- /.card-header -->
                                <div class="card-body">
                                <form action="restructurepay.php" method="POST">
                                    <ul class="list-group">
                                        <li class="list-group-item active">Membership Information</li>
                                        <li class="list-group-item"><table class="table table-bordered"><tr><td><p class="font-weight-bold">Application Date: </p><?php echo $applicationDate ;?> </td></tr></table></li>
                                        <li class="list-group-item"><table class="table table-bordered"><tr><td><p class="font-weight-bold">Application No.: </p><input type="text" class="form-control" id="applicationFormNumber" name="applicationFormNumber" value="<?php echo $applicationFormNumber;?>" required></td>
                                        <td><p class="font-weight-bold">Membership Type:</p>
                                      
                                            <input type="hidden" value="<?php echo $referringId; ?>" id="referringId" name="referringId" />
                                            <input type="hidden" value="<?php echo $membershipId; ?>" id="membershipId" name="membershipId" />
                                            <input type="hidden" value="<?php echo $referringId; ?>" id="emnployeeId" name="emnployeeId" />
                                            <input type="hidden" value="<?php echo $memberId; ?>" id="memberId" name="memberId" />
                                            <input type="hidden" value="<?php echo $modeOfPayment; ?>" id="modeOfPayment" name="modeOfPayment" />
                                            <input type="hidden" value="<?php echo $membershipType; ?>" id="updateType" name="updateType" />
                                            <input type="hidden" value="updateType" id="action" name="action" />
                                        <select class="form-control" id="membershipType" name="membershipType" >
                                            <option <?php if ($membershipType == "Silver"){ echo "Selected";};?> value="Silver">Silver</option>
                                            <option <?php if ($membershipType == "Gold"){ echo "Selected";};?> value="Gold">Gold</option>
                                        </select>
                                           
                                          
                                        
                                        </td><td> <br/> <button type="submit" class="btn btn-warning">Update Membership Type</button></td></tr> </form></table></li>
                                   
                                        <li class="list-group-item"><table class="table table-bordered"><tr><td><p class="font-weight-bold">Mode of Payment: </p><?php echo $modeOfPayment;?></td>
                                        <td><p class="font-weight-bold">Payment Method:</p> <?php echo $paymentMethod;?></td></tr></table></li>
                                       
                                        <li class="list-group-item"><table class="table table-bordered"><tr>
                                        <td>
                                        <form action="membershipdetailedit.php" method="POST">
                                        
                                            <input type="hidden" value="<?php echo $_GET['memberId'];?>" name="update" id="update">
                                        <p class="font-weight-bold">Referred By: </p>
                                        <select class="form-select" id="referringId" name="referringId" required>
                                        <option value="<?php echo $referringId;?>"><?php echo getemployeename($referringId);?></option>                                             
                                           <?php
                                            $sql = "SELECT * FROM employeetbl";
                                            $result = $conn->query($sql);                                            
                                            if ($result->num_rows > 0) {                                            
                                              while($row = $result->fetch_assoc()) {
                                                $employeeId = $row["employeeId"];
                                                $fullName = $row["fullName"];
                                               echo '<option value="'.$employeeId.'">'.$fullName.'</option>';                                                 
                                              };
                                            };
                                            ?>
                                            </select>     
                                       
                                       </tr></table></li>
                                        <li class="list-group-item list-group-item-success">Beneficiary Information</li>                                 
                                        <li class="list-group-item"><table class="table table-bordered">
                                    
                                            <tr>
                                            <td><p class="font-weight-bold">Beneficiary Name: </p><input type="text" class="form-control" id="beneficiaryFullName" name="beneficiaryFullName" value="<?php echo $beneficiaryFullName;?>" required>
                                            </td>
                                            <td><p class="font-weight-bold">Age: </p><input type="text" class="form-control" id="beneficiaryAge" name="beneficiaryAge" value="<?php echo $beneficiaryAge;?>" required></td>
                                            <td><p class="font-weight-bold">Relationship:</p><input type="text" class="form-control" id="beneficiaryRelationship" name="beneficiaryRelationship" value=" <?php echo $beneficiaryRelationship;?>" required></td></tr></table></li>
                                        <li class="list-group-item"><span><p class="font-weight-bold">Address: </p><input type="text" class="form-control" id="beneficiaryAddress" name="beneficiaryAddress" value="<?php echo $beneficiaryAddress;?>" required>
                                        <div class="valid-feedback">Looks good!</div></span></li>
                                        
                                    </ul>
                                </div> <!-- /.card-body -->
                                <div class="card-footer">   <a role="button"  class="btn btn-success" href="<?php echo $_SERVER['HTTP_REFERER']; ?>">Back To Member List</a>     <button type="submit" class="btn btn-warning">Update Information</button>
                                </form>
                                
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
}
?>