<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireExactUserLevel(1.0);

$memberRepository = new MemberRepository($conn);
$memberId = isset($_GET['memberId']) ? (int) $_GET['memberId'] : (int) ($_POST['memberId'] ?? 0);
$employeeId = isset($_GET['employeeId']) ? (int) $_GET['employeeId'] : null;
$sexOptions = ['Male', 'Female'];
$civilStatusOptions = ['Single', 'Married', 'Widowed', 'Separated', 'Divorced'];
$nationalityOptions = ['Filipino', 'American', 'Chinese', 'Indian', 'Japanese', 'Korean', 'Other'];
$statusOptions = ['Active', 'Used', 'Forfeited', 'Restructured'];

function normalizeDateInput(string $value): string
{
    $trimmed = trim($value);

    if ($trimmed === '') {
        return '';
    }

    $date = DateTimeImmutable::createFromFormat('Y-m-d', $trimmed);

    if ($date instanceof DateTimeImmutable) {
        return $date->format('m/d/Y');
    }

    return $trimmed;
}

function formatDateForInput(string $value): string
{
    $trimmed = trim($value);

    if ($trimmed === '') {
        return '';
    }

    $date = DateTimeImmutable::createFromFormat('m/d/Y', $trimmed);

    if ($date instanceof DateTimeImmutable) {
        return $date->format('Y-m-d');
    }

    return $trimmed;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formname'] ?? '') === 'editmember') {
    $updated = $memberRepository->updateMember($memberId, [
        'firstName' => trim((string) $_POST['firstName']),
        'middleName' => trim((string) $_POST['middleName']),
        'lastName' => trim((string) $_POST['lastName']),
        'suffix' => trim((string) $_POST['suffix']),
        'birthDate' => normalizeDateInput((string) $_POST['birthDate']),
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
        'note' => trim((string) $_POST['note']),
        'status' => trim((string) $_POST['status']),
    ]);

    $redirectEmployeeId = $employeeId ?? $memberRepository->findReferrerId($memberId);
    $target = 'memberdetail.php?memberId=' . $memberId;
    if ($redirectEmployeeId !== null) {
        $target = 'memberdetail.php?employeeId=' . (int) $redirectEmployeeId . '&memberId=' . $memberId;
    }

    header('Location: ' . ($updated ? $target : 'memberedit.php?memberId=' . $memberId));
    exit;
}

$member = $memberId > 0 ? $memberRepository->findById($memberId) : null;

if (!$member) {
    header('Location: membertable.php');
    exit;
}

$referrerId = $memberRepository->findReferrerId($memberId);
$member['birthDateInput'] = formatDateForInput((string) ($member['birthDate'] ?? ''));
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
                            <h3 class="mb-0">Edit Member Details</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Member Details</li>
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
                                    <div class="card-title"><?php echo htmlspecialchars((string) $member['memberName']); ?>'s Personal Information</div>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-4">
                                            <form action="upload.php" method="post" enctype="multipart/form-data">
                                                <label for="fileToUpload" class="form-label">Select image to upload</label>
                                                <input type="file" name="fileToUpload" id="fileToUpload" class="form-control">
                                                <input type="hidden" value="<?php echo (int) $memberId; ?>" name="id" id="id">
                                                <?php if ($employeeId !== null) { ?>
                                                    <input type="hidden" value="<?php echo (int) $employeeId; ?>" name="employeeId" id="employeeId">
                                                <?php } ?>
                                                <button type="submit" value="Upload Image" name="submit" class="btn btn-secondary mt-2">Upload Image</button>
                                            </form>
                                        </div>
                                        <?php if (!empty($member['upload'])) { ?>
                                            <div class="col-md-2">
                                                <img style="max-width:150px;height:auto;margin:20px 20px;" src="uploads/<?php echo htmlspecialchars((string) $member['upload']); ?>" alt="Member photo">
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <form action="memberedit.php<?php echo $referrerId ? '?employeeId=' . (int) $referrerId : ''; ?>" method="post" class="needs-validation" novalidate>
                                        <input type="hidden" id="formname" name="formname" value="editmember">
                                        <input type="hidden" id="memberId" name="memberId" value="<?php echo (int) $memberId; ?>">
                                        <div class="row g-3">
                                            <div class="col-md-4"><label for="firstName" class="form-label">First Name</label><input type="text" class="form-control" id="firstName" name="firstName" value="<?php echo htmlspecialchars((string) $member['firstName']); ?>" required></div>
                                            <div class="col-md-4"><label for="middleName" class="form-label">Middle Name</label><input type="text" class="form-control" id="middleName" name="middleName" value="<?php echo htmlspecialchars((string) $member['middleName']); ?>" required></div>
                                            <div class="col-md-4"><label for="lastName" class="form-label">Last Name</label><input type="text" class="form-control" id="lastName" name="lastName" value="<?php echo htmlspecialchars((string) $member['lastName']); ?>" required></div>
                                            <div class="col-md-2"><label for="suffix" class="form-label">Suffix</label><input type="text" class="form-control" id="suffix" name="suffix" value="<?php echo htmlspecialchars((string) $member['suffix']); ?>"></div>
                                            <div class="col-md-2"><label for="birthDate" class="form-label">Birth Date</label><input type="date" class="form-control" id="birthDate" name="birthDate" value="<?php echo htmlspecialchars((string) $member['birthDateInput']); ?>" required></div>
                                            <div class="col-md-4"><label for="birthPlace" class="form-label">Birthplace</label><input type="text" class="form-control" id="birthPlace" name="birthPlace" value="<?php echo htmlspecialchars((string) $member['birthPlace']); ?>" required></div>
                                            <div class="col-md-2"><label for="age" class="form-label">Age</label><input type="text" class="form-control" id="age" name="age" value="<?php echo htmlspecialchars((string) $member['age']); ?>" readonly required></div>
                                            <div class="col-md-2">
                                                <label for="sex" class="form-label">Sex</label>
                                                <select class="form-select" id="sex" name="sex" required>
                                                    <option value="">Select sex</option>
                                                    <?php foreach ($sexOptions as $option) { ?>
                                                        <option value="<?php echo htmlspecialchars($option); ?>" <?php echo (string) $member['sex'] === $option ? 'selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="civilStatus" class="form-label">Civil Status</label>
                                                <select class="form-select" id="civilStatus" name="civilStatus" required>
                                                    <option value="">Select civil status</option>
                                                    <?php foreach ($civilStatusOptions as $option) { ?>
                                                        <option value="<?php echo htmlspecialchars($option); ?>" <?php echo (string) $member['civilStatus'] === $option ? 'selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="nationality" class="form-label">Nationality</label>
                                                <select class="form-select" id="nationality" name="nationality" required>
                                                    <?php foreach ($nationalityOptions as $option) { ?>
                                                        <option value="<?php echo htmlspecialchars($option); ?>" <?php echo (string) $member['nationality'] === $option ? 'selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-2"><label for="cellPhone1" class="form-label">Primary Cell Number</label><input type="text" class="form-control" id="cellPhone1" name="cellPhone1" value="<?php echo htmlspecialchars((string) $member['cellPhone1']); ?>" required></div>
                                            <div class="col-md-2"><label for="cellPhone2" class="form-label">Secondary Cell Number</label><input type="text" class="form-control" id="cellPhone2" name="cellPhone2" value="<?php echo htmlspecialchars((string) $member['cellPhone2']); ?>"></div>
                                            <div class="col-md-4"><label for="facebook" class="form-label">Facebook Profile</label><input type="text" class="form-control" id="facebook" name="facebook" value="<?php echo htmlspecialchars((string) $member['facebook']); ?>" required></div>
                                            <div class="col-md-12"><label for="address" class="form-label">Address</label><input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars((string) $member['address']); ?>" required></div>
                                            <div class="col-md-4"><label for="occupation" class="form-label">Occupation</label><input type="text" class="form-control" id="occupation" name="occupation" value="<?php echo htmlspecialchars((string) $member['occupation']); ?>" required></div>
                                            <div class="col-md-4"><label for="employer" class="form-label">Employer</label><input type="text" class="form-control" id="employer" name="employer" value="<?php echo htmlspecialchars((string) $member['employer']); ?>" required></div>
                                            <div class="col-md-4"><label for="workId" class="form-label">Work ID Number</label><input type="text" class="form-control" id="workId" name="workId" value="<?php echo htmlspecialchars((string) $member['workId']); ?>" required></div>
                                            <div class="col-md-12"><label for="workAddress" class="form-label">Work Address</label><input type="text" class="form-control" id="workAddress" name="workAddress" value="<?php echo htmlspecialchars((string) $member['workAddress']); ?>" required></div>
                                            <div class="col-md-6"><label for="note" class="form-label">Note</label><input type="text" class="form-control" id="note" name="note" value="<?php echo htmlspecialchars((string) $member['note']); ?>"></div>
                                            <div class="col-md-6">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select" id="status" name="status" required>
                                                    <?php foreach ($statusOptions as $option) { ?>
                                                        <option value="<?php echo htmlspecialchars($option); ?>" <?php echo (string) $member['status'] === $option ? 'selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
                                                    <?php } ?>
                                                </select>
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
                                            <button class="btn btn-info" name="submit" type="submit" value="submit">Update Information</button>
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
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var birthDateInput = document.getElementById('birthDate');
            var ageInput = document.getElementById('age');

            function updateAge() {
                if (!birthDateInput || !ageInput || birthDateInput.value === '') {
                    return;
                }

                var birthDate = new Date(birthDateInput.value + 'T00:00:00');

                if (Number.isNaN(birthDate.getTime())) {
                    ageInput.value = '';
                    return;
                }

                var today = new Date();
                var age = today.getFullYear() - birthDate.getFullYear();
                var monthDifference = today.getMonth() - birthDate.getMonth();

                if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birthDate.getDate())) {
                    age -= 1;
                }

                ageInput.value = age >= 0 ? String(age) : '';
            }

            if (birthDateInput) {
                birthDateInput.addEventListener('input', updateAge);
                birthDateInput.addEventListener('change', updateAge);
                updateAge();
            }
        });
    </script>
</body>
</html>
