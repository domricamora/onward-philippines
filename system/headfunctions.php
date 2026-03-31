<?php
session_start();

require_once __DIR__ . '/bootstrap.php';

$headUser = Auth::requireLogin();
$memberRepository = new MemberRepository($conn);
$employeeRepository = new EmployeeRepository($conn);

function checkmembership($memberId)
{
    global $memberRepository;
    return $memberRepository->hasMembership((int) $memberId);
}

function getmembername($memberId)
{
    global $conn;

    $statement = $conn->prepare(
        "SELECT CONCAT_WS(' ', firstName, middleName, lastName) AS memberName
         FROM membertbl
         WHERE memberId = ?
         LIMIT 1"
    );

    if (!$statement) {
        return;
    }

    $memberId = (int) $memberId;
    $statement->bind_param('i', $memberId);
    $statement->execute();
    $result = $statement->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $statement->close();

    echo $row['memberName'] ?? '';
}

function getemployeename($employeeId)
{
    global $employeeRepository;
    echo $employeeRepository->findNameById((int) $employeeId);
}

$id = $headUser['employeeId'];
$fullName = $headUser['fullName'];
$userLevel = $headUser['userLevel'];
$dateRegistered = $headUser['dateRegistered'];
$position = $headUser['position'];
$currentId = $headUser['currentId'];
