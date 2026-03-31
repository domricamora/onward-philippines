<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin();

$paymentRepository = new PaymentRepository($conn);
$memberId = isset($_GET['memberId']) ? (int) $_GET['memberId'] : 0;
$payments = $memberId > 0 ? $paymentRepository->listMemberPayments($memberId, 'paid') : [];
$memberName = $payments[0]['memberName'] ?? '';
$totalAmount = 0.0;
$backUrl = (string) ($_SERVER['HTTP_REFERER'] ?? 'memberlist.php');
?>
<!DOCTYPE html>
<html lang="en">
<?php include_once 'head.php'; ?>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php include_once 'header.php'; ?>
        <?php include_once 'sidebar.php'; ?>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Paid Member Payments</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Paid Member Payments</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-6 page-card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <?php echo $memberName !== '' ? htmlspecialchars($memberName) . ' Paid Payments' : 'Paid Member Payments'; ?>
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" data-page-size="50" data-title="Paid Member Payments">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">#</th>
                                                <th data-sort-index="1">Member Name</th>
                                                <th data-sort-index="2">Referring Agent / Employee</th>
                                                <th data-sort-index="3">Due Date</th>
                                                <th data-sort-index="4">Payment Date</th>
                                                <th data-sort-index="5">OR Number</th>
                                                <th data-sort-index="6">Amount</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($payments as $index => $payment) {
                                                $totalAmount += (float) $payment['amount'];
                                            ?>
                                                <tr class="align-middle">
                                                    <td><?php echo $index + 1; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['memberName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['employeeName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['dueDate']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['paymentDate']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['orNumber']); ?></td>
                                                    <td><?php echo number_format((float) $payment['amount'], 2); ?></td>
                                                    <td>
                                                        <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                            <a class="btn btn-warning btn-sm" href="editpayment.php?paymentId=<?php echo (int) $payment['paymentId']; ?>">Edit Payment</a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                            <tr>
                                                <td colspan="6" class="text-end"><strong>Total Amount</strong></td>
                                                <td><strong><?php echo number_format($totalAmount, 2); ?></strong></td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer clearfix">
                                    <a class="btn btn-success" href="<?php echo htmlspecialchars($backUrl); ?>">Back To Member List</a>
                                </div>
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
