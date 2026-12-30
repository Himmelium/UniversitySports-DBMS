<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SESSION['account_type'] ?? '') !== 'Student') {
    header('Location: show_teams.php');
    exit;
}

$team_id = filter_var($_POST['team_id'] ?? null, FILTER_VALIDATE_INT);
$student_login_id = trim($_POST['student_login_id'] ?? '');
$action = $_POST['action'] ?? '';
$captain_id = $_SESSION['login_id'];

if (!$team_id || $student_login_id === '' || !in_array($action, ['remove_player', 'transfer_captain'], true)) {
    $_SESSION['message'] = 'Choose a valid team action.';
    header('Location: show_teams.php');
    exit;
}

mysqli_begin_transaction($conn);
try {
    $captain = mysqli_prepare($conn, "SELECT member_role, status FROM team_members WHERE team_id = ? AND student_login_id = ? FOR UPDATE");
    mysqli_stmt_bind_param($captain, 'is', $team_id, $captain_id);
    mysqli_stmt_execute($captain);
    $current_captain = mysqli_fetch_assoc(mysqli_stmt_get_result($captain));
    if (!$current_captain || $current_captain['member_role'] !== 'Captain' || $current_captain['status'] !== 'Active') {
        throw new RuntimeException('Only the active team captain can manage team members.');
    }

    $target = mysqli_prepare($conn, "SELECT member_role, status FROM team_members WHERE team_id = ? AND student_login_id = ? FOR UPDATE");
    mysqli_stmt_bind_param($target, 'is', $team_id, $student_login_id);
    mysqli_stmt_execute($target);
    $member = mysqli_fetch_assoc(mysqli_stmt_get_result($target));
    if (!$member || $member['status'] !== 'Active' || $member['member_role'] !== 'Player') {
        throw new RuntimeException('Choose an active player on this team.');
    }

    if ($action === 'remove_player') {
        $update = mysqli_prepare($conn, "UPDATE team_members SET status = 'Removed' WHERE team_id = ? AND student_login_id = ? AND member_role = 'Player' AND status = 'Active'");
        mysqli_stmt_bind_param($update, 'is', $team_id, $student_login_id);
        mysqli_stmt_execute($update);
        if (mysqli_stmt_affected_rows($update) !== 1) {
            throw new RuntimeException('The player could not be removed.');
        }
        $_SESSION['message'] = 'Player removed from the team.';
    } else {
        $demote = mysqli_prepare($conn, "UPDATE team_members SET member_role = 'Player' WHERE team_id = ? AND student_login_id = ? AND member_role = 'Captain' AND status = 'Active'");
        mysqli_stmt_bind_param($demote, 'is', $team_id, $captain_id);
        mysqli_stmt_execute($demote);
        if (mysqli_stmt_affected_rows($demote) !== 1) {
            throw new RuntimeException('The current captain could not be demoted.');
        }

        $promote = mysqli_prepare($conn, "UPDATE team_members SET member_role = 'Captain' WHERE team_id = ? AND student_login_id = ? AND member_role = 'Player' AND status = 'Active'");
        mysqli_stmt_bind_param($promote, 'is', $team_id, $student_login_id);
        mysqli_stmt_execute($promote);
        if (mysqli_stmt_affected_rows($promote) !== 1) {
            throw new RuntimeException('The new captain could not be assigned.');
        }
        $_SESSION['message'] = 'Captaincy transferred. You are now a player on the team.';
    }

    mysqli_commit($conn);
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $_SESSION['message'] = $error instanceof RuntimeException ? $error->getMessage() : 'The team change could not be saved.';
}

header('Location: show_teams.php');
exit;
?>
