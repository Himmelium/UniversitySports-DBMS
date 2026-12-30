<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: show_tournament_teams.php');
    exit;
}
$tournament_id = (int) ($_POST['tournament_id'] ?? 0);
$team_id = (int) ($_POST['team_id'] ?? 0);
$decision = $_POST['decision'] ?? '';
if (!$tournament_id || !$team_id || !in_array($decision, ['approve', 'reject'], true)) {
    $_SESSION['message'] = 'Choose a valid request.';
    header('Location: show_tournament_teams.php');
    exit;
}
mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "SELECT maximum_teams, end_date FROM tournaments WHERE tournament_id = ? FOR UPDATE");
    mysqli_stmt_bind_param($stmt, 'i', $tournament_id);
    mysqli_stmt_execute($stmt);
    $tournament = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$tournament) {
        throw new RuntimeException('Tournament not found.');
    }
    $stmt = mysqli_prepare($conn, "SELECT registration_status FROM tournament_teams WHERE tournament_id = ? AND team_id = ? FOR UPDATE");
    mysqli_stmt_bind_param($stmt, 'ii', $tournament_id, $team_id);
    mysqli_stmt_execute($stmt);
    $entry = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$entry || $entry['registration_status'] !== 'Pending') {
        throw new RuntimeException('This request has already been reviewed.');
    }
    if ($decision === 'approve') {
        if ($tournament['end_date'] < date('Y-m-d')) {
            throw new RuntimeException('This tournament is closed.');
        }
        $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM tournament_teams WHERE tournament_id = ? AND registration_status = 'Registered'");
        mysqli_stmt_bind_param($stmt, 'i', $tournament_id);
        mysqli_stmt_execute($stmt);
        $count = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
        if ($tournament['maximum_teams'] !== null && $count >= (int) $tournament['maximum_teams']) {
            throw new RuntimeException('The tournament has reached its team limit.');
        }
    }
    $status = $decision === 'approve' ? 'Registered' : 'Rejected';
    $stmt = mysqli_prepare($conn, "UPDATE tournament_teams SET registration_status = ? WHERE tournament_id = ? AND team_id = ?");
    mysqli_stmt_bind_param($stmt, 'sii', $status, $tournament_id, $team_id);
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    $_SESSION['message'] = $decision === 'approve' ? 'Team approved.' : 'Request rejected.';
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $_SESSION['message'] = $error instanceof RuntimeException ? $error->getMessage() : 'Could not review the request.';
}
header('Location: show_tournament_teams.php');
exit;
?>
