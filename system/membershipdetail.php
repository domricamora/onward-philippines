<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin();

$paymentRepository = new PaymentRepository($conn);
$memberId = isset($_GET['memberId']) ? (int) $_GET['memberId'] : 0;
$membership = $memberId > 0 ? $paymentRepository->findMembershipDetail($memberId) : null;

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
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title h5 fw-bold"><?php echo htmlspecialchars((string) $membership['memberName']); ?></h5>
                                    <?php if ((string) $membership['status'] === 'used') { ?>
                                        <p class="text-danger fw-bold mb-0">USED MEMBERSHIP</p>
                                    <?php } ?>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group">
                                        <li class="list-group-item active">Membership Information</li>
                                        <li class="list-group-item"><strong>Application Date:</strong> <?php echo htmlspecialchars((string) $membership['applicationDate']); ?></li>
                                        <li class="list-group-item"><strong>Application No.:</strong> <?php echo htmlspecialchars((string) $membership['applicationFormNumber']); ?> | <strong>Membership Type:</strong> <?php echo htmlspecialchars((string) $membership['membershipType']); ?></li>
                                        <li class="list-group-item"><strong>Mode of Payment:</strong> <?php echo htmlspecialchars((string) $membership['modeOfPayment']); ?> | <strong>Payment Method:</strong> <?php echo htmlspecialchars((string) $membership['paymentMethod']); ?></li>
                                        <li class="list-group-item"><strong>Referred By:</strong> <?php echo htmlspecialchars((string) $membership['referringName']); ?></li>
                                        <li class="list-group-item list-group-item-success">Beneficiary Information</li>
                                        <li class="list-group-item"><strong>Beneficiary Name:</strong> <?php echo htmlspecialchars((string) $membership['beneficiaryFullName']); ?> | <strong>Age:</strong> <?php echo htmlspecialchars((string) $membership['beneficiaryAge']); ?> | <strong>Relationship:</strong> <?php echo htmlspecialchars((string) $membership['beneficiaryRelationship']); ?></li>
                                        <li class="list-group-item"><strong>Address:</strong> <?php echo htmlspecialchars((string) $membership['beneficiaryAddress']); ?></li>
                                    </ul>
                                </div>
                                <div class="card-footer">
                                    <a class="btn btn-success" href="<?php echo htmlspecialchars($backUrl); ?>">Back To Member List</a>
                                    <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                    <?php if ((string) $membership['status'] === 'used') { ?>
                                        <a class="btn btn-danger" href="usedmembership.php?membershipId=<?php echo (int) $membership['membershipId']; ?>&memberId=<?php echo (int) $memberId; ?>&action=unuse">Used Membership</a>
                                    <?php } else { ?>
                                        <a class="btn btn-warning" href="usedmembership.php?membershipId=<?php echo (int) $membership['membershipId']; ?>&memberId=<?php echo (int) $memberId; ?>&action=use">Set as Used Membership</a>
                                    <?php } ?>
                                    <?php } ?>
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
