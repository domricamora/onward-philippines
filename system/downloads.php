<?php
session_start();

if(isset( $_GET['file'])){
    $file=$_GET['file'];   
    include('../conn.php');  
    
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

    function getpaidtotal($membershipId	){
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
     
        $sql = "SELECT SUM(amount) AS count 
        FROM paymenttbl WHERE memberId = $membershipId and status ='paid'";

        $result = $conn->query($sql);

        $sumResult = mysqli_fetch_array($result);
        $total = $sumResult['count'];
        echo $total;
    };

    function filterData(&$str){ 
        $str = preg_replace("/\t/", "\\t", $str); 
        $str = preg_replace("/\r?\n/", "\\n", $str); 
        if(strstr($str, '"')) $str = '"' . str_replace('"', '""', $str) . '"'; 
    };

    if ($file == "memberlist"){
        // Excel file name for download 
        $fileName = "memberlist" . date('Y-m-d') . ".xls"; 
        
        // Column names 
        $fields = array('ID', 'FIRST NAME', 'MIDDLE NAME', 'LAST NAME', 'SUFFIX', 'BIRTH DATE', 'BIRTH PLACE', 'AGE', 'SEX', 'CIVIL STATUS', 'NATIONALITY', 'FACEBOOK', 'CELL PHONE 1', 'CELL PHONE 2', 'ADDRESS', 'OCCUPATION', 'EMPLOYER', 'WORK ADDRESS', 'WORK ID'); 
        
        // Display column names as first row 
        $excelData = implode("\t", array_values($fields)) . "\n"; 
        
        // Fetch records from database 
        $query = $conn->query("SELECT * FROM membertbl ORDER BY memberId ASC"); 
        if($query->num_rows > 0){ 
            // Output each row of the data 
            while($row = $query->fetch_assoc()){ 
                
                $lineData = array($row['memberId'], $row['firstName'], $row['middleName'], $row['lastName'], $row['suffix'], $row['birthDate'], $row['birthPlace'], $row['age'], $row['sex'], $row['civilStatus'], $row['nationality'], $row['facebook'], $row['cellPhone1'], $row['cellPhone2'], $row['address'], $row['occupation'], $row['employer'], $row['workAddress'], $row['workId']); 
                array_walk($lineData, 'filterData'); 
                $excelData .= implode("\t", array_values($lineData)) . "\n"; 
            } 
        }else{ 
            $excelData .= 'No records found...'. "\n"; 
        } 
        
        // Headers for download 
        header("Content-Type: application/vnd.ms-excel"); 
        header("Content-Disposition: attachment; filename=\"$fileName\""); 
        
        // Render excel data 
        echo $excelData; 
        
        exit;
    }
    
    if ($file == "membershipdata"){
        // Excel file name for download 
        $fileName = "membershipdata" . date('Y-m-d') . ".xls"; 
        
        // Column names 
        $fields = array('MEMBERSHIPID', 'MEMBER NAME', 'APPLICATION DATE', 'APPLICATION FORM NO', 'TYPE', 'MODE OF PAYMENT', 'PAYMENT METHOD', 'COORDINATOR', 'BENIFICIARY', 'AGE', 'ADDRESS', 'RELATIONSHIP');//, 'STATUS'); 
        
        // Display column names as first row 
        $excelData = implode("\t", array_values($fields)) . "\n"; 
        
        // Fetch records from database 
        $query = $conn->query("SELECT * FROM membershipdata ORDER BY membershipId ASC"); 
        if($query->num_rows > 0){ 
            // Output each row of the data 
            while($row = $query->fetch_assoc()){ 
                $memberName = getmembername($row['memberId']);          
                $lineData = array($row['membershipId'],  $memberName, $row['applicationDate'], $row['applicationFormNumber'], $row['membershipType'], $row['modeOfPayment'], $row['paymentMethod'], $row['referringId'], $row['beneficiaryFullName'], $row['beneficiaryAge'], $row['beneficiaryAddress'], $row['beneficiaryRelationship']);//, $row['status']); 
                array_walk($lineData, 'filterData'); 
                $excelData .= implode("\t", array_values($lineData)) . "\n"; 
            } 
        }else{ 
            $excelData .= 'No records found...'. "\n"; 
        } 
        
        // Headers for download 
        header("Content-Type: application/vnd.ms-excel"); 
        header("Content-Disposition: attachment; filename=\"$fileName\""); 
        
        // Render excel data 
        echo $excelData; 
        
        exit;
    }

    if ($file == "memberpayments"){
        // Excel file name for download 
        $fileName = "memberpaymentslist" . date('Y-m-d') . ".xls"; 
        
        // Column names 
        $fields = array('PAYMENT ID', 'MEMBER NAME', 'DUE DATE', 'AMOUNT', 'PAYMENT DATE', 'RECEIPT NO'); 
        
        // Display column names as first row 
        $excelData = implode("\t", array_values($fields)) . "\n"; 
        
        // Fetch records from database 
        $query = $conn->query("SELECT * FROM paymenttbl WHERE status = 'paid' ORDER BY paymentId ASC"); 
        if($query->num_rows > 0){ 
            // Output each row of the data 
            while($row = $query->fetch_assoc()){ 
                $memberName = getmembername($row['memberId']);
               
              

                $lineData = array($row['paymentId'],  $memberName, $row['dueDate'], $row['amount'], $row['paymentDate'], $row['orNumber']); 
                array_walk($lineData, 'filterData'); 
                $excelData .= implode("\t", array_values($lineData)) . "\n"; 
            } 
        }else{ 
            $excelData .= 'No records found...'. "\n"; 
        } 
        
        // Headers for download 
        header("Content-Type: application/vnd.ms-excel"); 
        header("Content-Disposition: attachment; filename=\"$fileName\""); 
        
        // Render excel data 
        echo $excelData; 
        
        exit;
    }

    if ($file == "memberunpaidpayments"){
        // Excel file name for download 
        $fileName = "memberunpaidpaymentslist" . date('Y-m-d') . ".xls"; 
        
        // Column names 
        $fields = array('PAYMENT ID', 'MEMBER NAME', 'DUE DATE', 'AMOUNT', 'PAYMENT DATE', 'RECEIPT NO'); 
        
        // Display column names as first row 
        $excelData = implode("\t", array_values($fields)) . "\n"; 
        
        // Fetch records from database 
        $query = $conn->query("SELECT * FROM paymenttbl WHERE status = 'unpaid' ORDER BY paymentId ASC"); 
        if($query->num_rows > 0){ 
            // Output each row of the data 
            while($row = $query->fetch_assoc()){ 
                $memberName = getmembername($row['memberId']);
               
              

                $lineData = array($row['paymentId'],  $memberName, $row['dueDate'], $row['amount'], $row['paymentDate'], $row['orNumber']); 
                array_walk($lineData, 'filterData'); 
                $excelData .= implode("\t", array_values($lineData)) . "\n"; 
            } 
        }else{ 
            $excelData .= 'No records found...'. "\n"; 
        } 
        
        // Headers for download 
        header("Content-Type: application/vnd.ms-excel"); 
        header("Content-Disposition: attachment; filename=\"$fileName\""); 
        
        // Render excel data 
        echo $excelData; 
        
        exit;
    }
    
}else{
if(isset( $_SESSION['username'])){
   
   
    
?>
<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->

<?php
include_once('head.php');
?>
 <!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> <!--begin::App Wrapper-->
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<style>
    .card{
    margin: 10px;
    }
</style>
<script>
$(function() {
  $('input[name="setDueDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    minYear: 1901,
    maxYear: 2100
  }, function(start, end, label) {
    var years = moment().diff(start, 'years');
    $('#age').val(years);
    
  });
});
</script>

    <div class="app-wrapper"> 
    <?php include_once('header.php'); ?>  
    <?php include_once('sidebar.php'); ?>
        
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Downloads</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                Downloads
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content Header--> <!--begin::App Content-->
            <div class="app-content"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="card col-md-4">
                            <div class="card-header">
                                <h3 class="card-title">Registered Members</h3>
                            </div>
                            <div class="card-body">
                                <a class="btn btn-success " href="downloads.php?file=memberlist">Export</a>
                            </div>
                        </div>
                    
                        <div class="card col-md-4">
                            <div class="card-header">
                                <h3 class="card-title">Membership Details</h3>
                            </div>
                            <div class="card-body">
                                <a class="btn btn-success " href="downloads.php?file=membershipdata">Export</a>
                            </div>
                        </div>   
                        
                        <div class="card col-md-4">
                            <div class="card-header">
                                <h3 class="card-title">Members Paid Payment List</h3>
                            </div>
                            <div class="card-body">
                                <a class="btn btn-success " href="downloads.php?file=memberpayments">Export</a>
                            </div>
                        </div>    

                       <?php 
                       /* <div class="card col-md-4">
                            <div class="card-header">
                                <h3 class="card-title">Members Unpaid Payment List</h3>
                            </div>
                            <div class="card-body">
                                <a class="btn btn-success " href="downloads.php?file=memberunpaidpayments">Export</a>
                            </div>
                        </div>    
                        */
                        ?>
                    </div>             
                     <!--end::Row-->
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
    header("Location: ../login.php");
};
}
?>
