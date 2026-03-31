<?php
session_start();
if(isset($_SESSION['username'])){
    if($_SESSION['userLevel']==1){ 
        if(isset($_GET['employeeId'])){
            $employeeId=$_GET['employeeId'];
            include_once('../conn.php');     
            $sql = "SELECT * FROM employeetbl WHERE employeeId ='".$employeeId."'";
            $result = $conn->query($sql);        
            if ($result->num_rows > 0) {        
                while($row = $result->fetch_assoc()) {
                    $fullName =$row["fullName"];
                    $phoneNumber = $row["phoneNumber"];
                    $address = $row["address"];
                    $userLevel = $row["userLevel"];
                    $position = $row["position"];
                    $currentId = $row["currentId"];
                    $username = $row["username"];
                    $password = $row["password"];
                    $dateRegistered = $row["dateRegistered"];
                    $upload = $row["upload"];   
                }; 
            };
        };     
        if($_POST){
            if($_POST["formname"]=="editemployee"){
                //$password = password_hash($_POST["password"], PASSWORD_DEFAULT);
                $employeeId = $_POST["employeeId"];
                $fullName =$_POST["fullName"];
                $phoneNumber = $_POST["phoneNumber"];
                $address = $_POST["address"];
                $userLevel = $_POST["userLevel"];
                $position = $_POST["position"];
                $currentId = $_POST["currentId"];
                $username = $_POST["username"];
                $dateRegistered = $_POST["dateRegistered"];  
                         
                $sql = "UPDATE employeetbl SET fullName ='".$fullName."', phoneNumber ='".$phoneNumber."', address ='".$address."', userLevel ='".$userLevel."', position ='".$position."', currentId ='".$currentId."', username ='".$username."', dateRegistered ='".$dateRegistered."' WHERE  employeeId =".$employeeId;
                include_once('../conn.php');   
                        if ($conn->query($sql) === TRUE) {
                            header("Location: ../system/employeedetail.php?employeeId=".$employeeId);
                            //echo "<script>alert('Employee Data Updated Successfully');</script>";                           
                        } else {
                            echo "<script>alert('Error Updateting Employee Data');</script>";
                        };                               
            };
        };
    };
};
?>
<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->
<?php
include_once('head.php');
?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
  
<script>
$(function() {
  $('input[name="dateRegistered"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    minYear: 1901,
    maxYear: parseInt(moment().format('YYYY'),10)
  }, function(start, end, label) {
    var years = moment().diff(start, 'years');
    $('#age').val(years);
    
  });
});
</script>
    <!--begin::App Wrapper-->
    <div class="app-wrapper"> 

        <?php include_once('header.php'); ?>  
        <?php include_once('sidebar.php'); ?>
        
        <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                    <div class="col-sm-6">
                            <h3 class="mb-0">Edit Coordinator Details</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                 Edit Coordinator Details
                                </li>
                            </ol>
                        </div>
                    <div class="col-md-12"> <!--begin::Add new member-->
                            <div class="card card-info card-outline mb-4"> <!--begin::Header-->
                                <div class="card-header">
                                    <div class="card-title">Edit Coordinator Record</div>
                                </div> <!--end::Header--> <!--begin::Form-->
                                <div class="row g-3">
                                <div class="col-md-4" style="margin:20px;">

                            
                                <form action="upload2.php" method="post" enctype="multipart/form-data">
                                    Select image to upload:
                                    <input type="file" name="fileToUpload" id="fileToUpload">
                                    <input type="submit" value="Upload Image" name="submit">
                                    <input type="hidden" value="<?php echo  $employeeId; ?>" name="id" id="id" />
                                    </form>
</div>
                                </div>
                                <form action="employeeedit.php" method="post" class="needs-validation" novalidate enctype="multipart/form-data"> <!--begin::Body-->
                                <input type="hidden" id="formname" name="formname" value="editemployee" />
                                <input type="hidden" id="employeeId" name="employeeId" value="<?php echo $employeeId; ?>" />
                                    <div class="card-body"> <!--begin::Row-->
                                    <div class="row g-3">
                                    <?php if($upload){ ?><div class="col-md-2">
                                    <div class="col-md-2">
                                    <img style="max-width:150px; height:auto;margin:20px 20px;" src="uploads/<?php echo $upload; ?>" />
                                    </div>
                                    <?php } ?>
                                   
                                    </div>
                                        <div class="row g-3"> <!--begin::Col-->
                                            <div class="col-md-8"> <label for="fullName" class="form-label">Full Name</label> <input type="text" class="form-control" id="fullName" name="fullName" value="<?php echo $fullName; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> 
                                            <!--begin::Col-->
                                            <div class="col-md-4"> <label for="phoneNumber" class="form-label">Phone Number</label> <input type="text" class="form-control" id="phoneNumber" name="phoneNumber" value="<?php echo $phoneNumber; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> 
                                            <div class="col-md-12"> <label for="address" class="form-label">Address</label> <input type="text" class="form-control" id="address" name="address" value="<?php echo $address; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> 
                                            <!--begin::Col-->
                                            <div class="col-md-4"> <label for="userLevel" class="form-label">User Level</label> 
                                            <select class="form-select" id="userLevel" name="userLevel" required>                                                   
                                                    <option <?php if ($userLevel == "1"){ echo "selected"; };?> value="1">Administrator</option>
                                                    <option <?php if ($userLevel == "2"){ echo "selected"; };?> value="2">Office Manager</option>
                                                    <option <?php if ($userLevel == "2.5"){ echo "selected"; };?> value="2.5">Teller</option>
                                                    <option <?php if ($userLevel == "3"){ echo "selected"; };?> value="3">Clerk</option>
                                                    <option <?php if ($userLevel == "4"){ echo "selected"; };?> value="4">Coordinator</option>
                                                    
                                            </select>
                                            <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--><!--begin::Col-->
                                            <div class="col-md-4"> <label for="position" class="form-label">Position / Job Title</label> <input type="text" class="form-control" id="position" name="position" value="<?php echo $position; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                            <!--begin::Col-->
                                            <div class="col-md-4"> <label for="currentId" class="form-label">Office ID Number</label> <input type="text" class="form-control" id="currentId" name="currentId" value="<?php echo $currentId; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> 


                                            <!--begin::Col-->
                                            <div class="col-md-4"> <label for="username" class="form-label">Username</label> <input type="text" class="form-control" id="username" name="username" value="<?php echo $username; ?>" readonly>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                            <!--begin::Col-->
                                            <?php /*
                                            <div class="col-md-4"> <label for="password" class="form-label">Password</label> <input type="password" class="form-control" id="password" name="password" value="<?php echo $password; ?>" >
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> */ ?><!--end::Col--> 
                                            <div class="col-md-3">
                                            <label for="dateRegistered" class="form-label">Registration Date</label>  
                                            <input type="text" class="form-control" id="dateRegistered"  name="dateRegistered" value="<?php echo $dateRegistered; ?>" required />                                                                              
                                            </div> <!--end::Col-->

                                           

                                            
                                           
                                            <div class="col-12">
                                                <div class="form-check"> <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required> <label class="form-check-label" for="invalidCheck">
                                                        I agree that all information entered herein are true and correct
                                                    </label>
                                                    <div class="invalid-feedback">
                                                        You must agree before submitting.
                                                    </div>
                                                </div>
                                            </div> <!--end::Col-->
                                        </div> <!--end::Row-->
                                    </div> <!--end::Body--> <!--begin::Footer-->
                                    <div class="card-footer"> <button class="btn btn-info" name="submit" type="submit" value="submit">Update Employee Information</button> </div> <!--end::Footer-->
                                </form> <!--end::Form--> <!--begin::JavaScript-->
                                <script>
                                    // Example starter JavaScript for disabling form submissions if there are invalid fields
                                    (() => {
                                        "use strict";

                                        // Fetch all the forms we want to apply custom Bootstrap validation styles to
                                        const forms =
                                            document.querySelectorAll(".needs-validation");

                                        // Loop over them and prevent submission
                                        Array.from(forms).forEach((form) => {
                                            form.addEventListener(
                                                "submit",
                                                (event) => {
                                                    if (!form.checkValidity()) {
                                                        event.preventDefault();
                                                        event.stopPropagation();
                                                    }

                                                    form.classList.add("was-validated");
                                                },
                                                false
                                            );
                                        });
                                    })();
                                </script> <!--end::JavaScript-->
                            </div> <!--end::Form Validation-->
                        </div>
                        
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content Header--> <!--begin::App Content-->
           
        </main> <!--end::App Main--> <!--begin::Footer-->
        <?php
        include_once('footer.php');
        ?> <!--end::Footer-->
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
