<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireExactUserLevel(1.0);

function filterExportCell(string $value): string
{
    $value = preg_replace("/\t/", "\\t", $value);
    $value = preg_replace("/\r?\n/", "\\n", $value);

    if (strpos($value, '"') !== false) {
        $value = '"' . str_replace('"', '""', $value) . '"';
    }

    return $value;
}

function streamTabularExport(string $fileName, array $fields, array $rows): void
{
    $lines = [];
    $lines[] = implode("\t", $fields);

    if ($rows === []) {
        $lines[] = 'No records found...';
    } else {
        foreach ($rows as $row) {
            $lines[] = implode("\t", array_map('filterExportCell', $row));
        }
    }

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $fileName . '"');
    echo implode("\n", $lines);
    exit;
}

$memberRepository = new MemberRepository($conn);
$file = isset($_GET['file']) ? (string) $_GET['file'] : '';
$memberRows = $memberRepository->listMembers(null, null, '');
$memberNames = [];

foreach ($memberRows as $memberRow) {
    $memberNames[(int) ($memberRow['memberId'] ?? 0)] = (string) ($memberRow['memberName'] ?? '');
}

if ($file !== '') {
    if ($file === 'memberlist') {
        $result = $conn->query('SELECT * FROM membertbl ORDER BY memberId ASC');
        $rows = [];

        while ($result && ($row = $result->fetch_assoc())) {
            $rows[] = [
                (string) $row['memberId'],
                (string) $row['firstName'],
                (string) $row['middleName'],
                (string) $row['lastName'],
                (string) $row['suffix'],
                (string) $row['birthDate'],
                (string) $row['birthPlace'],
                (string) $row['age'],
                (string) $row['sex'],
                (string) $row['civilStatus'],
                (string) $row['nationality'],
                (string) $row['facebook'],
                (string) $row['cellPhone1'],
                (string) $row['cellPhone2'],
                (string) $row['address'],
                (string) $row['occupation'],
                (string) $row['employer'],
                (string) $row['workAddress'],
                (string) $row['workId'],
            ];
        }

        streamTabularExport(
            'memberlist' . date('Y-m-d') . '.xls',
            ['ID', 'FIRST NAME', 'MIDDLE NAME', 'LAST NAME', 'SUFFIX', 'BIRTH DATE', 'BIRTH PLACE', 'AGE', 'SEX', 'CIVIL STATUS', 'NATIONALITY', 'FACEBOOK', 'CELL PHONE 1', 'CELL PHONE 2', 'ADDRESS', 'OCCUPATION', 'EMPLOYER', 'WORK ADDRESS', 'WORK ID'],
            $rows
        );
    }

    if ($file === 'membershipdata') {
        $result = $conn->query('SELECT * FROM membershipdata ORDER BY membershipId ASC');
        $rows = [];

        while ($result && ($row = $result->fetch_assoc())) {
            $rows[] = [
                (string) $row['membershipId'],
                $memberNames[(int) $row['memberId']] ?? '',
                (string) $row['applicationDate'],
                (string) $row['applicationFormNumber'],
                (string) $row['membershipType'],
                (string) $row['modeOfPayment'],
                (string) $row['paymentMethod'],
                (string) $row['referringId'],
                (string) $row['beneficiaryFullName'],
                (string) $row['beneficiaryAge'],
                (string) $row['beneficiaryAddress'],
                (string) $row['beneficiaryRelationship'],
            ];
        }

        streamTabularExport(
            'membershipdata' . date('Y-m-d') . '.xls',
            ['MEMBERSHIPID', 'MEMBER NAME', 'APPLICATION DATE', 'APPLICATION FORM NO', 'TYPE', 'MODE OF PAYMENT', 'PAYMENT METHOD', 'COORDINATOR', 'BENEFICIARY', 'AGE', 'ADDRESS', 'RELATIONSHIP'],
            $rows
        );
    }

    if ($file === 'memberpayments' || $file === 'memberunpaidpayments') {
        $status = $file === 'memberpayments' ? 'paid' : 'unpaid';
        $result = $conn->query("SELECT * FROM paymenttbl WHERE status = '" . $conn->real_escape_string($status) . "' ORDER BY paymentId ASC");
        $rows = [];

        while ($result && ($row = $result->fetch_assoc())) {
            $rows[] = [
                (string) $row['paymentId'],
                $memberNames[(int) $row['memberId']] ?? '',
                (string) $row['dueDate'],
                (string) $row['amount'],
                (string) $row['paymentDate'],
                (string) $row['orNumber'],
            ];
        }

        streamTabularExport(
            $file . date('Y-m-d') . '.xls',
            ['PAYMENT ID', 'MEMBER NAME', 'DUE DATE', 'AMOUNT', 'PAYMENT DATE', 'RECEIPT NO'],
            $rows
        );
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
                            <h3 class="mb-0">Downloads</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Downloads</li>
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
                                <div class="card-header"><h3 class="card-title mb-0">Registered Members</h3></div>
                                <div class="card-body d-flex align-items-end">
                                    <a class="btn btn-success" href="downloads.php?file=memberlist">Export</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="card page-card h-100">
                                <div class="card-header"><h3 class="card-title mb-0">Membership Details</h3></div>
                                <div class="card-body d-flex align-items-end">
                                    <a class="btn btn-success" href="downloads.php?file=membershipdata">Export</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="card page-card h-100">
                                <div class="card-header"><h3 class="card-title mb-0">Members Paid Payment List</h3></div>
                                <div class="card-body d-flex align-items-end">
                                    <a class="btn btn-success" href="downloads.php?file=memberpayments">Export</a>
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
