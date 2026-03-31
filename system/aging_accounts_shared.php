<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireLogin();

$paymentRepository = new PaymentRepository($conn);
$reportType = isset($agingReportType) ? (string) $agingReportType : 'collectibles';

$reportConfig = [
    'dormant' => [
        'title' => '3 Months Dormant Accounts',
        'description' => 'Accounts with unpaid installments that are 3 months or more late, plus forfeited accounts.',
        'mode' => 'unpaid',
    ],
    'collectibles' => [
        'title' => 'Past Due or Lapse Payment (Collectibles)',
        'description' => 'Lapse payments from one month onwards, grouped as collectible accounts.',
        'mode' => 'collectibles',
    ],
    'matured' => [
        'title' => 'Matured Accounts',
        'description' => 'Members with at least 12 paid installments.',
        'mode' => 'matured',
    ],
];

$config = $reportConfig[$reportType] ?? $reportConfig['collectibles'];

if ($reportType === 'dormant') {
    $config['dataset'] = $paymentRepository->listDormantAccounts();
} elseif ($reportType === 'matured') {
    $config['dataset'] = $paymentRepository->listMaturedAccounts();
} else {
    $config['dataset'] = $paymentRepository->listCollectibleAccounts();
}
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
                            <h3 class="mb-0"><?php echo htmlspecialchars($config['title']); ?></h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($config['title']); ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4 page-card">
                                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <h3 class="card-title mb-0"><?php echo htmlspecialchars($config['description']); ?></h3>
                                    <?php if ($config['mode'] === 'collectibles') { ?>
                                        <div class="d-flex align-items-center gap-2">
                                            <label for="collectibles-sort" class="form-label mb-0 small text-muted">Sort by</label>
                                            <select id="collectibles-sort" class="form-select form-select-sm" style="width:auto;">
                                                <option value="name-asc">Name A-Z</option>
                                                <option value="name-desc">Name Z-A</option>
                                                <option value="amount-desc">Amount High-Low</option>
                                                <option value="amount-asc">Amount Low-High</option>
                                                <option value="months-desc">Months Late High-Low</option>
                                                <option value="months-asc">Months Late Low-High</option>
                                            </select>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="card-body">
                                    <table
                                        class="table table-striped align-middle"
                                        data-page-size="50"
                                        data-title="<?php echo htmlspecialchars($config['title']); ?>"
                                        <?php if ($config['mode'] === 'collectibles') { ?>id="collectibles-table"<?php } ?>
                                    >
                                        <?php if ($config['mode'] === 'matured') { ?>
                                            <thead>
                                                <tr>
                                                    <th data-sort-index="0">Member ID</th>
                                                    <th data-sort-index="1">Name</th>
                                                    <th data-sort-index="2">Paid Amount</th>
                                                    <th data-sort-index="3">No. of Payments</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($config['dataset'] as $row) { ?>
                                                    <tr class="align-middle">
                                                        <td><?php echo (int) $row['memberId']; ?></td>
                                                        <td><?php echo htmlspecialchars((string) $row['memberName']); ?></td>
                                                        <td><?php echo number_format((float) $row['paidAmount'], 2); ?></td>
                                                        <td><?php echo (int) $row['paidCount']; ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        <?php } elseif ($config['mode'] === 'collectibles') { ?>
                                            <thead>
                                                <tr>
                                                    <th data-sort-index="0">Name</th>
                                                    <th data-sort-index="1">Agent</th>
                                                    <th data-sort-index="2">Address</th>
                                                    <th data-sort-index="3">Number</th>
                                                    <th data-sort-index="4">Collectible Amount</th>
                                                    <th data-sort-index="5">Months Late</th>
                                                    <th>Options</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($config['dataset'] as $row) { ?>
                                                    <tr class="align-middle">
                                                        <td><?php echo htmlspecialchars((string) $row['memberName']); ?></td>
                                                        <td><?php echo htmlspecialchars((string) $row['employeeName']); ?></td>
                                                        <td><?php echo htmlspecialchars((string) $row['address']); ?></td>
                                                        <td><?php echo htmlspecialchars((string) $row['contactNumber']); ?></td>
                                                        <td><?php echo number_format((float) $row['collectibleAmount'], 2); ?></td>
                                                        <td><?php echo (int) $row['monthsLate']; ?></td>
                                                        <td>
                                                            <a class="btn btn-success btn-sm" href="addpayment.php?paymentId=<?php echo (int) $row['paymentId']; ?>">Pay Now</a>
                                                            <a class="btn btn-warning btn-sm" href="memberpaymentlist.php?memberId=<?php echo (int) $row['memberId']; ?>">Payment Schedule</a>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        <?php } else { ?>
                                            <thead>
                                                <tr>
                                                    <th data-sort-index="0">Member ID</th>
                                                    <th data-sort-index="1">Name</th>
                                                    <th data-sort-index="2">Due Amount</th>
                                                    <th data-sort-index="3">Due Date</th>
                                                    <th data-sort-index="4">Paid Amount</th>
                                                    <th data-sort-index="5">No. of Payments</th>
                                                    <?php if ($reportType === 'dormant') { ?>
                                                        <th data-sort-index="6">Months Late</th>
                                                        <th data-sort-index="7">Status</th>
                                                    <?php } ?>
                                                    <th>Options</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($config['dataset'] as $row) { ?>
                                                    <tr class="align-middle">
                                                        <td><?php echo (int) $row['memberId']; ?></td>
                                                        <td><?php echo htmlspecialchars((string) $row['memberName']); ?></td>
                                                        <td><?php echo number_format((float) $row['amount'], 2); ?></td>
                                                        <td><?php echo htmlspecialchars((string) $row['dueDate']); ?></td>
                                                        <td><?php echo number_format((float) $row['paidAmount'], 2); ?></td>
                                                        <td><?php echo (int) $row['paidCount']; ?></td>
                                                        <?php if ($reportType === 'dormant') { ?>
                                                            <td><?php echo (int) ($row['monthsLate'] ?? 0); ?></td>
                                                            <td><?php echo htmlspecialchars((string) ($row['memberStatus'] ?? '')); ?></td>
                                                        <?php } ?>
                                                        <td>
                                                            <a class="btn btn-success btn-sm" href="addpayment.php?paymentId=<?php echo (int) $row['paymentId']; ?>">Pay Now</a>
                                                            <a class="btn btn-warning btn-sm" href="memberpaymentlist.php?memberId=<?php echo (int) $row['memberId']; ?>">Payment Schedule</a>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        <?php } ?>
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
    <?php if ($config['mode'] === 'collectibles') { ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const sortSelect = document.getElementById('collectibles-sort');
                const table = document.getElementById('collectibles-table');

                if (!sortSelect || !table) {
                    return;
                }

                const headers = table.querySelectorAll('thead th');
                const sortMap = {
                    'name-asc': { index: 0, direction: 'asc' },
                    'name-desc': { index: 0, direction: 'desc' },
                    'amount-asc': { index: 4, direction: 'asc' },
                    'amount-desc': { index: 4, direction: 'desc' },
                    'months-asc': { index: 5, direction: 'asc' },
                    'months-desc': { index: 5, direction: 'desc' }
                };

                function applySort(value) {
                    const config = sortMap[value];

                    if (!config || !headers[config.index]) {
                        return;
                    }

                    headers[config.index].click();

                    if (config.direction === 'desc') {
                        headers[config.index].click();
                    }
                }

                sortSelect.addEventListener('change', function () {
                    applySort(sortSelect.value);
                });

                applySort(sortSelect.value);
            });
        </script>
    <?php } ?>
</body>
</html>
