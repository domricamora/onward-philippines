<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin(3.0);

$employeeRepository = new EmployeeRepository($conn);
$employeeId = isset($_GET['employeeId']) ? (int) $_GET['employeeId'] : (int) ($_POST['employeeId'] ?? 0);
$returnTarget = (string) ($_GET['return'] ?? ($_POST['return'] ?? ''));
$employee = $employeeId > 0 ? $employeeRepository->findById($employeeId) : null;

if (!$employee) {
    header('Location: employeetable.php');
    exit;
}

if ((float) $currentUser['userLevel'] > 1.0 && (float) ($employee['userLevel'] ?? 0) !== 4.0) {
    header('Location: coordinatortable.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formname'] ?? '') === 'editemployee') {
    $updated = $employeeRepository->updateEmployee($employeeId, [
        'fullName' => trim((string) $_POST['fullName']),
        'phoneNumber' => trim((string) $_POST['phoneNumber']),
        'address' => trim((string) $_POST['address']),
        'userLevel' => (float) $currentUser['userLevel'] === 1.0 ? trim((string) $_POST['userLevel']) : '4',
        'position' => trim((string) $_POST['position']),
        'currentId' => trim((string) $_POST['currentId']),
        'username' => trim((string) $_POST['username']),
        'dateRegistered' => trim((string) $_POST['dateRegistered']),
    ]);

    $destination = $updated ? 'employeedetail.php?employeeId=' . $employeeId : 'employeeedit.php?employeeId=' . $employeeId;
    if ($returnTarget !== '') {
        $destination .= '&return=' . rawurlencode($returnTarget);
    }
    header('Location: ' . $destination);
    exit;
}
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
                            <h3 class="mb-0">Edit Coordinator Details</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Coordinator Details</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-info card-outline mb-4 page-card">
                                <div class="card-header">
                                    <div class="card-title">Edit Coordinator Record</div>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-4">
                                            <form action="upload2.php" method="post" enctype="multipart/form-data">
                                                <label for="fileToUpload" class="form-label">Select image to upload</label>
                                                <input type="file" name="fileToUpload" id="fileToUpload" class="form-control">
                                                <input type="hidden" value="<?php echo (int) $employeeId; ?>" name="id" id="id">
                                                <button type="submit" name="submit" class="btn btn-secondary mt-2">Upload Image</button>
                                            </form>
                                        </div>
                                        <?php if (!empty($employee['upload'])) { ?>
                                            <div class="col-md-2">
                                                <img style="max-width:150px;height:auto;margin:20px 20px;" src="uploads/<?php echo htmlspecialchars((string) $employee['upload']); ?>" alt="Employee photo">
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <form action="employeeedit.php" method="post" class="needs-validation" novalidate>
                                        <input type="hidden" id="formname" name="formname" value="editemployee">
                                        <input type="hidden" id="employeeId" name="employeeId" value="<?php echo (int) $employeeId; ?>">
                                        <input type="hidden" id="return" name="return" value="<?php echo htmlspecialchars($returnTarget); ?>">
                                        <div class="row g-3">
                                            <div class="col-md-8">
                                                <label for="fullName" class="form-label">Full Name</label>
                                                <input type="text" class="form-control" id="fullName" name="fullName" value="<?php echo htmlspecialchars((string) $employee['fullName']); ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="phoneNumber" class="form-label">Phone Number</label>
                                                <input type="text" class="form-control" id="phoneNumber" name="phoneNumber" value="<?php echo htmlspecialchars((string) $employee['phoneNumber']); ?>" required>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="address" class="form-label">Address</label>
                                                <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars((string) $employee['address']); ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="userLevel" class="form-label">User Level</label>
                                                <select class="form-select" id="userLevel" name="userLevel" required>
                                                    <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                        <option value="1" <?php echo (string) $employee['userLevel'] === '1' ? 'selected' : ''; ?>>Administrator</option>
                                                        <option value="2" <?php echo (string) $employee['userLevel'] === '2' ? 'selected' : ''; ?>>Office Manager</option>
                                                        <option value="2.5" <?php echo (string) $employee['userLevel'] === '2.5' ? 'selected' : ''; ?>>Teller</option>
                                                        <option value="3" <?php echo (string) $employee['userLevel'] === '3' ? 'selected' : ''; ?>>Clerk</option>
                                                        <option value="4" <?php echo (string) $employee['userLevel'] === '4' ? 'selected' : ''; ?>>Coordinator</option>
                                                    <?php } else { ?>
                                                        <option value="4" selected>Coordinator</option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="position" class="form-label">Position / Job Title</label>
                                                <input type="text" class="form-control" id="position" name="position" value="<?php echo htmlspecialchars((string) $employee['position']); ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="currentId" class="form-label">Office ID Number</label>
                                                <input type="text" class="form-control" id="currentId" name="currentId" value="<?php echo htmlspecialchars((string) $employee['currentId']); ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="username" class="form-label">Username</label>
                                                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars((string) $employee['username']); ?>" readonly>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="dateRegistered" class="form-label">Registration Date</label>
                                                <input type="text" class="form-control" id="dateRegistered" name="dateRegistered" value="<?php echo htmlspecialchars((string) $employee['dateRegistered']); ?>" required>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required>
                                                    <label class="form-check-label" for="invalidCheck">I agree that all information entered herein are true and correct</label>
                                                    <div class="invalid-feedback">You must agree before submitting.</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer px-0 mt-3">
                                            <button class="btn btn-info" name="submit" type="submit" value="submit">Update Employee Information</button>
                                            <a class="btn btn-success" href="<?php echo htmlspecialchars($backUrl); ?>">Back</a>
                                        </div>
                                    </form>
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
