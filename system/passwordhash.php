<?php
$passwordInput = isset($_GET['password']) ? (string) $_GET['password'] : '';

if ($passwordInput === '') {
    http_response_code(400);
    exit('Missing password.');
}

echo password_hash($passwordInput, PASSWORD_DEFAULT);
?>
