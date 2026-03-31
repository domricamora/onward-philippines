<?php
session_start();

 function getreferrerid($memberId){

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
      
          $sql = "SELECT referringId FROM membershipdata WHERE memberId ='".$memberId."'";
          $result = $conn->query($sql);
          
          if ($result->num_rows > 0) {
          
            while($row = $result->fetch_assoc()) {    
              return $row["referringId"];   
             
            }
          
          }
      }
if(isset($_GET['employeeId'])){
$employeeId=$_GET['employeeId'];
}                            
if(isset($_SESSION['username'])){
    if($_SESSION['userLevel']==1){ 
        if(isset($_GET['memberId'])){
            $memberId=$_GET['memberId'];
            include_once('../conn.php');     
            $sql = "SELECT * FROM membertbl WHERE memberId ='".$memberId."'";
            $result = $conn->query($sql);        
            if ($result->num_rows > 0) {        
                while($row = $result->fetch_assoc()) {
                    $firstName = $row["firstName"];
                    $middleName = $row["middleName"];
                    $lastName = $row["lastName"];
                    $suffix = $row["suffix"];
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
            };
        };     
        if($_POST){
            if($_POST["formname"]=="editmember"){
                $memberId = $_POST["memberId"];
                $firstName = $_POST["firstName"];
                $middleName = $_POST["middleName"];
                $lastName = $_POST["lastName"];
                $suffix = $_POST["suffix"];
                $cellPhone1 = $_POST["cellPhone1"];
                $cellPhone2 = $_POST["cellPhone2"];
                $birthDate = $_POST["birthDate"];
                $birthPlace = $_POST["birthPlace"];
                $age = $_POST["age"];
                $sex = $_POST["sex"];
                $civilStatus = $_POST["civilStatus"];
                $nationality = $_POST["nationality"];       
                $facebook = $_POST["facebook"];
                $address = $_POST["address"];
                $occupation = $_POST["occupation"];
                $employer = $_POST["employer"];
                $workAddress = $_POST["workAddress"];
                $workId = $_POST["workId"];   
                $note = $_POST["note"];
                $status = $_POST["status"];
                $employeeId = $_GET["employeeId"];
                        
                        $sql = "UPDATE membertbl SET firstName ='".$firstName."', middleName ='".$middleName."', lastName ='".$lastName."', suffix ='".$suffix."', birthDate ='".$birthDate."', birthPlace ='".$birthPlace."', age ='".$age."', sex ='".$sex."', civilStatus ='".$civilStatus."', nationality ='".$nationality."', facebook ='".$facebook."', cellPhone1 ='".$cellPhone1."', cellPhone2 ='".$cellPhone2."', address ='".$address."', occupation ='".$occupation."', employer ='".$employer."', workAddress ='".$workAddress."', workId ='".$workId."', note ='".$note."', status ='".$status."' WHERE  memberId =".$memberId;
                        include_once('../conn.php');   
                        if ($conn->query($sql) === TRUE) {
                            $employeeId = $_GET["employeeId"];
                            header("Location: ../system/memberdetail.php?employeeId=".$employeeId."&memberId=".$memberId);
                           // echo "<script>alert('Member Data Updated Successfully');</script>";                           
                        } else {
                            echo "<script>alert('Error Updating Member Data');</script>";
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
                            <h3 class="mb-0">Edit Member Details</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                 Edit Member Details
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
                                    <div class="card-title"><?php echo $firstName." ".$lastName."'s"; ?> Personal Information</div>
                                </div> <!--end::Header--> <!--begin::Form-->
                                <div class="row g-3">
                                <div class="col-md-4" style="margin:20px;">

                            
                                <form action="upload.php" method="post" enctype="multipart/form-data">
                                    Select image to upload:
                                    <input type="file" name="fileToUpload" id="fileToUpload">
                                    <input type="submit" value="Upload Image" name="submit">
                                    
                                    <?php
                                    if(isset($_GET['employeeId'])){ $employeeId=$_GET['employeeId']; ?>
                                    <input type="hidden" value="<?php echo  $employeeId; ?>" name="employeeId" id="employeeId" />
                                    <?php } ?>
                                    </form>
</div>
                                </div>
                                 <?php
                                  $employeeId =  getreferrerid($memberId);
                                  ?>
                                <?php if (isset($employeeId)){?>
                                   
                                <form action="memberedit.php?employeeId=<?php echo $employeeId; ?>" method="post" class="needs-validation" enctype="multipart/form-data" novalidate> <!--begin::Body-->
                               <?php
                                }else{?>
                                 <form action="memberedit.php?" method="post" class="needs-validation" enctype="multipart/form-data" novalidate> <!--begin::Body-->
                                <?php
                                }
                                ?><input type="hidden" id="formname" name="formname" value="editmember" />
                                <input type="hidden" id="memberId" name="memberId" value="<?php echo $memberId; ?>" />
                                    <div class="card-body"> <!--begin::Row-->
                                    <div class="row g-3">
                                    <?php if($upload){ ?><div class="col-md-2">
                                    
                                    <img style="max-width:150px; height:auto;margin:20px 20px;" src="uploads/<?php echo $upload; ?>" />
                                    <input type="hidden" id="upload" name="upload" value="<?php echo $upload;?>" />
                                    </div>
                                    <?php } ?>
                                  
                                    </div>
                                        <div class="row g-3"> <!--begin::Col-->
                                            <div class="col-md-4"> <label for="firstName" class="form-label">First Name</label> <input type="text" class="form-control" id="firstName" name="firstName" value="<?php echo $firstName; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> <!--begin::Col-->
                                            <div class="col-md-4"> <label for="middleName" class="form-label">Middle Name</label> <input type="text" class="form-control" id="middleName" name="middleName" value="<?php echo $middleName; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--><!--begin::Col-->
                                            <div class="col-md-4"> <label for="lastName" class="form-label">Last Name</label> <input type="text" class="form-control" id="lastName" name="lastName" value="<?php echo $lastName; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->


                                            <div class="col-md-2"> <label for="suffix" class="form-label">Suffix</label>
                                            
                                            <select class="form-select" id="suffix" name="suffix" required>                                                    
                                                    <option <?php if ($suffix == "Jr."){ echo "selected"; };?> value="Jr.">Jr.</option>
                                                    <option <?php if ($suffix == "Sr."){ echo "selected"; };?> value="Sr.">Sr.</option>
                                                    <option <?php if ($suffix == "Mr."){ echo "selected"; };?> value="Mr.">Mr.</option>
                                                    <option <?php if ($suffix == "Ms."){ echo "selected"; };?> value="Ms.">Ms.</option>
                                                    <option <?php if ($suffix == "Mrs."){ echo "selected"; };?> value="Mrs.">Mrs.</option>
                                            </select>                                            
                                            </div> <!--end::Col--> <!--begin::Col-->
                                            <div class="col-md-2">
                                            <label for="birthDate" class="form-label">Birth Date</label>  
                                            <input type="text" class="form-control" id="birthDate"  name="birthDate" value="<?php echo $birthDate; ?>" required />                                                                              
                                            </div> <!--end::Col--><!--begin::Col-->
                                            <div class="col-md-4"> <label for="birthPlace" class="form-label">Birthplace</label> <input type="text" class="form-control" id="birthPlace" name="birthPlace" value="<?php echo $birthPlace; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                            <div class="col-md-2"> <label for="age" class="form-label">Age</label> <input type="text" class="form-control" id="age" name="age" value="<?php echo $age; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                            <div class="col-md-2"> <label for="sex" class="form-label">Sex</label>
                                            <select class="form-select" id="sex" name="sex" required>                                                    
                                                    <option <?php if ($sex == "Male"){ echo "selected"; };?> value="Male">Male</option>
                                                    <option <?php if ($sex == "Female"){ echo "selected"; };?> value="Female">Female</option>
                                            </select>    
                                            <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->

        
                                            <div class="col-md-2"> <label for="civilStatus" class="form-label">Civil Status</label> 
                                            <select class="form-select" id="civilStatus" name="civilStatus" required>                                                    
                                                    <option <?php if ($civilStatus == "Single"){ echo "selected"; };?> value="Single">Single</option>
                                                    <option <?php if ($civilStatus == "Married"){ echo "selected"; };?> value="Married">Married</option>
                                                    <option <?php if ($civilStatus == "Widower"){ echo "selected"; };?> value="Widower">Widower</option>
                                                    <option <?php if ($civilStatus == "Separated"){ echo "selected"; };?> value="Separated">Separated</option>
                                            </select>    
                                            <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> 
                                             <!--begin::Col-->
                                             <div class="col-md-2"> <label for="nationality" class="form-label">Nationality</label>
                                             <select class="form-select" id="nationality" name="nationality" required>
                                                    <option <?php if ($nationality == "Filipino"){ echo "selected"; };?> value="Filipino">Filipino</option>
                                                    <option <?php if ($nationality == "Foreigner"){ echo "selected"; };?> value="Foreigner">Foreigner</option>
                                                    <option <?php if ($nationality == "Dual Citezenship"){ echo "selected"; };?> value="Dual Citezenship">Dual Citezenship</option>
                                                    <option <?php if ($nationality == "Immigrant"){ echo "selected"; };?> value="Immigrant">Immigrant</option>
                                            </select>    
                                            <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                            <div class="col-md-2"> <label for="cellphone1" class="form-label">Primary Cell Number</label> <input type="text" class="form-control" id="cellPhone1" name="cellPhone1" value="<?php echo $cellPhone1; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                            <div class="col-md-2"> <label for="cellphone2" class="form-label">Secondary Cell Number</label> <input type="text" class="form-control" id="cellPhone2" name="cellPhone2" value="<?php echo $cellPhone2; ?>">
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                           <!--begin::Col-->
                                            <div class="col-md-4"> <label for="facebook" class="form-label">Facebok Profile</label> <input type="text" class="form-control" id="facebook" name="facebook" value="<?php echo $facebook; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->
                                           
                                            
                                            <div class="col-md-12"> <label for="address" class="form-label">Address</label> <input type="text" class="form-control" id="address" name="address" value="<?php echo $address; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> <!--begin::Col-->

                                             <!--begin::Col-->
                                             <div class="col-md-4"> <label for="occupation" class="form-label">Occupation</label> <input type="text" class="form-control" id="occupation" name="occupation" value="<?php echo $occupation; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> <!--begin::Col-->
                                            <div class="col-md-4"> <label for="employer" class="form-label">Employer</label> <input type="text" class="form-control" id="employer" name="employer" value="<?php echo $employer; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--><!--begin::Col-->
                                            <div class="col-md-4"> <label for="workId" class="form-label">Work ID Number</label> <input type="text" class="form-control" id="workId" name="workId" value="<?php echo $workId; ?>" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col-->

                                            <div class="col-md-12"> <label for="workAddress" class="form-label">Work Address</label> <input type="text" class="form-control" id="workAddress" name="workAddress" value="<?php echo $workAddress; ?>" required> <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> <!--begin::Col-->
                                            
                                            <div class="col-md-6"> <label for="note" class="form-label">Note</label> <input type="text" class="form-control" id="note" name="note" value="<?php echo $note; ?>" >   </div> 
                                            <div class="col-md-6"><label for="status" class="form-label">status</label>

                                            <select class="form-select" id="status" name="status" required>
                                                    <option <?php if ($status == "Active"){ echo "selected"; };?> value="Active">Active</option>
                                                    <option <?php if ($status == "Used"){ echo "selected"; };?> value="Used">Used</option>
                                                    <option <?php if ($status == "Forfeited"){ echo "selected"; };?> value="Forfeited">Forfeited</option>
                                                   
                                            </select>    
                                            </div>
                                           
                                           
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
                                    <div class="card-footer">  <button class="btn btn-info" name="submit" type="submit" value="submit">Update Information</button> </div> <!--end::Footer-->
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
