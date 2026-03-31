<?php
session_start();
if(isset( $_SESSION['username'])){
    if($_SESSION['userLevel']<=3){
        if($_POST){
            if($_POST["formname"]=="addnewmember"){
                 include('../conn.php');
                   $fname = $_POST["firstName"];
                   $mname = $_POST["middleName"];
                   $lname = $_POST["lastName"];
                 $sqlsearch="SELECT * FROM membertbl WHERE firstName = '$fname' AND middleName = '$mname' AND lastName = '$lname'";
               
                 $results = $conn->query($sqlsearch);                                            
                while ($row = mysqli_fetch_array($results)) {
                 $exist = 1;                             
               
                }
                if($exist==1)
                    {
                        
                        
                      ?><script>alert("Name Exists In Database");
                            setTimeout("location.href = 'newmember.php';", 1500);
                        </script>
                        <?php 
         
                    }else{
               
                $sql = "INSERT INTO membertbl (firstName, middleName, lastName, suffix, birthDate, birthPlace, age, sex, civilStatus, nationality, facebook, cellPhone1, cellPhone2, address, occupation, employer, workAddress, workId) VALUES 
                ('".$_POST["firstName"]."',
                '".$_POST["middleName"]."', 
                '".$_POST["lastName"]."',
                '".$_POST["suffix"]."',
                '".$_POST["birthDate"]."',
                '".$_POST["birthPlace"]."',
                '".$_POST["age"]."',
                '".$_POST["sex"]."',
                '".$_POST["civilStatus"]."',
                '".$_POST["nationality"]."',
                '".$_POST["facebook"]."',
                '".$_POST["cellPhone1"]."',
                '".$_POST["cellPhone2"]."',
                '".$_POST["address"]."',
                '".$_POST["occupation"]."',
                '".$_POST["employer"]."',
                '".$_POST["workAddress"]."',
                '".$_POST["workId"]."')";
               if ($conn->query($sql) === TRUE) {
                $last_id = $conn->insert_id;   
                echo "<script>alert('New Member Added to System".$last_id."');</script>";
                header("Location: ../system/newmembership.php?memberId=".$last_id);
              } else {
                echo "<script>alert('Error Adding Member to System');</script>"; 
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
  $('input[name="birthDate"]').daterangepicker({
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
                            <h3 class="mb-0">Add New Member</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                 New Member
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content Header--> <!--begin::App Content-->
            <div class="app-content"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row g-4"> 
                        <!--begin::Col-->
                         <!--begin::Col-->
                        <div class="col-md-12"> <!--begin::Add new member-->
                            <div class="card card-info card-outline mb-4"> <!--begin::Header-->
                                <div class="card-header">
                                    <div class="card-title">Member's Personal Information</div>
                                </div> <!--end::Header--> <!--begin::Form-->
                                <form action="newmember.php" method="post" class="needs-validation" novalidate> <!--begin::Body-->
                                <input type="hidden" id="formname" name="formname" value="addnewmember" />
                                    <div class="card-body"> <!--begin::Row-->
                                        <div class="row g-3"> <!--begin::Col-->
                                            <div class="col-md-4"> <label for="firstName" class="form-label">First Name</label> <input type="text" class="form-control" id="firstName" name="firstName" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> <!--begin::Col-->
                                            <div class="col-md-4"> <label for="middleName" class="form-label">Middle Name</label> <input type="text" class="form-control" id="middleName" name="middleName" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--><!--begin::Col-->
                                            <div class="col-md-4"> <label for="lastName" class="form-label">Last Name</label> <input type="text" class="form-control" id="lastName" name="lastName" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->


                                            <div class="col-md-2"> <label for="suffix" class="form-label">Suffix</label>
                                            <select class="form-select" id="suffix" name="suffix" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <option value="Jr.">Jr.</option>
                                                    <option value="Sr.">Sr.</option>
                                                    <option value="Mr.">Mr.</option>
                                                    <option value="Ms.">Ms.</option>
                                                    <option value="Mrs.">Mrs.</option>
                                                    <option value="2nd">2nd</option>
                                                    <option value="3rd.">3rd</option>
                                            </select>                                            
                                            </div> <!--end::Col--> <!--begin::Col-->
                                            <div class="col-md-2">
                                            <label for="birthDate" class="form-label">Birth Date</label>  
                                            <input type="text" class="form-control" id="birthDate"  name="birthDate" value="<?php echo date("m/d/Y"); ?>" required />                                                                              
                                            </div> <!--end::Col--><!--begin::Col-->
                                            <div class="col-md-4"> <label for="birthPlace" class="form-label">Birthplace</label> <input type="text" class="form-control" id="birthPlace" name="birthPlace" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                            <div class="col-md-2"> <label for="age" class="form-label">Age</label> <input type="text" class="form-control" id="age" name="age" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                            <div class="col-md-2"> <label for="sex" class="form-label">Sex</label>
                                            <select class="form-select" id="sex" name="sex" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                            </select>    
                                            <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->

        
                                            <div class="col-md-2"> <label for="civilStatus" class="form-label">Civil Status</label> 
                                            <select class="form-select" id="civilStatus" name="civilStatus" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <option value="Single">Single</option>
                                                    <option value="Married">Married</option>
                                                    <option value="Widower">Widower</option>
                                                    <option value="Separated">Separated</option>
                                            </select>    
                                            <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> 
                                             <!--begin::Col-->
                                             <div class="col-md-2"> <label for="nationality" class="form-label">Nationality</label>
                                             <select class="form-select" id="nationality" name="nationality" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <option value="Filipino">Filipino</option>
                                                    <option value="Foreigner">Foreigner</option>
                                                    <option value="Dual Citezenship">Dual Citezenship</option>
                                                    <option value="Immigrant">Immigrant</option>
                                            </select>    
                                            <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                            <div class="col-md-2"> <label for="cellphone1" class="form-label">Primary Cell Number</label> <input type="text" class="form-control" id="cellPhone1" name="cellPhone1" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                            <div class="col-md-2"> <label for="cellphone2" class="form-label">Secondary Cell Number</label> <input type="text" class="form-control" id="cellPhone2" name="cellPhone2" value="">
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                           <!--begin::Col-->
                                            <div class="col-md-4"> <label for="facebook" class="form-label">Facebok Profile</label> <input type="text" class="form-control" id="facebook" name="facebook" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                           
                                            
                                            <div class="col-md-12"> <label for="address" class="form-label">Address</label> <input type="text" class="form-control" id="address" name="address" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> <!--begin::Col-->

                                             <!--begin::Col-->
                                             <div class="col-md-4"> <label for="occupation" class="form-label">Occupation</label> <input type="text" class="form-control" id="occupation" name="occupation" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> <!--begin::Col-->
                                            <div class="col-md-4"> <label for="employer" class="form-label">Employer</label> <input type="text" class="form-control" id="employer" name="employer" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--><!--begin::Col-->
                                            <div class="col-md-4"> <label for="workId" class="form-label">Work ID Number</label> <input type="text" class="form-control" id="workId" name="workId" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->

                                            <div class="col-md-12"> <label for="workAddress" class="form-label">Work Address</label> <input type="text" class="form-control" id="workAddress" name="workAddress" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> <!--begin::Col-->

                                            
                                           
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
                                    <div class="card-footer"> <button class="btn btn-info" name="submit" type="submit" value="submit">Add Member</button> </div> <!--end::Footer-->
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
                         <!--end::Col-->
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content-->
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
<?php
    };
} else {  
    header("Location: ../index.php");
};
?>