<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireExactUserLevel(1.0);
$employeeRepository = new EmployeeRepository($conn);
$employees = $employeeRepository->listEmployees(null, null, true);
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
                            <h3 class="mb-0">Employee List</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Employee List</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6 page-card">
                                <div class="card-header">
                                    <h3 class="card-title">Onward Philippines Employees</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" data-page-size="50" data-title="Employee List">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">#</th>
                                                <th data-sort-index="1">Name</th>
                                                <th data-sort-index="2">Cellphone</th>
                                                <th data-sort-index="3">User Level</th>
                                                <th data-sort-index="4">Position</th>
                                                <th data-sort-index="5">Company ID No.</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($employees as $employee) { ?>
                                                <tr class="align-middle">
                                                    <td><?php echo (int) $employee['employeeId']; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $employee['fullName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $employee['phoneNumber']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $employee['userLevel']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $employee['position']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $employee['currentId']); ?></td>
                                                    <td>
                                                        <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                            <a class="btn btn-primary btn-sm" href="employeedetail.php?employeeId=<?php echo (int) $employee['employeeId']; ?>">View</a>
                                                            <a class="btn btn-warning btn-sm" href="employeeedit.php?employeeId=<?php echo (int) $employee['employeeId']; ?>">Edit</a>
                                                            <a class="btn btn-danger btn-sm" href="employeedelete.php?employeeId=<?php echo (int) $employee['employeeId']; ?>">Delete</a>
                                                        <?php } else { ?>
                                                            <em>You are not authorized.</em>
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
