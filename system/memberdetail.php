<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireLogin();

$memberRepository = new MemberRepository($conn);
$memberId = isset($_GET['memberId']) ? (int) $_GET['memberId'] : 0;
$member = $memberId > 0 ? $memberRepository->findById($memberId) : null;

if (!$member) {
    header('Location: membertable.php');
    exit;
}

$backUrl = isset($_GET['employeeId'])
    ? 'memberlist.php?employeeId=' . (int) $_GET['employeeId']
    : (string) ($_SERVER['HTTP_REFERER'] ?? 'membertable.php');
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
                            <h3 class="mb-0">Member Detail</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Member Detail</li>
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
                                    <h5 class="card-title h5 fw-bold"><?php echo htmlspecialchars((string) $member['memberName']); ?></h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($member['upload'])) { ?>
                                        <img style="max-width:150px;height:auto;margin:20px 20px;" src="uploads/<?php echo htmlspecialchars((string) $member['upload']); ?>" alt="Member photo">
                                    <?php } ?>
                                    <ul class="list-group">
                                        <li class="list-group-item active">Personal Information</li>
                                        <li class="list-group-item"><strong>Address:</strong> <?php echo htmlspecialchars((string) $member['address']); ?></li>
                                        <li class="list-group-item"><strong>Cell Phone 1:</strong> <?php echo htmlspecialchars((string) $member['cellPhone1']); ?> | <strong>Cell Phone 2:</strong> <?php echo htmlspecialchars((string) $member['cellPhone2']); ?></li>
                                        <li class="list-group-item"><strong>Birth Date:</strong> <?php echo htmlspecialchars((string) $member['birthDate']); ?> | <strong>Birth Place:</strong> <?php echo htmlspecialchars((string) $member['birthPlace']); ?></li>
                                        <li class="list-group-item"><strong>Age:</strong> <?php echo htmlspecialchars((string) $member['age']); ?> | <strong>Sex:</strong> <?php echo htmlspecialchars((string) $member['sex']); ?> | <strong>Civil Status:</strong> <?php echo htmlspecialchars((string) $member['civilStatus']); ?> | <strong>Nationality:</strong> <?php echo htmlspecialchars((string) $member['nationality']); ?> | <strong>Facebook:</strong> <?php echo htmlspecialchars((string) $member['facebook']); ?></li>
                                        <li class="list-group-item list-group-item-success">Employment Information</li>
                                        <li class="list-group-item"><strong>Employer:</strong> <?php echo htmlspecialchars((string) $member['employer']); ?> | <strong>Occupation:</strong> <?php echo htmlspecialchars((string) $member['occupation']); ?> | <strong>Work ID No.:</strong> <?php echo htmlspecialchars((string) $member['workId']); ?></li>
                                        <li class="list-group-item"><strong>Work Address:</strong> <?php echo htmlspecialchars((string) $member['workAddress']); ?></li>
                                        <li class="list-group-item list-group-item-danger">Note</li>
                                        <li class="list-group-item"><?php echo nl2br(htmlspecialchars((string) $member['note'])); ?></li>
                                        <li class="list-group-item">Status</li>
                                        <li class="list-group-item"><h4 class="mb-0"><?php echo htmlspecialchars((string) $member['status']); ?></h4></li>
                                    </ul>
                                </div>
                                <div class="card-footer">
                                    <a class="btn btn-success" href="<?php echo htmlspecialchars($backUrl); ?>">Back To Member List</a>
                                    <a class="btn btn-warning" href="memberedit.php?memberId=<?php echo (int) $memberId; ?>">Edit Member Data</a>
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
