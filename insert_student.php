<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_once 'includes/email.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}
$login_id = trim($_POST['login_id'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$department = trim($_POST['department'] ?? '');
$batch_year = filter_var($_POST['batch_year'] ?? null, FILTER_VALIDATE_INT);
$date_value = trim($_POST['date_of_birth'] ?? '');
$password = $_POST['password'] ?? '';
$allowed_departments = ['CSE', 'EEE', 'BBS', 'ARCH'];
$dob = DateTimeImmutable::createFromFormat('!Y-m-d', $date_value);
$dob_valid = $dob !== false && $dob->format('Y-m-d') === $date_value;
$last_day_for_16 = (new DateTimeImmutable('today'))->modify('-16 years');

if (!preg_match('/^\d{5}$/', $login_id)
    || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !str_ends_with($email, '@g.bracu.ac.bd')
    || $first_name === '' || strlen($first_name) > 80
    || $last_name === '' || strlen($last_name) > 80
    || !in_array($department, $allowed_departments, true)
    || $batch_year === false || $batch_year < 2000 || $batch_year > 2100
    || !$dob_valid || $dob > $last_day_for_16
    || strlen($password) < 8) {
    $_SESSION['message'] = 'Check the student ID, BRAC email, department, batch year, date of birth (age 16+), and password.';
    header('Location: register.php');
    exit;
}

$duplicate = mysqli_prepare($conn, 'SELECT 1 FROM users WHERE login_id = ? OR LOWER(email) = LOWER(?) LIMIT 1');
mysqli_stmt_bind_param($duplicate, 'ss', $login_id, $email);
mysqli_stmt_execute($duplicate);
if (mysqli_fetch_assoc(mysqli_stmt_get_result($duplicate))) {
    $_SESSION['message'] = 'That student ID or email is already in use.';
    header('Location: register.php');
    exit;
}

if (email_in_use($conn, $email)) {
    $_SESSION['message'] = 'This email is already in use.';
    header('Location: register.php');
    exit;
}

mysqli_begin_transaction($conn);
try {
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "INSERT INTO users (login_id, first_name, last_name, email, password_hash, account_type) VALUES (?, ?, ?, ?, ?, 'Student')");
    mysqli_stmt_bind_param($stmt, 'sssss', $login_id, $first_name, $last_name, $email, $password_hash);
    mysqli_stmt_execute($stmt);
    $stmt = mysqli_prepare($conn, 'INSERT INTO students (login_id, department, batch_year, date_of_birth) VALUES (?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'ssis', $login_id, $department, $batch_year, $date_value);
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    $_SESSION['message'] = 'Student account created. Please log in.';
    header('Location: index.php');
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $_SESSION['message'] = 'Could not create the account. The student ID or email may already be in use.';
    header('Location: register.php');
}
exit;
?>
