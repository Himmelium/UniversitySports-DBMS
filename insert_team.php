<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $_SESSION['account_type'] !== 'Student') {
    header('Location: home.php');
    exit;
}
$team_name = trim($_POST['team_name'] ?? '');
$sport_id = (int) ($_POST['sport_id'] ?? 0);
$captain_id = $_SESSION['login_id'];
if ($team_name === '' || strlen($team_name) > 100) {
    $_SESSION['message'] = 'Enter a team name.';
    header('Location: add_team.php');
    exit;
}

mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "SELECT department FROM students WHERE login_id = ?");
    mysqli_stmt_bind_param($stmt, 's', $captain_id);
    mysqli_stmt_execute($stmt);
    $student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$student) {
        throw new Exception('Student profile was not found.');
    }

    $stmt = mysqli_prepare($conn, "SELECT sport_id FROM sports WHERE sport_id = ? AND sport_type = 'Team' AND is_active = 1");
    mysqli_stmt_bind_param($stmt, 'i', $sport_id);
    mysqli_stmt_execute($stmt);
    if (!mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        throw new Exception('Choose an active team sport.');
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO teams (team_name, team_type, sport_id, created_by) VALUES (?, 'Department', ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sis', $team_name, $sport_id, $captain_id);
    mysqli_stmt_execute($stmt);
    $team_id = mysqli_insert_id($conn);

    $department = $student['department'];
    $stmt = mysqli_prepare($conn, 'INSERT INTO department_teams (team_id, department) VALUES (?, ?)');
    mysqli_stmt_bind_param($stmt, 'is', $team_id, $department);
    mysqli_stmt_execute($stmt);

    $stmt = mysqli_prepare($conn, "INSERT INTO team_members (student_login_id, team_id, join_date, member_role, status) VALUES (?, ?, CURDATE(), 'Captain', 'Active')");
    mysqli_stmt_bind_param($stmt, 'si', $captain_id, $team_id);
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    $_SESSION['message'] = 'Department team created. You are its captain.';
    header('Location: show_teams.php');
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $_SESSION['message'] = 'Could not create the team. Check the selected sport and your account details.';
    header('Location: add_team.php');
}
exit;
?>
