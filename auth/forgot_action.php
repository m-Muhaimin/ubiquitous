<?php
require_once __DIR__ . '/../bootstrap/app.php';
require_once __DIR__ . '/../bootstrap/api_client.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /reset-password.php'); exit; }

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$errors = [];
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Invalid email address.'; }

if ($errors) {
    $_SESSION['auth_errors'] = $errors;
    $_SESSION['auth_old'] = ['email' => $email];
    header('Location: /reset-password.php');
    exit;
}

$res = api_request('POST', '/api/auth/forgot-password', [ 'json' => [ 'email' => $email ] ]);

if ($res['status'] === 200) {
    $_SESSION['auth_success'] = 'Password reset link sent to your email.';
    header('Location: /reset-password.php');
    exit;
}

$_SESSION['auth_errors'] = ['Failed to send reset link.'];
$_SESSION['auth_old'] = ['email' => $email];
header('Location: /reset-password.php');
exit;


