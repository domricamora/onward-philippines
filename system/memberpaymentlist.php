<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin();

$paymentRepository = new PaymentRepository($conn);
$memberId = isset($_GET['memberId']) ? (int) $_GET['memberId'] : 0;
$payments = $memberId > 0 ? $paymentRepository->listMemberPayments($memberId) : [];
$memberName = $payments[0]['memberName'] ?? '';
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
                            <h3 class="mb-0">Member Payment Schedule</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Member Payment Schedule</li>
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
                                        <?php echo $memberName !== '' ? htmlspecialchars($memberName) . ' Payment Schedule' : 'Member Payment Schedule'; ?>
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" data-page-size="50" data-title="Member Payment Schedule">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">#</th>
                                                <th data-sort-index="1">Payment No</th>
                                                <th data-sort-index="2">Member Name</th>
                                                <th data-sort-index="3">Referring Agent / Employee</th>
                                                <th data-sort-index="4">Due Date</th>
                                                <th data-sort-index="5">Payment Date</th>
                                                <th data-sort-index="6">OR Number</th>
                                                <th data-sort-index="7">Amount</th>
                                                <th data-sort-index="8">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($payments as $index => $payment) { ?>
                                                <tr class="align-middle">
                                                    <td><?php echo (int) $payment['paymentId']; ?></td>
                                                    <td><?php echo $index + 1; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['memberName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['employeeName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['dueDate']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['paymentDate']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['orNumber']); ?></td>
                                                    <td><?php echo number_format((float) $payment['amount'], 2); ?></td>
                                                    <td>
                                                        <?php if ((string) $payment['status'] === 'unpaid') { ?>
                                                            <a class="btn btn-success btn-sm" href="addpayment.php?paymentId=<?php echo (int) $payment['paymentId']; ?>">Pay Due Now</a>
                                                        <?php } else { ?>
                                                            <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                                <a class="btn btn-warning btn-sm" href="editpayment.php?paymentId=<?php echo (int) $payment['paymentId']; ?>">Edit Payment</a>
                                                            <?php } ?>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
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
