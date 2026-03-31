<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin(3.0);

$employeeRepository = new EmployeeRepository($conn);
$employeeId = isset($_GET['employeeId']) ? (int) $_GET['employeeId'] : 0;
$returnTarget = (string) ($_GET['return'] ?? '');
$employee = $employeeId > 0 ? $employeeRepository->findById($employeeId) : null;

if (!$employee) {
    header('Location: employeetable.php');
    exit;
}

if ((float) $currentUser['userLevel'] > 1.0 && (float) ($employee['userLevel'] ?? 0) !== 4.0) {
    header('Location: coordinatortable.php');
    exit;
}

$clientCount = $employeeRepository->clientCount($employeeId);
$backUrl = $returnTarget === 'coordinators' ? 'coordinatortable.php' : 'employeetable.php';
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
                            <h3 class="mb-0">Employee Detail</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Employee Detail</li>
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
                                    <h5 class="card-title h5 fw-bold"><?php echo htmlspecialchars((string) $employee['fullName']); ?></h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($employee['upload'])) { ?>
                                        <img style="max-width:150px;height:auto;margin:20px 20px;" src="uploads/<?php echo htmlspecialchars((string) $employee['upload']); ?>" alt="Employee photo">
                                    <?php } ?>
                                    <ul class="list-group">
                                        <li class="list-group-item active">Personal Information</li>
                                        <li class="list-group-item"><strong>Phone Number:</strong> <?php echo htmlspecialchars((string) $employee['phoneNumber']); ?></li>
                                        <li class="list-group-item"><strong>Address:</strong> <?php echo htmlspecialchars((string) $employee['address']); ?></li>
                                        <li class="list-group-item"><strong>Position:</strong> <?php echo htmlspecialchars((string) $employee['position']); ?> | <strong>User Level:</strong> <?php echo htmlspecialchars((string) $employee['userLevel']); ?> | <strong>Company ID Number:</strong> <?php echo htmlspecialchars((string) $employee['currentId']); ?></li>
                                        <li class="list-group-item"><strong>Date Registered:</strong> <?php echo htmlspecialchars((string) $employee['dateRegistered']); ?> | <strong>Username:</strong> <?php echo htmlspecialchars((string) $employee['username']); ?> | <strong>Number of Clients:</strong> <?php echo $clientCount; ?></li>
                                    </ul>
                                </div>
                                <div class="card-footer">
                                    <a class="btn btn-success" href="<?php echo htmlspecialchars($backUrl); ?>">Back</a>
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
