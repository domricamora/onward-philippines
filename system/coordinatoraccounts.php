<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireExactUserLevel(1.0);

$employeeRepository = new EmployeeRepository($conn);
$coordinators = $employeeRepository->listCoordinatorsWithCurrentCollectibles();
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
                            <h3 class="mb-0">Coordinator Collectibles</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Coordinator Collectibles</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                        <h4 class="mb-0">Current Collectibles Per Coordinator</h4>
                    </div>
                    <div class="row g-4 mb-4">
                        <?php foreach ($coordinators as $coordinator) { ?>
                            <div class="col-xl-3 col-md-6" data-coordinator-card>
                                <div class="small-box coordinator-collectible-card">
                                    <div class="inner">
                                        <h6><?php echo htmlspecialchars((string) $coordinator['fullName']); ?></h6>
                                        <p>Collectibles: <?php echo number_format((float) $coordinator['collectibleAmount'], 2); ?></p>
                                        <p class="mb-0">Late Payables: <?php echo (int) $coordinator['collectibleCount']; ?> | No.: <?php echo htmlspecialchars((string) $coordinator['phoneNumber']); ?></p>
                                    </div>
                                    <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
                                    </svg>
                                    <a href="coordinatorards.php?employeeId=<?php echo (int) $coordinator['employeeId']; ?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                        Collectible Details <i class="bi bi-link-45deg"></i>
                                    </a>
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
