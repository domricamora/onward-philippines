<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin();

$paymentRepository = new PaymentRepository($conn);
$selectedRange = isset($_GET['dateRange']) ? (string) $_GET['dateRange'] : 'daily';
$selectedDueDate = trim((string) ($_GET['setDueDate'] ?? ''));

if ($selectedDueDate !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDueDate) === 1) {
    $selectedDueDate = date('m/d/Y', strtotime($selectedDueDate));
}

$payments = $paymentRepository->listDuePayments($selectedRange, $selectedDueDate !== '' ? $selectedDueDate : null);
$displayDate = $selectedDueDate !== '' ? date('Y-m-d', strtotime($selectedDueDate)) : date('Y-m-d');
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
                            <h3 class="mb-0">Due Payments</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Due Payments</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row g-4">
                        <div class="col-xl-4">
                            <div class="card card-warning card-outline mb-4 page-card">
                                <div class="card-header">
                                    <h3 class="card-title">Filter Due Date</h3>
                                </div>
                                <form action="paymentdue.php" method="get">
                                    <div class="card-body">
                                        <label for="setDueDate" class="form-label">Choose a due date</label>
                                        <input type="date" class="form-control" id="setDueDate" name="setDueDate" value="<?php echo htmlspecialchars($displayDate); ?>">
                                        <p class="form-text mt-2">Use a specific date or the quick filters on the right.</p>
                                    </div>
                                    <div class="card-footer">
                                        <button class="btn btn-warning" type="submit">Apply Date Filter</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="col-xl-8">
                            <div class="card mb-4 page-card">
                                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <h3 class="card-title mb-0">Payment Due Buckets</h3>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a class="btn btn-outline-primary btn-sm" href="paymentdue.php?dateRange=daily">Daily</a>
                                        <a class="btn btn-outline-primary btn-sm" href="paymentdue.php?dateRange=weekly">Weekly</a>
                                        <a class="btn btn-outline-primary btn-sm" href="paymentdue.php?dateRange=monthly">Monthly</a>
                                        <a class="btn btn-outline-primary btn-sm" href="paymentdue.php?dateRange=yearly">Yearly</a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table class="table table-striped align-middle" data-page-size="50" data-title="Due Payments">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">Member ID</th>
                                                <th data-sort-index="1">Member Name</th>
                                                <th data-sort-index="2">Due Amount</th>
                                                <th data-sort-index="3">Paid Amount</th>
                                                <th data-sort-index="4">No. of Payments</th>
                                                <th data-sort-index="5">Due Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($payments as $payment) { ?>
                                                <tr class="align-middle">
                                                    <td><?php echo (int) $payment['memberId']; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['memberName']); ?></td>
                                                    <td><?php echo number_format((float) $payment['amount'], 2); ?></td>
                                                    <td><?php echo number_format((float) $payment['paidAmount'], 2); ?></td>
                                                    <td><?php echo (int) $payment['paidCount']; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['dueDate']); ?></td>
                                                    <td>
                                                        <?php if ((string) $payment['status'] === 'unpaid') { ?>
                                                            <a class="btn btn-success btn-sm" href="addpayment.php?paymentId=<?php echo (int) $payment['paymentId']; ?>">Pay Now</a>
                                                        <?php } else { ?>
                                                            <span class="badge text-bg-success">Paid</span>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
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
