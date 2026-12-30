<?php
require_once 'includes/functions.php';
require_login();
require_once 'DBconnect.php';

if ($_SESSION['account_type'] === 'Admin') {
    $sql = "SELECT t.team_id, t.team_name, t.team_type, s.sport_name, t.status,
                   u.first_name, u.last_name, 0 AS can_manage
            FROM teams t JOIN sports s ON s.sport_id = t.sport_id
            JOIN team_members tm ON tm.team_id = t.team_id AND tm.member_role = 'Captain' AND tm.status = 'Active'
            JOIN users u ON u.login_id = tm.student_login_id ORDER BY t.team_name";
    $stmt = mysqli_prepare($conn, $sql);
} else {
    $sql = "SELECT t.team_id, t.team_name, t.team_type, s.sport_name, t.status,
                   u.first_name, u.last_name, (mine.member_role = 'Captain') AS can_manage
            FROM teams t JOIN sports s ON s.sport_id = t.sport_id
            JOIN team_members mine ON mine.team_id = t.team_id AND mine.student_login_id = ? AND mine.status = 'Active'
            JOIN team_members tm ON tm.team_id = t.team_id AND tm.member_role = 'Captain' AND tm.status = 'Active'
            JOIN users u ON u.login_id = tm.student_login_id ORDER BY t.team_name";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $_SESSION['login_id']);
}
mysqli_stmt_execute($stmt);
$teams = mysqli_stmt_get_result($stmt);
require_once 'includes/header.php';
?>
<section class="card">
    <h1>Teams</h1>
    <?php if ($_SESSION['account_type'] === 'Student'): ?><p><a class="button" href="add_team.php">Create team</a></p><?php endif; ?>
    <?php if (mysqli_num_rows($teams) === 0): ?><p>No teams to show yet.</p><?php endif; ?>
    <?php while ($team = mysqli_fetch_assoc($teams)): ?>
        <?php $team_id = (int) $team['team_id']; $can_manage = (int) $team['can_manage'] === 1; ?>
        <article class="team-card">
            <h2><?= h($team['team_name']) ?></h2>
            <p><?= h($team['sport_name']) ?> · <?= h($team['team_type']) ?> · <?= h($team['status']) ?></p>
            <p>Captain: <?= h($team['first_name'] . ' ' . $team['last_name']) ?></p>
            <?php
            $member_sql = "SELECT u.login_id, u.first_name, u.last_name, tm.member_role
                           FROM team_members tm JOIN users u ON u.login_id = tm.student_login_id
                           WHERE tm.team_id = ? AND tm.status = 'Active' ORDER BY tm.member_role DESC, u.first_name";
            $member_stmt = mysqli_prepare($conn, $member_sql);
            mysqli_stmt_bind_param($member_stmt, 'i', $team_id);
            mysqli_stmt_execute($member_stmt);
            $members = mysqli_stmt_get_result($member_stmt);
            ?>
            <h3>Members</h3>
            <ul><?php while ($member = mysqli_fetch_assoc($members)): ?>
                <li>
                    <?= h($member['first_name'] . ' ' . $member['last_name']) ?> (<?= h($member['login_id']) ?>) — <?= h($member['member_role']) ?>
                    <?php if ($can_manage && $member['member_role'] === 'Player'): ?>
                        <form class="inline" action="manage_team_member.php" method="post" onsubmit="return confirm('Assign captaincy to this player? You will become a player.');">
                            <input type="hidden" name="team_id" value="<?= $team_id ?>">
                            <input type="hidden" name="student_login_id" value="<?= h($member['login_id']) ?>">
                            <input type="hidden" name="action" value="transfer_captain">
                            <button class="team-action-button" type="submit">Make captain</button>
                        </form>
                        <form class="inline" action="manage_team_member.php" method="post" onsubmit="return confirm('Remove this player from the team?');">
                            <input type="hidden" name="team_id" value="<?= $team_id ?>">
                            <input type="hidden" name="student_login_id" value="<?= h($member['login_id']) ?>">
                            <input type="hidden" name="action" value="remove_player">
                            <button class="team-action-button" type="submit">Remove</button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endwhile; ?></ul>
            <?php if ($can_manage): ?>
                <p><a href="add_team_member.php?team_id=<?= $team_id ?>">Add a player</a> · <a href="register_tournament_teams.php?team_id=<?= $team_id ?>">Request tournament entry</a></p>
            <?php endif; ?>
        </article>
    <?php endwhile; ?>
</section>
<?php require_once 'includes/footer.php'; ?>

