<?php
require_once __DIR__ . '/../bootstrap/app.php';
require_once __DIR__ . '/../bootstrap/api_client.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /signup.php'); exit; }

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? (string) $_POST['password'] : '';

$errors = [];
if ($name === '') { $errors[] = 'Name is required.'; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Invalid email address.'; }
if (strlen($password) < 6) { $errors[] = 'Password must be at least 6 characters.'; }

if ($errors) {
    $_SESSION['auth_errors'] = $errors;
    $_SESSION['auth_old'] = ['name' => $name, 'email' => $email];
    header('Location: /signup.php');
    exit;
}

// Call API register
$res = api_request('POST', '/api/auth/register', [
    'json' => [
        'name' => $name,
        'surname' => '',
        'email' => $email,
        'password' => $password,
        'password_confirmation' => $password,
    ],
]);

if ($res['status'] === 201 || $res['status'] === 200) {
    // Auto-login locally
    $_SESSION['access_token'] = $_SESSION['access_token'] ?? bin2hex(random_bytes(16));
    $_SESSION['user'] = [ 'email' => $email, 'name' => $name ];
    header('Location: /index-14.php');
    exit;
}

$msg = 'Registration failed.';
if (is_array($res['data']) && isset($res['data']['errors'])) {
    $errs = $res['data']['errors'];
    if (is_array($errs)) { $msg = implode(' ', is_array($errs) ? $errs : [$msg]); }
}
$_SESSION['auth_errors'] = [$msg];
$_SESSION['auth_old'] = ['name' => $name, 'email' => $email];
header('Location: /signup.php');
exit;


