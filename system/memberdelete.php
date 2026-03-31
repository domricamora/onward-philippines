<?php
session_start();

require_once __DIR__ . '/bootstrap.php';

Auth::requireExactUserLevel(1.0);

$memberId = isset($_GET['memberId']) ? (int) $_GET['memberId'] : 0;

if ($memberId > 0) {
    $memberRepository = new MemberRepository($conn);
    $memberRepository->deleteMemberCascade($memberId);
}

header('Location: ../system/membertable.php');
exit;
