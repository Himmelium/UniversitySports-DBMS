<?php
require_once 'includes/functions.php';
require_login();
require_once 'DBconnect.php';
$is_admin = $_SESSION['account_type'] === 'Admin';
$sql = "SELECT t.tournament_id, t.name AS tournament_name, tm.team_id, tm.team_name,
               s.sport_name, e.registered_at, e.registration_status
        FROM tournament_teams e JOIN tournaments t ON t.tournament_id = e.tournament_id
        JOIN teams tm ON tm.team_id = e.team_id JOIN sports s ON s.sport_id = t.sport_id";
if ($is_admin) {
    $stmt = mysqli_prepare($conn, $sql . " ORDER BY (e.registration_status = 'Pending') DESC, t.start_date, tm.team_name");
} else {
    $stmt = mysqli_prepare($conn, $sql . " JOIN team_members m ON m.team_id = tm.team_id
        WHERE m.student_login_id = ? AND m.member_role = 'Captain' AND m.status = 'Active'
        ORDER BY t.start_date, tm.team_name");
    mysqli_stmt_bind_param($stmt, 's', $_SESSION['login_id']);
}
mysqli_stmt_execute($stmt);
$entries = mysqli_stmt_get_result($stmt);
require_once 'includes/header.php';
?>
<section class="card">
    <h1><?= $is_admin ? 'Tournament requests and entries' : 'My tournament requests' ?></h1>
    <?php if (mysqli_num_rows($entries) === 0): ?>
        <p>No entries yet. Captains can request entry from their team page.</p>
    <?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Tournament</th><th>Team</th><th>Sport</th><th>Requested</th><th>Status</th><?php if ($is_admin): ?><th>Review</th><?php endif; ?></tr></thead>
        <tbody>
        <?php while ($entry = mysqli_fetch_assoc($entries)): ?>
            <tr>
                <td><?= h($entry['tournament_name']) ?></td><td><?= h($entry['team_name']) ?></td>
                <td><?= h($entry['sport_name']) ?></td><td><?= h($entry['registered_at']) ?></td>
                <td><?= h($entry['registration_status']) ?></td>
                <?php if ($is_admin): ?><td>
                    <?php if ($entry['registration_status'] === 'Pending'): ?>
                    <form action="review_tournament_request.php" method="post">
                        <input type="hidden" name="tournament_id" value="<?= (int) $entry['tournament_id'] ?>">
                        <input type="hidden" name="team_id" value="<?= (int) $entry['team_id'] ?>">
                        <button type="submit" name="decision" value="approve">Approve</button>
                        <button type="submit" name="decision" value="reject">Reject</button>
                    </form>
                    <?php endif; ?>
                </td><?php endif; ?>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
    <?php if (!$is_admin): ?><p><a href="show_teams.php">Back to teams</a></p><?php endif; ?>
</section>
<?php require_once 'includes/footer.php'; ?>
