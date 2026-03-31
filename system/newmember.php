<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireLogin(3.0);

$memberRepository = new MemberRepository($conn);
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formname'] ?? '') === 'addnewmember') {
    $payload = [
        'firstName' => trim((string) $_POST['firstName']),
        'middleName' => trim((string) $_POST['middleName']),
        'lastName' => trim((string) $_POST['lastName']),
        'suffix' => trim((string) $_POST['suffix']),
        'birthDate' => trim((string) $_POST['birthDate']),
        'birthPlace' => trim((string) $_POST['birthPlace']),
        'age' => trim((string) $_POST['age']),
        'sex' => trim((string) $_POST['sex']),
        'civilStatus' => trim((string) $_POST['civilStatus']),
        'nationality' => trim((string) $_POST['nationality']),
        'facebook' => trim((string) $_POST['facebook']),
        'cellPhone1' => trim((string) $_POST['cellPhone1']),
        'cellPhone2' => trim((string) $_POST['cellPhone2']),
        'address' => trim((string) $_POST['address']),
        'occupation' => trim((string) $_POST['occupation']),
        'employer' => trim((string) $_POST['employer']),
        'workAddress' => trim((string) $_POST['workAddress']),
        'workId' => trim((string) $_POST['workId']),
    ];

    if ($memberRepository->memberExistsByName($payload['firstName'], $payload['middleName'], $payload['lastName'])) {
        $errorMessage = 'Name already exists in the database.';
    } else {
        $newMemberId = $memberRepository->createMember($payload);

        if ($newMemberId !== null) {
            header('Location: newmembership.php?memberId=' . $newMemberId);
            exit;
        }

        $errorMessage = 'Error adding member to the system.';
    }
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
                            <h3 class="mb-0">Add New Member</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">New Member</li>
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
                                    <div class="card-title">Member's Personal Information</div>
                                </div>
                                <form action="newmember.php" method="post" class="needs-validation" novalidate>
                                    <input type="hidden" id="formname" name="formname" value="addnewmember">
                                    <div class="card-body">
                                        <?php if ($errorMessage !== '') { ?>
                                            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                                        <?php } ?>
                                        <div class="row g-3">
                                            <div class="col-md-4"><label for="firstName" class="form-label">First Name</label><input type="text" class="form-control" id="firstName" name="firstName" required></div>
                                            <div class="col-md-4"><label for="middleName" class="form-label">Middle Name</label><input type="text" class="form-control" id="middleName" name="middleName" required></div>
                                            <div class="col-md-4"><label for="lastName" class="form-label">Last Name</label><input type="text" class="form-control" id="lastName" name="lastName" required></div>
                                            <div class="col-md-2"><label for="suffix" class="form-label">Suffix</label><input type="text" class="form-control" id="suffix" name="suffix"></div>
                                            <div class="col-md-2"><label for="birthDate" class="form-label">Birth Date</label><input type="text" class="form-control" id="birthDate" name="birthDate" value="<?php echo date('m/d/Y'); ?>" required></div>
                                            <div class="col-md-4"><label for="birthPlace" class="form-label">Birthplace</label><input type="text" class="form-control" id="birthPlace" name="birthPlace" required></div>
                                            <div class="col-md-2"><label for="age" class="form-label">Age</label><input type="text" class="form-control" id="age" name="age" required></div>
                                            <div class="col-md-2"><label for="sex" class="form-label">Sex</label><input type="text" class="form-control" id="sex" name="sex" required></div>
                                            <div class="col-md-2"><label for="civilStatus" class="form-label">Civil Status</label><input type="text" class="form-control" id="civilStatus" name="civilStatus" required></div>
                                            <div class="col-md-2"><label for="nationality" class="form-label">Nationality</label><input type="text" class="form-control" id="nationality" name="nationality" required></div>
                                            <div class="col-md-2"><label for="cellPhone1" class="form-label">Primary Cell Number</label><input type="text" class="form-control" id="cellPhone1" name="cellPhone1" required></div>
                                            <div class="col-md-2"><label for="cellPhone2" class="form-label">Secondary Cell Number</label><input type="text" class="form-control" id="cellPhone2" name="cellPhone2"></div>
                                            <div class="col-md-4"><label for="facebook" class="form-label">Facebook Profile</label><input type="text" class="form-control" id="facebook" name="facebook" required></div>
                                            <div class="col-md-12"><label for="address" class="form-label">Address</label><input type="text" class="form-control" id="address" name="address" required></div>
                                            <div class="col-md-4"><label for="occupation" class="form-label">Occupation</label><input type="text" class="form-control" id="occupation" name="occupation" required></div>
                                            <div class="col-md-4"><label for="employer" class="form-label">Employer</label><input type="text" class="form-control" id="employer" name="employer" required></div>
                                            <div class="col-md-4"><label for="workId" class="form-label">Work ID Number</label><input type="text" class="form-control" id="workId" name="workId" required></div>
                                            <div class="col-md-12"><label for="workAddress" class="form-label">Work Address</label><input type="text" class="form-control" id="workAddress" name="workAddress" required></div>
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
                                        <button class="btn btn-info" name="submit" type="submit" value="submit">Add Member</button>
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
