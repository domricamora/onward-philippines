<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireExactUserLevel(1.0);
$employeeRepository = new EmployeeRepository($conn);
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formname'] ?? '') === 'addnewemployee') {
    $newEmployeeId = $employeeRepository->createEmployee([
        'fullName' => trim((string) $_POST['fullName']),
        'phoneNumber' => trim((string) $_POST['phoneNumber']),
        'userLevel' => trim((string) $_POST['userLevel']),
        'position' => trim((string) $_POST['position']),
        'currentId' => trim((string) $_POST['currentId']),
        'username' => trim((string) $_POST['username']),
        'password' => password_hash((string) $_POST['password'], PASSWORD_DEFAULT),
        'dateRegistered' => trim((string) $_POST['dateRegistered']),
    ]);

    if ($newEmployeeId !== null) {
        header('Location: employeedetail.php?employeeId=' . $newEmployeeId);
        exit;
    }

    $errorMessage = 'Error adding employee to company.';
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
                            <h3 class="mb-0">Add New Coordinator</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">New Coordinator</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <div class="card card-info card-outline mb-4 page-card">
                                <div class="card-header">
                                    <div class="card-title">Add New Coordinator</div>
                                </div>
                                <form action="newemployee.php" method="post" class="needs-validation" novalidate>
                                    <input type="hidden" id="formname" name="formname" value="addnewemployee">
                                    <div class="card-body">
                                        <?php if ($errorMessage !== '') { ?>
                                            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                                        <?php } ?>
                                        <div class="row g-3">
                                            <div class="col-md-8"><label for="fullName" class="form-label">Full Name</label><input type="text" class="form-control" id="fullName" name="fullName" required></div>
                                            <div class="col-md-4"><label for="phoneNumber" class="form-label">Phone Number</label><input type="text" class="form-control" id="phoneNumber" name="phoneNumber" required></div>
                                            <div class="col-md-4">
                                                <label for="userLevel" class="form-label">User Level</label>
                                                <select class="form-select" id="userLevel" name="userLevel" required>
                                                    <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                        <option value="1">Administrator</option>
                                                        <option value="2">Office Manager</option>
                                                        <option value="2.5">Teller</option>
                                                        <option value="3">Clerk</option>
                                                        <option value="4" selected>Agent/Coordinator</option>
                                                    <?php } else { ?>
                                                        <option value="4" selected>Agent/Coordinator</option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-4"><label for="position" class="form-label">Position / Job Title</label><input type="text" class="form-control" id="position" name="position" required></div>
                                            <div class="col-md-4"><label for="currentId" class="form-label">Office ID Number</label><input type="text" class="form-control" id="currentId" name="currentId" required></div>
                                            <div class="col-md-4"><label for="username" class="form-label">Username</label><input type="text" class="form-control" id="username" name="username" required></div>
                                            <div class="col-md-4"><label for="password" class="form-label">Password</label><input type="password" class="form-control" id="password" name="password" required></div>
                                            <div class="col-md-3"><label for="dateRegistered" class="form-label">Registration Date</label><input type="text" class="form-control" id="dateRegistered" name="dateRegistered" value="<?php echo date('m/d/Y'); ?>" required></div>
                                            <div class="col-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required>
                                                    <label class="form-check-label" for="invalidCheck">I agree that all information entered herein are true and correct</label>
                                                    <div class="invalid-feedback">You must agree before submitting.</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button class="btn btn-info" name="submit" type="submit" value="submit">Add Staff</button>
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
