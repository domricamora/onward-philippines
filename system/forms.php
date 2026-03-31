<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin();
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
                            <h3 class="mb-0">Forms Center</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Forms Center</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row g-4">
                        <div class="col-xl-4 col-md-6">
                            <div class="card page-card h-100">
                                <div class="card-header"><h3 class="card-title mb-0">Member Registration</h3></div>
                                <div class="card-body">
                                    <p class="text-muted mb-3">Create a new member record and continue to membership setup.</p>
                                    <a class="btn btn-primary" href="newmember.php">Open Member Form</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="card page-card h-100">
                                <div class="card-header"><h3 class="card-title mb-0">Membership Setup</h3></div>
                                <div class="card-body">
                                    <p class="text-muted mb-3">Pick an existing member first, then generate the membership schedule.</p>
                                    <a class="btn btn-primary" href="membertable.php">Browse Members</a>
                                </div>
                            </div>
                        </div>
                        <?php if ((float) ($currentUser['userLevel'] ?? 99) <= 3.0) { ?>
                            <div class="col-xl-4 col-md-6">
                                <div class="card page-card h-100">
                                    <div class="card-header"><h3 class="card-title mb-0">Coordinator Registration</h3></div>
                                    <div class="card-body">
                                        <p class="text-muted mb-3">Add a coordinator or staff account with the current responsive form.</p>
                                        <a class="btn btn-primary" href="newemployee.php">Open Employee Form</a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </main>

        <?php include_once 'footer.php'; ?>
    </div>
    <?php renderFooterScripts(); ?>
</body>
</html>
