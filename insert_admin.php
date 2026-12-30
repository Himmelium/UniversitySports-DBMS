<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_once 'includes/email.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: setup_admin.php');
    exit;
}

$login_id = trim($_POST['login_id'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$designation = trim($_POST['designation'] ?? 'Tournament Administrator');
$password = $_POST['password'] ?? '';

if ($login_id === '' || strlen($login_id) > 30 || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || $first_name === '' || strlen($first_name) > 80 || $last_name === '' || strlen($last_name) > 80
    || $designation === '' || strlen($designation) > 100 || strlen($password) < 8) {
    $_SESSION['message'] = 'Check the login ID, email, name, designation, and password (8 characters minimum).';
    header('Location: setup_admin.php');
    exit;
}

if (email_in_use($conn, $email)) {
    $_SESSION['message'] = 'This email is already in use.';
    header('Location: setup_admin.php');
    exit;
}

mysqli_begin_transaction($conn);
try {
    $check = mysqli_query($conn, 'SELECT COUNT(*) AS total FROM admins');
    if ((int) mysqli_fetch_assoc($check)['total'] > 0) {
        throw new Exception('An administrator account already exists.');
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (login_id, first_name, last_name, email, password_hash, account_type)
            VALUES (?, ?, ?, ?, ?, 'Admin')";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'sssss', $login_id, $first_name, $last_name, $email, $password_hash);
    mysqli_stmt_execute($stmt);

    $stmt = mysqli_prepare($conn, 'INSERT INTO admins (login_id, designation) VALUES (?, ?)');
    mysqli_stmt_bind_param($stmt, 'ss', $login_id, $designation);
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    $_SESSION['message'] = 'Administrator created. You can now log in.';
    header('Location: index.php');
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $_SESSION['message'] = 'Could not create administrator. Check that the login ID and email are unused.';
    header('Location: setup_admin.php');
}
exit;
?>
