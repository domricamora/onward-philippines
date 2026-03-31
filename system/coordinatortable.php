<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin(3.0);
$employeeRepository = new EmployeeRepository($conn);
$coordinators = $employeeRepository->listEmployees(null, 4, false);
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
                            <h3 class="mb-0">Coordinator List</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Coordinator List</li>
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
                                    <h3 class="card-title">Onward Philippines Coordinators</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" data-page-size="50" data-title="Coordinator List">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">#</th>
                                                <th data-sort-index="1">Name</th>
                                                <th data-sort-index="2">Cellphone</th>
                                                <th data-sort-index="3">Address</th>
                                                <th data-sort-index="4">Company ID No.</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($coordinators as $coordinator) { ?>
                                                <tr class="align-middle">
                                                    <td><?php echo (int) $coordinator['employeeId']; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $coordinator['fullName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $coordinator['phoneNumber']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $coordinator['address']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $coordinator['currentId']); ?></td>
                                                    <td>
                                                        <?php if ((float) $currentUser['userLevel'] <= 3.0) { ?>
                                                            <a class="btn btn-primary btn-sm" href="employeedetail.php?employeeId=<?php echo (int) $coordinator['employeeId']; ?>&return=coordinators">View</a>
                                                            <a class="btn btn-warning btn-sm" href="employeeedit.php?employeeId=<?php echo (int) $coordinator['employeeId']; ?>&return=coordinators">Edit</a>
                                                            <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                                <a class="btn btn-danger btn-sm" href="employeedelete.php?employeeId=<?php echo (int) $coordinator['employeeId']; ?>">Delete</a>
                                                            <?php } ?>
                                                            <a class="btn btn-success btn-sm" href="memberlist.php?employeeId=<?php echo (int) $coordinator['employeeId']; ?>&return=coordinators">View Members</a>
                                                        <?php } else { ?>
                                                            <em>You are not authorized.</em>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer clearfix">
                                    <a class="btn btn-success" href="index.php">Back</a>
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
