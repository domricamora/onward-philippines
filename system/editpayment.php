<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireExactUserLevel(1.0);

$paymentRepository = new PaymentRepository($conn);
$paymentId = isset($_GET['paymentId']) ? (int) $_GET['paymentId'] : (int) ($_POST['paymentId'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formname'] ?? '') === 'editpayment') {
    $paymentRepository->updatePayment(
        $paymentId,
        (string) ($_POST['date'] ?? ''),
        (string) ($_POST['amount'] ?? ''),
        (string) ($_POST['orNumber'] ?? ''),
        (string) ($_POST['payAgent'] ?? '')
    );

    header('Location: ../system/paymentlist.php');
    exit;
}

$payment = $paymentId > 0 ? $paymentRepository->findById($paymentId) : null;
?>
<!DOCTYPE html>
<html lang="en">
<?php include_once 'head.php'; ?>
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
  });
});
</script>
    <div class="app-wrapper">
        <?php include_once 'header.php'; ?>
        <?php include_once 'sidebar.php'; ?>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Edit Payment</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Payment</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <div class="card card-info card-outline mb-4">
                                <div class="card-header">
                                    <div class="card-title">Enter Payment Details</div>
                                </div>
                                <form action="editpayment.php" method="post" class="needs-validation" novalidate>
                                    <input type="hidden" name="formname" value="editpayment">
                                    <input type="hidden" name="paymentId" value="<?php echo (int) $paymentId; ?>">
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label for="orNumber" class="form-label">Official Receipt Number</label>
                                                <input type="text" class="form-control" id="orNumber" name="orNumber" value="<?php echo htmlspecialchars((string) ($payment['orNumber'] ?? '')); ?>" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="date" class="form-label">Payment Date</label>
                                                <input type="text" class="form-control" id="date" name="date" value="<?php echo htmlspecialchars((string) ($payment['paymentDate'] ?? '')); ?>" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="amount" class="form-label">Payment Amount</label>
                                                <input type="text" class="form-control" id="amount" name="amount" value="<?php echo htmlspecialchars((string) ($payment['amount'] ?? '')); ?>" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="payAgent" class="form-label">Payment Agent</label>
                                                <select class="form-control" name="payAgent" id="payAgent">
                                                    <option value="Coordinator" <?php echo (($payment['payAgent'] ?? '') === 'Coordinator') ? 'selected' : ''; ?>>Coordinator</option>
                                                    <option value="Direct" <?php echo (($payment['payAgent'] ?? '') === 'Direct') ? 'selected' : ''; ?>>Direct</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button class="btn btn-info" name="submit" type="submit" value="submit">Submit form</button>
                                    </div>
                                </form>
                                <script>
                                    (() => {
                                        "use strict";
                                        const forms = document.querySelectorAll(".needs-validation");
                                        Array.from(forms).forEach((form) => {
                                            form.addEventListener("submit", (event) => {
                                                if (!form.checkValidity()) {
                                                    event.preventDefault();
                                                    event.stopPropagation();
                                                }
                                                form.classList.add("was-validated");
                                            }, false);
                                        });
                                    })();
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include_once 'footer.php'; ?>
    </div>
    <?php renderFooterScripts(); ?>
</body>
</html>
