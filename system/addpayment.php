<?php
session_start();
    if(($_SESSION['userLevel']==2.5)||($_SESSION['userLevel']==1)){       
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
              return $row["fullName"];   
             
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
        $fullName = $row["firstName"]." ".$row["middleName"]." ".$row["lastName"];   
        return $fullName;       
        };
      
    };

        function noofpayments($memberId	){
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
     
        $sql = "SELECT * FROM paymenttbl WHERE memberId = $memberId and status ='paid'";

        $result = $conn->query($sql);

        $countResult = mysqli_num_rows($result);
        
       
        return $countResult;
        };

        
if(isset( $_SESSION['username'])){
   
include_once('../conn.php');

$username = $_SESSION['username'];
$sql = "SELECT * FROM employeetbl WHERE username ='".$username."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

  while($row = $result->fetch_assoc()) {
    $id = $row["employeeId"];
    $fullName = $row["fullName"];
    $userLevel = $row["userLevel"]; 
    $dateRegistered = $row["dateRegistered"];
    $position = $row["position"];
    $currentId = $row["currentId"];
  }
} else {
    header("Location: ../index.php");
}





function getmembership($memberId){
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

    $sql = "SELECT membershipId FROM membershipdata WHERE memberId ='".$memberId."'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {

       while($row = $result->fetch_assoc()) {
       $membershipId = $row["membershipId"];
      
      };
      return $membershipId;
    };
};


if($_POST){
if($_POST["formname"]=="addpayment"){
     $payDate = $_POST['date'];
    $paymentId = $_POST['paymentId'];
    $amount = $_POST['amount'];
    $orNumber = $_POST['orNumber'];
    $payAgent = $_POST['payAgent'];

    
    include('../conn.php');

    $sqlgetinfo = "SELECT * FROM paymenttbl WHERE paymentId='$paymentId'";
    $result = $conn->query($sqlgetinfo);
    if ($result->num_rows > 0) {
       while($row = $result->fetch_assoc()) {
       $employeeId = $row["employeeId"];
        $memberId = $row["memberId"];
      };
    };
      $noofpayments=noofpayments($memberId);
      ?>
      <script>alert("<?php echo $noofpayments; ?>")</script>
      <?php
      if($noofpayments <=12){
        $percentage = .50;
         $agentamount = $amount * $percentage;
        $memberamount = $amount * $percentage;
    };
      if($noofpayments >=13){
        $percentage = .25; 
        $memberpercentage = .75; 
        $agentamount = $amount * $percentage;
        $memberamount = $amount * $memberpercentage;
    };
    
    $employeename = getemployeename($employeeId);
     $membername = getmembername($memberId);
      #salestype 1 for agent 2 for members
$salespayDate =  date('m/d/Y');
 $agentsql = "INSERT INTO salestbl (salestype, id, name, amount, paydate) VALUES (1,$employeeId, '$employeename', $agentamount,'$payDate')";
 $conn->query($agentsql);
 $membersql = "INSERT INTO salestbl (salestype, id, name, amount, paydate) VALUES (2,$memberId, '$membername' , $memberamount,'$payDate')";
 $conn->query($membersql);
   
    $sql = "UPDATE paymenttbl SET paymentDate = '$payDate', status='paid', amount='$amount', orNumber='$orNumber' , payAgent = '$payAgent' , processedby = '$fullName' WHERE paymentId='$paymentId'"; 
   if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Success! Payment Processed ');</script>";
    header("Location: ../system/paymentdue.php");
  } else {
    echo "<script>alert('Error Adding Payment');</script>"; 
    header("Location: ../system/paymentdue.php");
  }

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
  $('input[name="date"]').daterangepicker({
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
                            <h3 class="mb-0">Add Payment</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                Add Payment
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
                                    <div class="card-title">Enter Payment Details</div>
                                </div> <!--end::Header--> <!--begin::Form-->
                                <form action="addpayment.php" method="post" class="needs-validation" novalidate> <!--begin::Body-->
                                <input type="hidden" id="formname" name="formname" value="addpayment" />
                                 <input type="hidden" id="memberid" name="memberid" value="addpayment" />
                                <input type="hidden" id="paymentId" name="paymentId" value="<?php echo $_GET['paymentId']; ?>" />
                                    <div class="card-body"> <!--begin::Row-->
                                        <div class="row g-3">

                                            <div class="col-md-3">
                                            <label for="orNumber" class="form-label">Official Receipt Number</label>  
                                            <input type="text" class="form-control" id="orNumber"  name="orNumber"  required />                                                            
                                            </div>                                        
                                            
                                            <div class="col-md-3">
                                            <label for="date" class="form-label">Payment Date</label>  
                                            <input type="text" class="form-control" id="date"  name="date" value="<?php echo date('m/d/Y'); ?>" required />                                                                              
                                            </div>

                                            <div class="col-md-3">
                                            <label for="amount" class="form-label">Payment Amount</label>  
                                            <input type="text" class="form-control" id="amount"  name="amount"  required />                                                                              
                                            </div>

                                            <div class="col-md-3">
                                            <label for="payAgent" class="form-label">Payment Agent</label>  
                                            <select class="form-control" name="payAgent" id="payAgent">
                                                    <option value="Coordinator">Coordinator</option>
                                                    <option value="Direct">Direct</option>
                                            </select>
                                                                                                               
                                            </div>
                                           

                                            
                                           
                                            
                                        </div> <!--end::Row-->
                                    </div> <!--end::Body--> <!--begin::Footer-->
                                    <div class="card-footer"> <button class="btn btn-info" name="submit" type="submit" value="submit">Submit form</button> </div> <!--end::Footer-->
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
}} else {
  header("Location: ../system/index.php");
};
?>