<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $_SESSION['account_type'] !== 'Student') {
    header('Location: show_teams.php');
    exit;
}
$team_id = (int) ($_POST['team_id'] ?? 0);
$tournament_id = (int) ($_POST['tournament_id'] ?? 0);
$captain_id = $_SESSION['login_id'];
mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "SELECT t.tournament_id FROM tournaments t
        JOIN teams tm ON tm.sport_id = t.sport_id AND tm.status = 'Active'
        JOIN team_members m ON m.team_id = tm.team_id AND m.member_role = 'Captain' AND m.status = 'Active'
        WHERE t.tournament_id = ? AND tm.team_id = ? AND m.student_login_id = ?
          AND t.registration_deadline >= CURDATE() FOR UPDATE");
    mysqli_stmt_bind_param($stmt, 'iis', $tournament_id, $team_id, $captain_id);
    mysqli_stmt_execute($stmt);
    if (!mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        throw new RuntimeException('Entry is unavailable or you are not the captain.');
    }
    $stmt = mysqli_prepare($conn, "SELECT registration_status FROM tournament_teams WHERE tournament_id = ? AND team_id = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $tournament_id, $team_id);
    mysqli_stmt_execute($stmt);
    $entry = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($entry && in_array($entry['registration_status'], ['Pending','Registered'], true)) {
        throw new RuntimeException('This team already has a request or registration.');
    }
    if ($entry) {
        $stmt = mysqli_prepare($conn, "UPDATE tournament_teams SET registration_status = 'Pending', registered_at = CURRENT_TIMESTAMP WHERE tournament_id = ? AND team_id = ?");
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO tournament_teams (tournament_id, team_id, registration_status) VALUES (?, ?, 'Pending')");
    }
    mysqli_stmt_bind_param($stmt, 'ii', $tournament_id, $team_id);
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    $_SESSION['message'] = 'Request sent for admin review.';
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $_SESSION['message'] = $error instanceof RuntimeException ? $error->getMessage() : 'Could not send the request.';
}
header('Location: show_tournament_teams.php');
exit;
?>
