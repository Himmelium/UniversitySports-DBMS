<?php
require_once 'includes/functions.php';
require_login();
require_once 'DBconnect.php';
if ($_SESSION['account_type'] !== 'Student') {
    header('Location: show_tournament_teams.php');
    exit;
}
$team_id = (int) ($_GET['team_id'] ?? 0);
$captain_id = $_SESSION['login_id'];
$stmt = mysqli_prepare($conn, "SELECT t.team_id, t.team_name, t.sport_id FROM teams t
    JOIN team_members m ON m.team_id = t.team_id
    WHERE t.team_id = ? AND m.student_login_id = ? AND m.member_role = 'Captain'
      AND m.status = 'Active' AND t.status = 'Active'");
mysqli_stmt_bind_param($stmt, 'is', $team_id, $captain_id);
mysqli_stmt_execute($stmt);
$team = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$team) {
    $_SESSION['message'] = 'Choose a team you captain.';
    header('Location: show_teams.php');
    exit;
}
$sport_id = $team['sport_id'];
$stmt = mysqli_prepare($conn, "SELECT t.tournament_id, t.name, t.registration_deadline
    FROM tournaments t LEFT JOIN tournament_teams e ON e.tournament_id = t.tournament_id AND e.team_id = ?
    WHERE t.sport_id = ? AND t.registration_deadline >= CURDATE()
      AND (e.team_id IS NULL OR e.registration_status IN ('Rejected','Withdrawn'))
    ORDER BY t.start_date");
mysqli_stmt_bind_param($stmt, 'ii', $team_id, $sport_id);
mysqli_stmt_execute($stmt);
$tournaments = mysqli_stmt_get_result($stmt);
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Request tournament entry</h1>
    <p>Team: <?= h($team['team_name']) ?></p>
    <?php if (mysqli_num_rows($tournaments) === 0): ?>
        <p>No available tournaments for this team right now.</p>
    <?php else: ?>
        <form action="insert_tournament_team.php" method="post">
            <input type="hidden" name="team_id" value="<?= $team_id ?>">
            <label>Tournament<select name="tournament_id" required>
                <option value="">Choose a tournament</option>
                <?php while ($tournament = mysqli_fetch_assoc($tournaments)): ?>
                    <option value="<?= (int) $tournament['tournament_id'] ?>"><?= h($tournament['name']) ?> (deadline <?= h($tournament['registration_deadline']) ?>)</option>
                <?php endwhile; ?>
            </select></label>
            <button type="submit">Send request</button>
        </form>
    <?php endif; ?>
    <p><a href="show_tournament_teams.php">View my requests</a></p>
</section>
<?php require_once 'includes/footer.php'; ?>
