<?php
session_start();
if(isset( $_SESSION['username'])){   
    if($_SESSION['userLevel']<=3){
        if($_POST){
            if($_POST["formname"]=="addmembership"){
                $applicationDate = $_POST['applicationDate'];
                $modeOfPayment = $_POST['modeOfPayment']; 
                $employeeId=$_POST['referringId'];
                $memberId=$_POST['memberId'];                                       
                $paymentDate="";                       
                $status="unpaid";
                //echo $applicationDate;               
                    //create monthly paynebt schedule for 5 years
                    //Gold is 360
                    //Silver is 200
                   include_once('../conn.php');
                   $sql = "INSERT INTO membershipdata ( memberId, applicationDate, applicationFormNumber, membershipType, modeOfPayment, paymentMethod, referringId, beneficiaryFullName, beneficiaryAge, beneficiaryAddress, beneficiaryRelationship) VALUES (".$_POST['memberId'].", '".$applicationDate."', '".$_POST['applicationFormNumber']."', '".$_POST['membershipType']."', '".$_POST['modeOfPayment']."', '".$_POST['paymentMethod']."', ".$_POST['referringId'].", '".$_POST['beneficiaryFullName']."', '".$_POST['beneficiaryAge']."', '".$_POST['beneficiaryAddress']."', '".$_POST['beneficiaryRelationship']."')";
                    if ($conn->query($sql) === TRUE) {
                        $membershipId=$conn->insert_id;                        
                     
                        $orNumber = "0"; 
                    if ($modeOfPayment == "Monthly"){
                        if($_POST['membershipType']=="Gold"){
                            $payAmount = 360;
                            }
                            if($_POST['membershipType']=="Silver"){
                                $payAmount = 200;
                            }
                            $qt = 60;
                            $dueDate = $applicationDate;                       
                            $amount = 0;
                            $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
                            if( $host=="Spectre"){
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
                                              
                            for ($i = 0; $i < $qt; $i++)
                                {
                                    include_once('../conn.php');
                                    $dueDates[] = $dueDate;
                                    $time = date('m/d/Y', strtotime('+1 month', strtotime($dueDate)));
                                    $dueDate = $time;
                                    $amount=$amount+$payAmount;
                                    //echo "<p>".$i."--".$dueDate."amount--".$amount."<br/>";
                                    $paysql = "INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber) VALUES ('$employeeId', '$memberId', '$membershipId', '$dueDate', '$paymentDate', '$payAmount', '$status', '$orNumber')";
                                   //echo $paysql."<br/>";
                                    if ($conn->query($paysql) === TRUE) {
                                        ?>
                                        <meta http-equiv="refresh" content="5;url=membertable.php"> 
                                        <?php
                                    };
                                };
                        };
                        if ($modeOfPayment == "Quarterly"){
                            if($_POST['membershipType']=="Gold"){
                                $payAmount = 1080;
                            }
                                if($_POST['membershipType']=="Silver"){
                                    $payAmount = 600;
                            };
                            $qt = 20;
                            $dueDate = $applicationDate;                       
                            $amount = 0;
                            $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
                            if( $host=="Spectre"){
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
                            for ($i = 0; $i < $qt; $i++)
                                {
                                    include_once('../conn.php');
                                    $dueDates[] = $dueDate;
                                    $time = date('m/d/Y', strtotime('+3 month', strtotime($dueDate)));
                                    $dueDate = $time;
                                    $amount=$amount+$payAmount;
                                    //echo "<p>".$i."--".$dueDate."amount--".$amount."<br/>";
                                    $paysql = "INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber) VALUES ('$employeeId', '$memberId', '$membershipId', '$dueDate', '$paymentDate', '$payAmount', '$status', '$orNumber')";
                                   //echo $paysql."<br/>";
                                    if ($conn->query($paysql) === TRUE) {
                                        ?>
                                        <meta http-equiv="refresh" content="5;url=membertable.php"> 
                                        <?php
                                    };
                                };
                        };
                        if ($modeOfPayment == "Semi Annual"){
                            if($_POST['membershipType']=="Gold"){
                                $payAmount = 2160;
                            }
                                if($_POST['membershipType']=="Silver"){
                                    $payAmount = 1200;
                            };
                            $qt = 10;
                            $dueDate = $applicationDate;                       
                            $amount = 0; 
                            $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
                            if( $host=="Spectre"){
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
                            for ($i = 0; $i < $qt; $i++)
                                {
                                    include_once('../conn.php');
                                    $dueDates[] = $dueDate;
                                    $time = date('m/d/Y', strtotime('+6 month', strtotime($dueDate)));
                                    $dueDate = $time;
                                    $amount=$amount+$payAmount;
                                    //echo "<p>".$i."--".$dueDate."amount--".$amount."<br/>";
                                    $paysql = "INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber) VALUES ('$employeeId', '$memberId', '$membershipId', '$dueDate', '$paymentDate', '$payAmount', '$status', '$orNumber')";
                                   //echo $paysql."<br/>";
                                    if ($conn->query($paysql) === TRUE) {
                                        ?>
                                        <meta http-equiv="refresh" content="5;url=membertable.php"> 
                                        <?php
                                    };
                                };
                        };
                        if ($modeOfPayment == "Annual"){
                            if($_POST['membershipType']=="Gold"){
                                $payAmount = 4320;
                            }
                                if($_POST['membershipType']=="Silver"){
                                    $payAmount = 2400;
                            };
                            $qt = 5;
                            $dueDate = $applicationDate;                       
                            $amount = 0;  
                            $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
                            if( $host=="Spectre"){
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
                            for ($i = 0; $i < $qt; $i++)
                                {
                                    include_once('../conn.php');
                                    $dueDates[] = $dueDate;
                                    $time = date('m/d/Y', strtotime('+12 month', strtotime($dueDate)));
                                    $dueDate = $time;
                                    $amount=$amount+$payAmount;
                                    //echo "<p>".$i."--".$dueDate."amount--".$amount."<br/>";
                                    $paysql = "INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber) VALUES ('$employeeId', '$memberId', '$membershipId', '$dueDate', '$paymentDate', '$payAmount', '$status', '$orNumber')";
                                   //echo $paysql."<br/>";
                                    if ($conn->query($paysql) === TRUE) {
                                        ?>
                                          <meta http-equiv="refresh" content="5;url=membertable.php"> 
                                          <?php
                                    }
                                };
                        };
                   // echo $sql;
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

                  
                    <div class="app-wrapper"> 
                    <?php include_once('header.php'); ?>  
                    <?php include_once('sidebar.php'); ?>        
                    <!--begin::App Main-->
                    <main class="app-main"> <!--begin::App Content Header-->
                        <div class="app-content-header"> <!--begin::Container-->
                            <div class="container-fluid"> <!--begin::Row-->
                                <div class="row">
                                    <div class="container-sm">   
                                        <div class="d-flex justify-content-center">
                                            <h6>Membership Registration Completed</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="container-sm">
                                        <div class="d-flex justify-content-center">
                                            <div class="spinner-border text-success" style="width: 3rem; height: 3rem;" role="status"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="container-sm">
                                        <div class="d-flex justify-content-center">
                                            <h6>Creating Payment schedule</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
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
                   
                 
                //create payment schedule
                /*

                include_once('../conn.php');
                */
                }   
            } else {
                echo "<script>alert('Error Adding Membership Registration');</script>"; 
                //header("Location: ../system/newmember.php");
            };
        } else {
            if(isset( $_GET['memberId'])){
                $memberId=$_GET['memberId'];
                include_once('../conn.php');
                $sql = "SELECT * FROM membertbl WHERE memberId ='".$memberId."'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $fullName = $row["firstName"]." ".$row["middleName"]." ".$row["lastName"];
                        $cellPhone = $row["cellPhone1"];
                    };
                };
            } else {
                echo "<script>alert('Error Adding Membership Registration');</script>"; 
                header("Location: ../system/newmember.php"); 
            };
      
?><!DOCTYPE html>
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
  $('input[name="applicationDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    minYear: 1901,
    maxYear: parseInt(moment().format('YYYY'),10)
  }, function(start, end, label) {
    var years = moment().diff(start, 'years'); 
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
                            <h3 class="mb-0">Add New Membership</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                 New Membership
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
                         <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box shadow"> <span class="info-box-icon text-bg-success shadow-sm"> <i class="bi bi-person-heart"></i> </span>
                                <div class="info-box-content"> <span class="info-box-text"><?php echo  $fullName; ?></span><span class="info-box-number"> Member No. :<?php echo  $memberId; ?></span> </div> <!-- /.info-box-content -->
                            </div> <!-- /.info-box -->
                        </div>
                        <div class="col-md-12"> <!--begin::Add new member-->
                            <div class="card card-info card-outline mb-4"> <!--begin::Header-->
                                <div class="card-header">
                                    <div class="card-title">Membership Data</div>
                                </div> <!--end::Header--> <!--begin::Form-->
                                <form action="newmembership.php" method="post" class="needs-validation" novalidate> <!--begin::Body-->
                                <input type="hidden" id="formname" name="formname" value="addmembership" />
                                    <div class="card-body"> <!--begin::Row-->
                                        <div class="row g-3">

                                            <div class="col-md-3">
                                            <label for="applicationDate" class="form-label">Application Date</label>  
                                            <input type="text" class="form-control" id="applicationDate"  name="applicationDate" value="<?php echo date("m/d/Y"); ?>" required /> 
                                           
                                            <input type="hidden" name="memberId" id="memberId" value="<?php echo  $memberId; ?>" />                                                                             
                                            </div> <!--end::Col-->
                                            <div class="col-md-3"> <label for="applicationFormNumber" class="form-label">Application Form No.</label> <input type="text" class="form-control" id="applicationFormNumber" name="applicationFormNumber" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> 
                                            <div class="col-md-3"> <label for="membershipNumber" class="form-label">Membership No.</label> <input type="text" class="form-control" id="membershipNumber" name="membershipNumber" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> 
                                            <div class="col-md-3"> <label for="referringId" class="form-label">Referring Coordinator ID No.</label> 
                                            <select class="form-select" id="referringId" name="referringId" required>
                                                    <option selected disabled value="">Choose...</option>                                              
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
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> 

                                            <div class="col-md-4"> <label for="membershipType" class="form-label">Membership Type</label> 
                                            <select class="form-select" id="membershipType" name="membershipType" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <option value="Gold">Gold</option>
                                                    <option value="Silver">Silver</option>
                                            </select>
                                            <div class="valid-feedback">Looks good!</div>
                                            </div>

                                            <div class="col-md-4"> <label for="modeOfPayment" class="form-label">Mode of Payment</label> 
                                            <select class="form-select" id="modeOfPayment" name="modeOfPayment" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <option value="Monthly">Monthly</option>
                                                    <option value="Quarterly">Quarterly</option>
                                                    <option value="Semi Annual">Semi Annual</option>
                                                    <option value="Annual">Annual</option>
                                            </select>
                                            <div class="valid-feedback">Looks good!</div>
                                            </div>

                                            <div class="col-md-4"> <label for="paymentMethod" class="form-label">Payment Method</label> 
                                            <select class="form-select" id="paymentMethod" name="paymentMethod" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <option value="Cash">Cash</option>
                                                    <option value="E-Wallet">E-Wallet</option>
                                                    <option value="Gcash">Gcash</option>
                                                    <option value="Remittance Send Out">Remittance Send Out</option>
                                                    <option value="Others">Others</option>
                                            </select>
                                            <div class="valid-feedback">Looks good!</div>
                                            </div>

                                           <?php /* <div class="col-md-3"> <label for="dueDate" class="form-label">Due Date Every</label> <input type="text" class="form-control" id="dueDate" name="dueDate" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> 
                                            */ ?>
                                            <div class="col-md-12"> 
                                            <div class="card-header">
                                                <h4 class="card-title">Member's Benificiary</h4>
                                            </div> 
                                                
                                            </div> 

                                            <div class="col-md-6"> <label for="beneficiaryFullName" class="form-label">Name</label> <input type="text" class="form-control" id="beneficiaryFullName" name="beneficiaryFullName" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> 
                                            <div class="col-md-3"> <label for="beneficiaryAge" class="form-label">Age</label> <input type="text" class="form-control" id="beneficiaryAge" name="beneficiaryAge" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> 
                                            <div class="col-md-3"> <label for="beneficiaryRelationship" class="form-label">Relationship to Member</label> <input type="text" class="form-control" id="beneficiaryRelationship" name="beneficiaryRelationship" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> 

                                            <div class="col-md-12"> <label for="beneficiaryAddress" class="form-label">Address</label> <input type="text" class="form-control" id="beneficiaryAddress" name="beneficiaryAddress" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> 
                                        
                                     
                                           

                                            
                                           
                                            
                                        </div> <!--end::Row-->
                                    </div> <!--end::Body--> <!--begin::Footer-->
                                    <div class="card-footer">
                                    <a role="button"  class="btn btn-success" href="<?php echo $_SERVER['HTTP_REFERER']; ?>">Back To Member List</a>     <button type="submit" class="btn btn-warning">Update Information</button> </div> <!--end::Footer-->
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
    echo "<script>alert('Error not logged in');</script>"; 
    header("Location: ../login.php");
};
};
?>