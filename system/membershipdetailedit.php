<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireExactUserLevel(1.0);

$paymentRepository = new PaymentRepository($conn);
$employeeRepository = new EmployeeRepository($conn);
$memberId = isset($_GET['memberId']) ? (int) $_GET['memberId'] : (int) ($_POST['update'] ?? 0);

if (isset($_POST['update'])) {
    $updated = $paymentRepository->updateMembershipDetail($memberId, [
        'beneficiaryFullName' => trim((string) $_POST['beneficiaryFullName']),
        'beneficiaryAge' => trim((string) $_POST['beneficiaryAge']),
        'beneficiaryRelationship' => trim((string) $_POST['beneficiaryRelationship']),
        'beneficiaryAddress' => trim((string) $_POST['beneficiaryAddress']),
        'referringId' => (int) $_POST['referringId'],
    ]);

    header('Location: ' . ($updated ? 'membershipdetail.php?memberId=' . $memberId : 'membershipdetailedit.php?memberId=' . $memberId));
    exit;
}

$membership = $memberId > 0 ? $paymentRepository->findMembershipDetail($memberId) : null;
$employees = $employeeRepository->listEmployees(null, 4, false);

if (!$membership) {
    header('Location: membertable.php');
    exit;
}

$backUrl = (string) ($_SERVER['HTTP_REFERER'] ?? 'membertable.php');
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
                            <h3 class="mb-0">Membership Detail</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Membership Detail</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-info card-outline mb-6 page-card">
                                <div class="card-header">
                                    <h5 class="card-title h5 fw-bold"><?php echo htmlspecialchars((string) $membership['memberName']); ?></h5>
                                </div>
                                <form action="membershipdetailedit.php" method="post">
                                    <div class="card-body">
                                        <input type="hidden" name="update" value="<?php echo (int) $memberId; ?>">
                                        <ul class="list-group">
                                            <li class="list-group-item active">Membership Information</li>
                                            <li class="list-group-item"><strong>Application Date:</strong> <?php echo htmlspecialchars((string) $membership['applicationDate']); ?></li>
                                            <li class="list-group-item"><strong>Application No.:</strong> <?php echo htmlspecialchars((string) $membership['applicationFormNumber']); ?> | <strong>Membership Type:</strong> <?php echo htmlspecialchars((string) $membership['membershipType']); ?></li>
                                            <li class="list-group-item"><strong>Mode of Payment:</strong> <?php echo htmlspecialchars((string) $membership['modeOfPayment']); ?> | <strong>Payment Method:</strong> <?php echo htmlspecialchars((string) $membership['paymentMethod']); ?></li>
                                            <li class="list-group-item">
                                                <label for="referringId" class="form-label fw-bold">Referred By</label>
                                                <select class="form-select" id="referringId" name="referringId" required>
                                                    <?php foreach ($employees as $employee) { ?>
                                                        <option value="<?php echo (int) $employee['employeeId']; ?>" <?php echo (int) $employee['employeeId'] === (int) $membership['referringId'] ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars((string) $employee['fullName']); ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </li>
                                            <li class="list-group-item list-group-item-success">Beneficiary Information</li>
                                            <li class="list-group-item">
                                                <label for="beneficiaryFullName" class="form-label fw-bold">Beneficiary Name</label>
                                                <input type="text" class="form-control" id="beneficiaryFullName" name="beneficiaryFullName" value="<?php echo htmlspecialchars((string) $membership['beneficiaryFullName']); ?>" required>
                                            </li>
                                            <li class="list-group-item">
                                                <label for="beneficiaryAge" class="form-label fw-bold">Age</label>
                                                <input type="text" class="form-control" id="beneficiaryAge" name="beneficiaryAge" value="<?php echo htmlspecialchars((string) $membership['beneficiaryAge']); ?>" required>
                                            </li>
                                            <li class="list-group-item">
                                                <label for="beneficiaryRelationship" class="form-label fw-bold">Relationship</label>
                                                <input type="text" class="form-control" id="beneficiaryRelationship" name="beneficiaryRelationship" value="<?php echo htmlspecialchars((string) $membership['beneficiaryRelationship']); ?>" required>
                                            </li>
                                            <li class="list-group-item">
                                                <label for="beneficiaryAddress" class="form-label fw-bold">Address</label>
                                                <input type="text" class="form-control" id="beneficiaryAddress" name="beneficiaryAddress" value="<?php echo htmlspecialchars((string) $membership['beneficiaryAddress']); ?>" required>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="card-footer">
                                        <a class="btn btn-success" href="<?php echo htmlspecialchars($backUrl); ?>">Back To Member List</a>
                                        <button type="submit" class="btn btn-warning">Update Information</button>
                                    </div>
                                </form>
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
