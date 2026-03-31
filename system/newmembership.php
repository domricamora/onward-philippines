<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireLogin(3.0);

$paymentRepository = new PaymentRepository($conn);
$memberRepository = new MemberRepository($conn);
$employeeRepository = new EmployeeRepository($conn);

$memberId = isset($_GET['memberId']) ? (int) $_GET['memberId'] : (int) ($_POST['memberId'] ?? 0);
$member = $memberId > 0 ? $memberRepository->findById($memberId) : null;
$employees = $employeeRepository->listEmployees(null, 4, false);
$errorMessage = '';
$createdMembershipId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formname'] ?? '') === 'addmembership') {
    $createdMembershipId = $paymentRepository->createMembershipWithSchedule([
        'memberId' => (int) $_POST['memberId'],
        'applicationDate' => trim((string) $_POST['applicationDate']),
        'applicationFormNumber' => trim((string) $_POST['applicationFormNumber']),
        'membershipType' => trim((string) $_POST['membershipType']),
        'modeOfPayment' => trim((string) $_POST['modeOfPayment']),
        'paymentMethod' => trim((string) $_POST['paymentMethod']),
        'referringId' => (int) $_POST['referringId'],
        'beneficiaryFullName' => trim((string) $_POST['beneficiaryFullName']),
        'beneficiaryAge' => trim((string) $_POST['beneficiaryAge']),
        'beneficiaryAddress' => trim((string) $_POST['beneficiaryAddress']),
        'beneficiaryRelationship' => trim((string) $_POST['beneficiaryRelationship']),
    ]);

    if ($createdMembershipId !== null) {
        header('Location: membershipdetail.php?memberId=' . (int) $_POST['memberId']);
        exit;
    }

    $errorMessage = 'Error adding membership registration.';
}

if (!$member) {
    header('Location: newmember.php');
    exit;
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
                            <h3 class="mb-0">Add New Membership</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">New Membership</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row g-4">
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box shadow">
                                <span class="info-box-icon text-bg-success shadow-sm"><i class="bi bi-person-heart"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text"><?php echo htmlspecialchars((string) $member['memberName']); ?></span>
                                    <span class="info-box-number">Member No. : <?php echo (int) $memberId; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card card-info card-outline mb-4 page-card">
                                <div class="card-header">
                                    <div class="card-title">Membership Data</div>
                                </div>
                                <form action="newmembership.php" method="post" class="needs-validation" novalidate>
                                    <input type="hidden" id="formname" name="formname" value="addmembership">
                                    <input type="hidden" name="memberId" id="memberId" value="<?php echo (int) $memberId; ?>">
                                    <div class="card-body">
                                        <?php if ($errorMessage !== '') { ?>
                                            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                                        <?php } ?>
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label for="applicationDate" class="form-label">Application Date</label>
                                                <input type="text" class="form-control" id="applicationDate" name="applicationDate" value="<?php echo date('m/d/Y'); ?>" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="applicationFormNumber" class="form-label">Application Form No.</label>
                                                <input type="text" class="form-control" id="applicationFormNumber" name="applicationFormNumber" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="membershipNumber" class="form-label">Membership No.</label>
                                                <input type="text" class="form-control" id="membershipNumber" name="membershipNumber">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="referringId" class="form-label">Referring Coordinator ID No.</label>
                                                <select class="form-select" id="referringId" name="referringId" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <?php foreach ($employees as $employee) { ?>
                                                        <option value="<?php echo (int) $employee['employeeId']; ?>"><?php echo htmlspecialchars((string) $employee['fullName']); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="membershipType" class="form-label">Membership Type</label>
                                                <select class="form-select" id="membershipType" name="membershipType" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <option value="Gold">Gold</option>
                                                    <option value="Silver">Silver</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="modeOfPayment" class="form-label">Mode of Payment</label>
                                                <select class="form-select" id="modeOfPayment" name="modeOfPayment" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <option value="Monthly">Monthly</option>
                                                    <option value="Quarterly">Quarterly</option>
                                                    <option value="Semi Annual">Semi Annual</option>
                                                    <option value="Annual">Annual</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="paymentMethod" class="form-label">Payment Method</label>
                                                <select class="form-select" id="paymentMethod" name="paymentMethod" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <option value="Cash">Cash</option>
                                                    <option value="E-Wallet">E-Wallet</option>
                                                    <option value="Gcash">Gcash</option>
                                                    <option value="Remittance Send Out">Remittance Send Out</option>
                                                    <option value="Others">Others</option>
                                                </select>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="card-header px-0">
                                                    <h4 class="card-title">Member's Beneficiary</h4>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="beneficiaryFullName" class="form-label">Name</label>
                                                <input type="text" class="form-control" id="beneficiaryFullName" name="beneficiaryFullName" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="beneficiaryAge" class="form-label">Age</label>
                                                <input type="text" class="form-control" id="beneficiaryAge" name="beneficiaryAge" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="beneficiaryRelationship" class="form-label">Relationship to Member</label>
                                                <input type="text" class="form-control" id="beneficiaryRelationship" name="beneficiaryRelationship" required>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="beneficiaryAddress" class="form-label">Address</label>
                                                <input type="text" class="form-control" id="beneficiaryAddress" name="beneficiaryAddress" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <a class="btn btn-success" href="<?php echo htmlspecialchars((string) ($_SERVER['HTTP_REFERER'] ?? 'membertable.php')); ?>">Back To Member List</a>
                                        <button type="submit" class="btn btn-warning">Create Membership</button>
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
