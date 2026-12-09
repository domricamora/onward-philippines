<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin(3.0);
$memberRepository = new MemberRepository($conn);

$statusKey = isset($memberStatusFilter) ? strtolower((string) $memberStatusFilter) : '';
$statusCounts = [
    'all' => 0,
    'active' => 0,
    'used' => 0,
    'restructured' => 0,
    'forfeited' => 0,
];
$members = [];
$pageError = '';

try {
    $statusCounts = $memberRepository->statusCounts();

    if ($statusKey === 'active') {
        $members = $memberRepository->listCurrentMembers();
        $statusCounts['active'] = $memberRepository->countCurrentMembers();
    } else {
        $members = $memberRepository->listDirectoryMembers($statusKey !== '' ? $statusKey : null, '');
    }
} catch (Throwable $exception) {
    error_log('Member table load failed: ' . $exception->getMessage());
    $pageError = 'The member list is temporarily unavailable.';
}

$statusMeta = [
    'all' => ['label' => 'Members List', 'badge' => 'All Members', 'class' => 'text-bg-secondary'],
    'active' => ['label' => 'Active Members List', 'badge' => 'Up To Date / Unused', 'class' => 'text-bg-success'],
    'used' => ['label' => 'Used Members List', 'badge' => 'Used', 'class' => 'text-bg-danger'],
    'restructured' => ['label' => 'Restructured Members List', 'badge' => 'Restructured', 'class' => 'text-bg-primary'],
    'forfeited' => ['label' => 'Forfeited Members List', 'badge' => 'Forfeited', 'class' => 'text-bg-warning'],
];

$currentMeta = $statusMeta[$statusKey !== '' ? $statusKey : 'all'];

function directoryStatusBadge(string $status): string
{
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
                            <h3 class="mb-0"><?php echo htmlspecialchars($currentMeta['label']); ?></h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($currentMeta['label']); ?></li>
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
                                    <h3 class="card-title"><?php echo htmlspecialchars($currentMeta['badge']); ?></h3>
                                </div>
                                <div class="card-body">
                                    <?php if ($pageError !== '') { ?>
                                        <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($pageError); ?></div>
                                    <?php } ?>
                                    <table class="table table-bordered" data-page-size="50" data-title="<?php echo htmlspecialchars($currentMeta['label']); ?>">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">#</th>
                                                <th data-sort-index="1">Member Name</th>
                                                <th data-sort-index="2">Cellphone</th>
                                                <th data-sort-index="3">Age</th>
                                                <th data-sort-index="4">Sex</th>
                                                <th>User Actions</th>
                                                <th>Member Actions</th>
                                                <th data-sort-index="7">Note</th>
                                                <th data-sort-index="8">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($members as $member) { ?>
                                                <tr class="align-middle">
                                                    <td><?php echo (int) $member['memberId']; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $member['memberName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $member['cellPhone1']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $member['age']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $member['sex']); ?></td>
                                                    <td>
                                                        <a class="btn btn-primary btn-sm" href="memberdetail.php?memberId=<?php echo (int) $member['memberId']; ?>">View Member Details</a>
                                                        <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                            <a class="btn btn-warning btn-sm" href="memberedit.php?memberId=<?php echo (int) $member['memberId']; ?>">Edit Information</a>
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
                                                        <?php } else { ?>
                                                            <a class="btn btn-success btn-sm" href="newmembership.php?memberId=<?php echo (int) $member['memberId']; ?>">Apply For Membership</a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars((string) $member['note']); ?></td>
                                                    <td><?php echo directoryStatusBadge((string) $member['status']); ?></td>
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
