<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin(3.0);
$memberRepository = new MemberRepository($conn);
$employeeRepository = new EmployeeRepository($conn);

$employeeId = isset($_GET['employeeId']) ? (int) $_GET['employeeId'] : null;
$action = isset($_GET['action']) ? (string) $_GET['action'] : null;
$isModalRequest = isset($_GET['modal']) && $_GET['modal'] === '1';
$returnTarget = (string) ($_GET['return'] ?? '');
$backUrl = $returnTarget === 'coordinators' ? 'coordinatortable.php' : 'index.php';

$members = $memberRepository->listMembers($employeeId, $action, '');
$memberStats = $memberRepository->memberStats($employeeId);
$employeeName = $employeeId ? $employeeRepository->findNameById($employeeId) : 'All';
$renderMemberStatusBadge = static function (string $status): string {
    $normalized = strtolower(trim($status));
    $className = 'is-default';

    if ($normalized === 'active') {
        $className = 'is-active';
    } elseif ($normalized === 'used') {
        $className = 'is-used';
    } elseif ($normalized === 'forfeited') {
        $className = 'is-forfeited';
    } elseif ($normalized === 'restructured') {
        $className = 'is-restructured';
    }

    $label = $status !== '' ? $status : 'No Status';

    return '<span class="member-status-badge ' . $className . '">' . htmlspecialchars($label) . '</span>';
};
?>
<?php if ($isModalRequest) { ?>
    <div class="container-fluid px-0">
        <div class="row g-4 mt-1">
            <div class="col-lg-6 col-12">
                <div class="small-box member-summary-card member-summary-card-paid">
                    <div class="inner">
                        <h3><?php echo $memberStats['paidToday']; ?></h3>
                        <p>Members Under This Coordinator With Payments Posted Today</p>
                    </div>
                    <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
                    </svg>
                    <a href="memberlist.php?action=paid&employeeId=<?php echo (int) $employeeId; ?>&return=<?php echo urlencode($returnTarget); ?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                        View Paid Today <i class="bi bi-link-45deg"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-6 col-12">
                <div class="small-box member-summary-card member-summary-card-unpaid">
                    <div class="inner">
                        <h3><?php echo $memberStats['unpaidToday']; ?></h3>
                        <p>Members Under This Coordinator Due Today And Still Unpaid</p>
                    </div>
                    <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
                    </svg>
                    <a href="memberlist.php?action=unpaid&employeeId=<?php echo (int) $employeeId; ?>&return=<?php echo urlencode($returnTarget); ?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                        View Due Today <i class="bi bi-link-45deg"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="card mb-0 page-card mt-4">
            <div class="card-header">
                <h3 class="card-title">Members</h3>
            </div>
            <div class="card-body">
                <table id="myTable" class="table table-bordered" data-page-size="50" data-title="Members List">
                    <thead>
                        <tr>
                            <th style="width: 4%" data-sort-index="0">#</th>
                            <th style="width: 10%" data-sort-index="1">Member ID</th>
                            <th style="width: 15%" data-sort-index="2">Member Name</th>
                            <th style="width: 24%" data-sort-index="3">User Actions</th>
                            <th style="width: 28%" data-sort-index="4">Member Actions</th>
                            <th style="width: 9%" data-sort-index="5">Note</th>
                            <th style="width: 10%" data-sort-index="6">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($members as $index => $member) { ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo (int) $member['memberId']; ?></td>
                                <td><?php echo htmlspecialchars((string) $member['memberName']); ?></td>
                                <td>
                                    <a class="btn btn-primary btn-sm" href="memberdetail.php?employeeId=<?php echo (int) $employeeId; ?>&memberId=<?php echo (int) $member['memberId']; ?>">View Member Details</a>
                                    <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                    <a class="btn btn-warning btn-sm" href="memberedit.php?employeeId=<?php echo (int) $employeeId; ?>&memberId=<?php echo (int) $member['memberId']; ?>">Edit Information</a>
                                        <a class="btn btn-danger btn-sm" href="memberdelete.php?memberId=<?php echo (int) $member['memberId']; ?>">Delete Member</a>
                                    <?php } ?>
                                </td>
                                <td>
                                    <?php if (!empty($member['membershipId'])) { ?>
                                        <a class="btn btn-success btn-sm" href="membershipdetail.php?memberId=<?php echo (int) $member['memberId']; ?>">View Membership Info</a>
                                        <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                        <a class="btn btn-warning btn-sm" href="membershipdetailedit.php?memberId=<?php echo (int) $member['memberId']; ?>">Edit Membership Info</a>
                                        <?php } ?>
                                        <a class="btn btn-primary btn-sm" href="memberpaymentlist.php?memberId=<?php echo (int) $member['memberId']; ?>">View Payment Schedule</a>
                                        <a class="btn btn-success btn-sm" href="paidpaymentlist.php?memberId=<?php echo (int) $member['memberId']; ?>">View Paid Payments</a>
                                        <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                            <a class="btn btn-danger btn-sm" href="restructurepay.php?employeeId=<?php echo (int) $employeeId; ?>&action=restructure&memberId=<?php echo (int) $member['memberId']; ?>">Restructure Payment</a>
                                        <?php } ?>
                                        <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                        <a class="btn btn-outline-primary btn-sm" href="recalculatescheme.php?memberId=<?php echo (int) $member['memberId']; ?>">Change Payment Scheme</a>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <a class="btn btn-success btn-sm" href="newmembership.php?memberId=<?php echo (int) $member['memberId']; ?>">Apply For Membership</a>
                                    <?php } ?>
                                </td>
                                <td><?php echo htmlspecialchars((string) $member['note']); ?></td>
                                <td><?php echo $renderMemberStatusBadge((string) $member['status']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php return; ?>
<?php } ?>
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
                            <h3 class="mb-0"><?php echo htmlspecialchars($employeeName); ?>'s Members List</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Members List</li>
                            </ol>
                        </div>
                    </div>

                    <div class="row g-4 mt-1">
                        <div class="col-lg-6 col-12">
                            <div class="small-box member-summary-card member-summary-card-paid">
                                <div class="inner">
                                    <h3><?php echo $memberStats['paidToday']; ?></h3>
                                    <p>Members Under This Coordinator With Payments Posted Today</p>
                                </div>
                                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
                                </svg>
                                <a href="memberlist.php?action=paid&employeeId=<?php echo (int) $employeeId; ?>&return=<?php echo urlencode($returnTarget); ?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    View Paid Today <i class="bi bi-link-45deg"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-6 col-12">
                            <div class="small-box member-summary-card member-summary-card-unpaid">
                                <div class="inner">
                                    <h3><?php echo $memberStats['unpaidToday']; ?></h3>
                                    <p>Members Under This Coordinator Due Today And Still Unpaid</p>
                                </div>
                                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
                                </svg>
                                <a href="memberlist.php?action=unpaid&employeeId=<?php echo (int) $employeeId; ?>&return=<?php echo urlencode($returnTarget); ?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    View Due Today <i class="bi bi-link-45deg"></i>
                                </a>
                            </div>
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
                                    <h3 class="card-title">Members</h3>
                                </div>
                                <div class="card-body">
                                    <table id="myTable" class="table table-bordered" data-page-size="50" data-title="Members List">
                                        <thead>
                                            <tr>
                                                <th style="width: 4%" data-sort-index="0">#</th>
                                                <th style="width: 10%" data-sort-index="1">Member ID</th>
                                                <th style="width: 15%" data-sort-index="2">Member Name</th>
                                                <th style="width: 24%" data-sort-index="3">User Actions</th>
                                                <th style="width: 28%" data-sort-index="4">Member Actions</th>
                                                <th style="width: 9%" data-sort-index="5">Note</th>
                                                <th style="width: 10%" data-sort-index="6">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($members as $index => $member) { ?>
                                                <tr>
                                                    <td><?php echo $index + 1; ?></td>
                                                    <td><?php echo (int) $member['memberId']; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $member['memberName']); ?></td>
                                                    <td>
                                                        <a class="btn btn-primary btn-sm" href="memberdetail.php?employeeId=<?php echo (int) $employeeId; ?>&memberId=<?php echo (int) $member['memberId']; ?>">View Member Details</a>
                                                        <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                        <a class="btn btn-warning btn-sm" href="memberedit.php?employeeId=<?php echo (int) $employeeId; ?>&memberId=<?php echo (int) $member['memberId']; ?>">Edit Information</a>
                                                            <a class="btn btn-danger btn-sm" href="memberdelete.php?memberId=<?php echo (int) $member['memberId']; ?>">Delete Member</a>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($member['membershipId'])) { ?>
                                                            <a class="btn btn-success btn-sm" href="membershipdetail.php?memberId=<?php echo (int) $member['memberId']; ?>">View Membership Info</a>
                                                            <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                            <a class="btn btn-warning btn-sm" href="membershipdetailedit.php?memberId=<?php echo (int) $member['memberId']; ?>">Edit Membership Info</a>
                                                            <?php } ?>
                                                            <a class="btn btn-primary btn-sm" href="memberpaymentlist.php?memberId=<?php echo (int) $member['memberId']; ?>">View Payment Schedule</a>
                                                            <a class="btn btn-success btn-sm" href="paidpaymentlist.php?memberId=<?php echo (int) $member['memberId']; ?>">View Paid Payments</a>
                                                            <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                            <a class="btn btn-outline-primary btn-sm" href="recalculatescheme.php?memberId=<?php echo (int) $member['memberId']; ?>">Change Payment Scheme</a>
                                                            <?php } ?>
                                                            <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                                <a class="btn btn-danger btn-sm" href="restructurepay.php?employeeId=<?php echo (int) $employeeId; ?>&action=restructure&memberId=<?php echo (int) $member['memberId']; ?>">Restructure Payment</a>
                                                            <?php } ?>
                                                        <?php } else { ?>
                                                            <a class="btn btn-success btn-sm" href="newmembership.php?memberId=<?php echo (int) $member['memberId']; ?>">Apply For Membership</a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars((string) $member['note']); ?></td>
                                                    <td><?php echo $renderMemberStatusBadge((string) $member['status']); ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer clearfix">
                                    <a class="btn btn-success" href="<?php echo htmlspecialchars($backUrl); ?>">Back To Coordinator List</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include_once 'footer.php'; ?>
    </div>
    <?php renderFooterScripts('#myTable'); ?>
</body>
</html>
