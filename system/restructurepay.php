<?php
session_start();

require_once __DIR__ . '/bootstrap.php';

Auth::requireExactUserLevel(1.0);

$paymentRepository = new PaymentRepository($conn);
$memberRepository = new MemberRepository($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'updateType') {
    $memberId = (int) ($_POST['memberId'] ?? 0);
    $employeeId = (int) ($_POST['referringId'] ?? 0);
    $membershipId = (int) ($_POST['membershipId'] ?? 0);
    $applicationFormNumber = trim((string) ($_POST['applicationFormNumber'] ?? ''));
    $currentType = trim((string) ($_POST['updateType'] ?? ''));
    $newType = trim((string) ($_POST['membershipType'] ?? ''));
    $modeOfPayment = trim((string) ($_POST['modeOfPayment'] ?? ''));

    if ($currentType !== $newType) {
        $paymentRepository->updateMembershipApplicationAndType($memberId, $applicationFormNumber, $newType);
        $paymentRepository->rebuildRemainingSchedule($memberId, $membershipId, $employeeId, $newType, $modeOfPayment);
    } else {
        $paymentRepository->updateMembershipApplicationAndType($memberId, $applicationFormNumber);
    }

    header('Location: coordinatortable.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'restructure') {
    $employeeId = (int) ($_GET['employeeId'] ?? 0);
    $memberId = (int) ($_GET['memberId'] ?? 0);
    $membership = $paymentRepository->findMembershipDetail($memberId);

    if (!$membership) {
        header('Location: memberlist.php?employeeId=' . $employeeId);
        exit;
    }

    $restructureCount = $memberRepository->restructureCount($memberId);

    if ($restructureCount <= 2) {
        $rebuilt = $paymentRepository->rebuildRemainingSchedule(
            $memberId,
            (int) $membership['membershipId'],
            (int) $membership['referringId'],
            (string) $membership['membershipType'],
            (string) $membership['modeOfPayment']
        );

        if ($rebuilt) {
            $memberRepository->incrementRestructureCountAndMarkRestructured($memberId);
        }

        header('Location: memberlist.php?employeeId=' . (int) $membership['referringId']);
        exit;
    }

    echo '<h3>Restructured 3 Times Already</h3>';
    header('Refresh:3; url=memberlist.php?employeeId=' . $employeeId, true, 303);
    exit;
}

header('Location: coordinatortable.php');
exit;
