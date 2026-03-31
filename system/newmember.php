<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireLogin(3.0);

$memberRepository = new MemberRepository($conn);
$errorMessage = '';
$formValues = [
    'firstName' => '',
    'middleName' => '',
    'lastName' => '',
    'suffix' => '',
    'birthDate' => date('Y-m-d'),
    'birthPlace' => '',
    'age' => '',
    'sex' => '',
    'civilStatus' => '',
    'nationality' => 'Filipino',
    'facebook' => '',
    'cellPhone1' => '',
    'cellPhone2' => '',
    'address' => '',
    'occupation' => '',
    'employer' => '',
    'workAddress' => '',
    'workId' => '',
    'status' => 'Active',
];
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formname'] ?? '') === 'addnewmember') {
    $formValues = [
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
        'status' => trim((string) $_POST['status']),
    ];

    $payload = [
        'firstName' => $formValues['firstName'],
        'middleName' => $formValues['middleName'],
        'lastName' => $formValues['lastName'],
        'suffix' => $formValues['suffix'],
        'birthDate' => normalizeDateInput($formValues['birthDate']),
        'birthPlace' => $formValues['birthPlace'],
        'age' => $formValues['age'],
        'sex' => $formValues['sex'],
        'civilStatus' => $formValues['civilStatus'],
        'nationality' => $formValues['nationality'],
        'facebook' => $formValues['facebook'],
        'cellPhone1' => $formValues['cellPhone1'],
        'cellPhone2' => $formValues['cellPhone2'],
        'address' => $formValues['address'],
        'occupation' => $formValues['occupation'],
        'employer' => $formValues['employer'],
        'workAddress' => $formValues['workAddress'],
        'workId' => $formValues['workId'],
        'status' => $formValues['status'],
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
                                            <div class="col-md-4"><label for="firstName" class="form-label">First Name</label><input type="text" class="form-control" id="firstName" name="firstName" value="<?php echo htmlspecialchars($formValues['firstName']); ?>" required></div>
                                            <div class="col-md-4"><label for="middleName" class="form-label">Middle Name</label><input type="text" class="form-control" id="middleName" name="middleName" value="<?php echo htmlspecialchars($formValues['middleName']); ?>" required></div>
                                            <div class="col-md-4"><label for="lastName" class="form-label">Last Name</label><input type="text" class="form-control" id="lastName" name="lastName" value="<?php echo htmlspecialchars($formValues['lastName']); ?>" required></div>
                                            <div class="col-md-2"><label for="suffix" class="form-label">Suffix</label><input type="text" class="form-control" id="suffix" name="suffix" value="<?php echo htmlspecialchars($formValues['suffix']); ?>"></div>
                                            <div class="col-md-2"><label for="birthDate" class="form-label">Birth Date</label><input type="date" class="form-control" id="birthDate" name="birthDate" value="<?php echo htmlspecialchars($formValues['birthDate']); ?>" required></div>
                                            <div class="col-md-4"><label for="birthPlace" class="form-label">Birthplace</label><input type="text" class="form-control" id="birthPlace" name="birthPlace" value="<?php echo htmlspecialchars($formValues['birthPlace']); ?>" required></div>
                                            <div class="col-md-2"><label for="age" class="form-label">Age</label><input type="text" class="form-control" id="age" name="age" value="<?php echo htmlspecialchars($formValues['age']); ?>" readonly required></div>
                                            <div class="col-md-2">
                                                <label for="sex" class="form-label">Sex</label>
                                                <select class="form-select" id="sex" name="sex" required>
                                                    <option value="">Select sex</option>
                                                    <?php foreach ($sexOptions as $option) { ?>
                                                        <option value="<?php echo htmlspecialchars($option); ?>" <?php echo $formValues['sex'] === $option ? 'selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="civilStatus" class="form-label">Civil Status</label>
                                                <select class="form-select" id="civilStatus" name="civilStatus" required>
                                                    <option value="">Select civil status</option>
                                                    <?php foreach ($civilStatusOptions as $option) { ?>
                                                        <option value="<?php echo htmlspecialchars($option); ?>" <?php echo $formValues['civilStatus'] === $option ? 'selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="nationality" class="form-label">Nationality</label>
                                                <select class="form-select" id="nationality" name="nationality" required>
                                                    <?php foreach ($nationalityOptions as $option) { ?>
                                                        <option value="<?php echo htmlspecialchars($option); ?>" <?php echo $formValues['nationality'] === $option ? 'selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-2"><label for="cellPhone1" class="form-label">Primary Cell Number</label><input type="text" class="form-control" id="cellPhone1" name="cellPhone1" value="<?php echo htmlspecialchars($formValues['cellPhone1']); ?>" required></div>
                                            <div class="col-md-2"><label for="cellPhone2" class="form-label">Secondary Cell Number</label><input type="text" class="form-control" id="cellPhone2" name="cellPhone2" value="<?php echo htmlspecialchars($formValues['cellPhone2']); ?>"></div>
                                            <div class="col-md-4"><label for="facebook" class="form-label">Facebook Profile</label><input type="text" class="form-control" id="facebook" name="facebook" value="<?php echo htmlspecialchars($formValues['facebook']); ?>" required></div>
                                            <div class="col-md-12"><label for="address" class="form-label">Address</label><input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($formValues['address']); ?>" required></div>
                                            <div class="col-md-4"><label for="occupation" class="form-label">Occupation</label><input type="text" class="form-control" id="occupation" name="occupation" value="<?php echo htmlspecialchars($formValues['occupation']); ?>" required></div>
                                            <div class="col-md-4"><label for="employer" class="form-label">Employer</label><input type="text" class="form-control" id="employer" name="employer" value="<?php echo htmlspecialchars($formValues['employer']); ?>" required></div>
                                            <div class="col-md-4"><label for="workId" class="form-label">Work ID Number</label><input type="text" class="form-control" id="workId" name="workId" value="<?php echo htmlspecialchars($formValues['workId']); ?>" required></div>
                                            <div class="col-md-12"><label for="workAddress" class="form-label">Work Address</label><input type="text" class="form-control" id="workAddress" name="workAddress" value="<?php echo htmlspecialchars($formValues['workAddress']); ?>" required></div>
                                            <div class="col-md-4">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select" id="status" name="status" required>
                                                    <?php foreach ($statusOptions as $option) { ?>
                                                        <option value="<?php echo htmlspecialchars($option); ?>" <?php echo $formValues['status'] === $option ? 'selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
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
