<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin();
$userLevel = (float) $currentUser['userLevel'];

// Only administrators (level 1) may recalculate / revive and change payment schemes.
// All other users (office managers, tellers, area managers, agents) are denied.
if ($userLevel !== 1.0) {
    header('Location: index.php');
    exit;
}

$employeeScope = null; // administrators see all accounts

$paymentRepository = new PaymentRepository($conn);
$paymentSchemes = ['Monthly', 'Quarterly', 'Semi Annual', 'Annual'];
$sessionTokenKey = 'recalculate_scheme_token';

if (empty($_SESSION[$sessionTokenKey]) || !is_string($_SESSION[$sessionTokenKey])) {
    $_SESSION[$sessionTokenKey] = bin2hex(random_bytes(32));
}

$csrfToken = (string) $_SESSION[$sessionTokenKey];
$memberId = (int) ($_POST['memberId'] ?? $_GET['memberId'] ?? 0);
$selectedMode = trim((string) ($_POST['modeOfPayment'] ?? $_GET['mode'] ?? ''));
$search = trim((string) ($_GET['search'] ?? ''));
$pageSize = 25;
$requestedPage = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
$page = min(1000000, max(1, $requestedPage === false ? 1 : $requestedPage));
$errorMessage = '';
$successMessage = isset($_GET['success']) ? 'The account was recalculated and reactivated.' : '';
$accounts = [];
$hasNextPage = false;
$selectedAccount = null;

try {
    $accounts = $paymentRepository->listAccountsForRecalculation(
        $pageSize + 1,
        ($page - 1) * $pageSize,
        null,
        $employeeScope,
        $search
    );
    $hasNextPage = count($accounts) > $pageSize;

    if ($hasNextPage) {
        array_pop($accounts);
    }

    if ($memberId > 0) {
        if ($selectedMode !== '' && !in_array($selectedMode, $paymentSchemes, true)) {
            $errorMessage = 'Choose a valid payment scheme before previewing.';
        } else {
            $selectedAccount = $paymentRepository->previewMembershipRecalculation(
                $memberId,
                $selectedMode !== '' ? $selectedMode : null,
                $employeeScope
            );
            $selectedMode = (string) ($selectedAccount['newModeOfPayment'] ?? '');
        }

        if (!$selectedAccount && $errorMessage === '') {
            $errorMessage = 'This member does not have an outstanding or forfeited account eligible for recalculation.';
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selectedAccount) {
        $submittedToken = (string) ($_POST['csrfToken'] ?? '');

        if (!hash_equals($csrfToken, $submittedToken)) {
            $errorMessage = 'This request could not be verified. Reload the page and try again.';
        } else {
            $paymentId = $paymentRepository->recalculateMembershipSchedule($memberId, $selectedMode, $employeeScope);

            if ($paymentId > 0) {
                header('Location: addpayment.php?paymentId=' . $paymentId);
                exit;
            }

            header('Location: recalculatescheme.php?success=1');
            exit;
        }
    }
} catch (Throwable $exception) {
    error_log('Payment scheme recalculation failed: ' . $exception->getMessage());
    $errorMessage = 'The account could not be recalculated. Review the member payment schedule before trying again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include_once 'head.php'; ?>
    <style>
        .stat-card {
            background: #fff;
            border-left: 4px solid #dee2e6;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .stat-card .text-uppercase {
            letter-spacing: 0.5px;
            font-size: 0.75rem;
            color: #475569 !important;
        }
        .stat-card .fw-bold {
            color: #0f172a !important;
        }
        .stat-card .text-success { color: #15803d !important; }
        .stat-card .text-primary { color: #1d4ed8 !important; }
        .stat-card .text-danger { color: #b91c1c !important; }
        .member-identity .text-muted { color: #475569 !important; }
        .member-identity .fw-bold.fs-4 {
            font-size: 1.5rem;
            color: #0f172a !important;
        }
        .member-identity .fw-bold { color: #ffffff !important; }
        .member-identity .border-secondary { border-color: #cbd5e1 !important; }
        .form-select {
            background-color: #ffffff !important;
            color: #212529 !important;
            border: 1px solid #ced4da !important;
        }
        .form-select:focus {
            background-color: #ffffff !important;
            color: #212529 !important;
            border-color: #86b7fe !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
        }
        .form-select option {
            background-color: #ffffff !important;
            color: #212529 !important;
        }
        .recalc-breakdown .text-muted { color: #475569 !important; }
        .recalc-breakdown .fw-semibold { color: #0f172a !important; }
        .card.bg-light { background: #f8fafc !important; }
        .card.bg-light .text-muted { color: #475569 !important; }
        .card.bg-light h5, .card.bg-light .fw-semibold { color: #0f172a !important; }
        .badge.bg-warning { color: #000 !important; }
        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }
    </style>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php include_once 'header.php'; ?>
        <?php include_once 'sidebar.php'; ?>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Change Payment Scheme / Revive Account</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Recalculate / Revive</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <?php if ($errorMessage !== '') { ?>
                        <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($errorMessage); ?></div>
                    <?php } ?>
                    <?php if ($successMessage !== '') { ?>
                        <div class="alert alert-success" role="status"><?php echo htmlspecialchars($successMessage); ?></div>
                    <?php } ?>

                    <?php if ($selectedAccount) { ?>
                        <div class="card page-card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0">Recalculation Preview</h3>
                                <span class="badge bg-<?php echo strtolower((string) $selectedAccount['memberStatus']) === 'forfeited' ? 'warning' : 'success'; ?>">
                                    <?php echo htmlspecialchars((string) $selectedAccount['memberStatus']); ?>
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="member-identity mb-3 text-center">
                                    <div class="d-flex align-items-center justify-content-center gap-3">
                                        <div>
                                            <div class="text-muted small">Member</div>
                                            <div class="fw-bold fs-4" style="color: #ffffff !important;"><?php echo htmlspecialchars((string) $selectedAccount['memberName']); ?></div>
                                            <div class="text-muted small">Member #<?php echo (int) $memberId; ?></div>
                                        </div>
                                        <div class="border-start border-end border-secondary px-3">
                                            <div class="text-muted small">Membership Type</div>
                                            <div class="fw-bold"><?php echo htmlspecialchars((string) $selectedAccount['membershipType']); ?></div>
                                        </div>
                                        <div>
                                            <div class="text-muted small">Current Scheme</div>
                                            <div class="fw-bold"><?php echo htmlspecialchars((string) $selectedAccount['modeOfPayment']); ?></div>
                                        </div>
                                        <?php if (!empty($selectedAccount['latestPaymentDate'])): ?>
                                        <div>
                                            <div class="text-muted small">Last Payment Date</div>
                                            <div class="fw-bold"><?php echo htmlspecialchars((string) $selectedAccount['latestPaymentDate']); ?></div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="recalc-stats row g-3 mb-4">
                                    <div class="col-md-3 col-sm-6">
                                        <div class="stat-card border rounded-3 p-3 h-100">
                                            <div class="text-muted small fw-semibold text-uppercase">Contract Total</div>
                                            <div class="fw-bold fs-5"><?php echo number_format((float) $selectedAccount['contractTotal'], 2); ?></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="stat-card border rounded-3 p-3 h-100">
                                            <div class="text-muted small fw-semibold text-uppercase">Paid to Date</div>
                                            <div class="fw-bold fs-5 text-success"><?php echo number_format((float) $selectedAccount['paidAmount'], 2); ?></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="stat-card border rounded-3 p-3 h-100">
                                            <div class="text-muted small fw-semibold text-uppercase">Balance Remaining</div>
                                            <div class="fw-bold fs-5 text-primary"><?php echo number_format((float) $selectedAccount['remainingBalance'], 2); ?></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="stat-card border rounded-3 p-3 h-100">
                                            <div class="text-muted small fw-semibold text-uppercase">Past Due</div>
                                            <div class="fw-bold fs-5 text-danger"><?php echo number_format((float) $selectedAccount['pastDueAmount'], 2); ?></div>
                                        </div>
                                    </div>
                                </div>

                                <form method="get" action="recalculatescheme.php" class="row g-3 align-items-end mb-4" id="recalculation-preview-form">
                                    <input type="hidden" name="memberId" value="<?php echo (int) $memberId; ?>">
                                    <div class="col-md-5 col-lg-4">
                                        <label for="modeOfPayment" class="form-label">New payment scheme</label>
                                        <select class="form-select" id="modeOfPayment" name="mode" required>
                                            <?php foreach ($paymentSchemes as $scheme) { ?>
                                                <option value="<?php echo htmlspecialchars($scheme); ?>" <?php echo $selectedMode === $scheme ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($scheme); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-outline-primary" type="submit">Update preview</button>
                                    </div>
                                </form>

                                <div class="card bg-light border rounded-3 mb-4 p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0">Amount Due at Confirmation</h5>
                                        <span class="badge bg-primary fs-6"><?php echo number_format((float) $selectedAccount['amountDueNow'], 2); ?></span>
                                    </div>
                                    <p class="text-muted small mb-3">
                                        Includes <?php echo number_format((float) $selectedAccount['pastDueAmount'], 2); ?> in past dues plus one <?php echo htmlspecialchars($selectedMode); ?> installment, capped at the remaining balance.
                                    </p>
                                    <div class="recalc-breakdown">
                                        <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                                            <span class="text-muted">New Scheme Installment</span>
                                            <span class="fw-semibold"><?php echo number_format((float) $selectedAccount['newInstallmentAmount'], 2); ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                                            <span class="text-muted">Future Balance (after due now)</span>
                                            <span class="fw-semibold"><?php echo number_format((float) $selectedAccount['futureBalance'], 2); ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Future Installments</span>
                                            <span class="fw-semibold"><?php echo number_format((int) $selectedAccount['futureInstallmentCount']); ?></span>
                                        </div>
                                    </div>
                                    <?php if (!empty($selectedAccount['nextDueDate'])) { ?>
                                        <div class="mt-3 d-flex justify-content-between">
                                            <span class="text-muted">Next Due Date</span>
                                            <span class="fw-semibold"><?php echo htmlspecialchars((string) $selectedAccount['nextDueDate']); ?></span>
                                        </div>
                                    <?php } ?>
                                </div>

                                <p class="text-muted mb-0" id="recalculation-preview-status" role="status">
                                    The contract total stays unchanged. Confirming replaces the unpaid schedule, reactivates the account,
                                    and opens the payment form for the amount due now. No changes are made by previewing.
                                </p>
                            </div>
                            <div class="card-footer d-flex flex-wrap gap-2 justify-content-between">
                                <form method="post" action="recalculatescheme.php">
                                    <input type="hidden" name="memberId" value="<?php echo (int) $memberId; ?>">
                                    <input type="hidden" name="modeOfPayment" value="<?php echo htmlspecialchars($selectedMode); ?>">
                                    <input type="hidden" name="csrfToken" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                    <button class="btn btn-warning btn-lg px-4" id="confirm-recalculation" type="submit">
                                        <i class="bi bi-check2-circle me-2"></i>Confirm, Recalculate &amp; Revive
                                    </button>
                                </form>
                                <a class="btn btn-outline-secondary" href="recalculatescheme.php">Back to Accounts</a>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="card page-card">
                        <div class="card-header">
                            <h3 class="card-title"><?php echo $employeeScope === null ? 'Accounts needing attention' : 'Your referred accounts needing attention'; ?></h3>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">
                                Preview a new payment scheme for members with unpaid installments or a forfeited account. Past dues are included in the amount due at confirmation.
                                <?php if ($employeeScope !== null) { ?>Only accounts referred by your employee account are available here.<?php } ?>
                            </p>
                            <div class="mb-3">
                                <form method="get" action="recalculatescheme.php" class="d-flex">
                                    <input type="hidden" name="page" value="1">
                                    <input type="text" name="search" class="form-control" placeholder="Search members by name..." value="<?php echo htmlspecialchars($search); ?>" aria-label="Search members">
                                    <?php if ($search !== ''): ?>
                                    <button type="submit" class="btn btn-outline-secondary ms-2">Clear</button>
                                    <?php else: ?>
                                    <button type="submit" class="btn btn-primary ms-2">Search</button>
                                    <?php endif; ?>
                                </form>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped align-middle" data-no-paginate="true" data-title="Accounts Needing Attention">
                                    <thead>
                                        <tr>
                                            <th>Member ID</th>
                                            <th>Member</th>
                                            <th>Status</th>
                                            <th>Membership</th>
                                            <th>Current Scheme</th>
                                            <th>Balance</th>
                                            <th>Past Due</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($accounts as $account) {
                                            $balance = max(0, (int) $account['contractTotal'] - (int) $account['paidAmount']);
                                        ?>
                                            <tr>
                                                <td><?php echo (int) $account['memberId']; ?></td>
                                                <td><?php echo htmlspecialchars((string) $account['memberName']); ?></td>
                                                <td><?php echo htmlspecialchars((string) $account['memberStatus']); ?></td>
                                                <td><?php echo htmlspecialchars((string) $account['membershipType']); ?></td>
                                                <td><?php echo htmlspecialchars((string) $account['modeOfPayment']); ?></td>
                                                <td><?php echo number_format((float) $balance, 2); ?></td>
                                                <td><?php echo number_format((float) $account['pastDueAmount'], 2); ?></td>
                                                <td>
                                                    <a class="btn btn-primary btn-sm" href="recalculatescheme.php?memberId=<?php echo (int) $account['memberId']; ?>">
                                                        Recalculate / Revive
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php if ($accounts === []) { ?>
                                <div class="text-center text-muted py-4">No accounts currently need recalculation.</div>
                            <?php } ?>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <a class="btn btn-outline-secondary <?php echo $page <= 1 ? 'disabled' : ''; ?>"
                               href="recalculatescheme.php?page=<?php echo max(1, $page - 1); ?><?php echo $search !== '' ? '&search=' . urlencode($search) : ''; ?>"
                               <?php echo $page <= 1 ? 'aria-disabled="true" tabindex="-1"' : ''; ?>>
                                Previous
                            </a>
                            <span class="text-muted">Page <?php echo number_format($page); ?></span>
                            <a class="btn btn-outline-secondary <?php echo !$hasNextPage ? 'disabled' : ''; ?>"
                               href="recalculatescheme.php?page=<?php echo $page + 1; ?><?php echo $search !== '' ? '&search=' . urlencode($search) : ''; ?>"
                               <?php echo !$hasNextPage ? 'aria-disabled="true" tabindex="-1"' : ''; ?>>
                                Next
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include_once 'footer.php'; ?>
    </div>
    <?php renderFooterScripts(); ?>
    <?php if ($selectedAccount) { ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const previewForm = document.getElementById('recalculation-preview-form');
                const schemeSelect = document.getElementById('modeOfPayment');
                const confirmButton = document.getElementById('confirm-recalculation');
                const previewStatus = document.getElementById('recalculation-preview-status');

                if (!previewForm || !schemeSelect || !confirmButton || !previewStatus) {
                    return;
                }

                schemeSelect.addEventListener('change', function () {
                    // Submit the form to update the preview with the new payment scheme
                    previewForm.submit();
                });
            });
        </script>
    <?php } ?>
</body>
</html>
