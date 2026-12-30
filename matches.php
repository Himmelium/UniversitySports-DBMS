<?php
require_once 'includes/functions.php';
require_login();
require_once 'DBconnect.php';

$is_admin = $_SESSION['account_type'] === 'Admin';
if ($is_admin) {
    $tournaments = mysqli_query($conn, "SELECT tournament_id, name, start_date, end_date FROM tournaments ORDER BY start_date DESC");
} else {
    $stmt = mysqli_prepare($conn, "SELECT DISTINCT t.tournament_id, t.name, t.start_date, t.end_date
        FROM tournaments t JOIN tournament_teams e ON e.tournament_id = t.tournament_id
        JOIN team_members m ON m.team_id = e.team_id
        WHERE m.student_login_id = ? AND m.status = 'Active' AND e.registration_status = 'Registered'
        ORDER BY t.start_date DESC");
    mysqli_stmt_bind_param($stmt, 's', $_SESSION['login_id']);
    mysqli_stmt_execute($stmt);
    $tournaments = mysqli_stmt_get_result($stmt);
}
$today = (new DateTimeImmutable('today', new DateTimeZone('Asia/Dhaka')))->format('Y-m-d');
$available = [];
$groups = ['Ongoing' => [], 'Upcoming' => [], 'Completed' => []];
while ($row = mysqli_fetch_assoc($tournaments)) {
    $id = (int) $row['tournament_id'];
    $available[$id] = $row['name'];
    $group = $row['end_date'] < $today ? 'Completed' : ($row['start_date'] > $today ? 'Upcoming' : 'Ongoing');
    $groups[$group][$id] = $row;
}
$tournament_id = (int) ($_GET['tournament_id'] ?? 0);
$view = ($_GET['view'] ?? 'upcoming') === 'done' ? 'done' : 'upcoming';
$selected = isset($available[$tournament_id]);
$matches = null;
if ($selected) {
    $status = $view === 'done' ? 'Completed' : 'Scheduled';
    $order = $view === 'done' ? 'DESC' : 'ASC';
    $sql = "SELECT m.match_id, m.scheduled_at, m.venue, m.status,
                   home.team_name AS home_team, away.team_name AS away_team,
                   hp.score AS home_score, ap.score AS away_score,
                   (SELECT GROUP_CONCAT(CONCAT(ref.first_name, ' ', ref.last_name, ' (', mr.assignment_role, ')')
                                        ORDER BY mr.assignment_role SEPARATOR ', ')
                    FROM match_referees mr JOIN referees ref ON ref.referee_id = mr.referee_id
                    WHERE mr.match_id = m.match_id) AS referee_names
            FROM matches m
            JOIN match_participants hp ON hp.match_id = m.match_id AND hp.side = 'Home'
            JOIN teams home ON home.team_id = hp.team_id
            JOIN match_participants ap ON ap.match_id = m.match_id AND ap.side = 'Away'
            JOIN teams away ON away.team_id = ap.team_id
            WHERE m.tournament_id = ? AND m.status = ?
            ORDER BY m.scheduled_at $order";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'is', $tournament_id, $status);
    mysqli_stmt_execute($stmt);
    $matches = mysqli_stmt_get_result($stmt);
}
require_once 'includes/header.php';
?>
<section class="card">
    <h1>Matches</h1>
    <?php if ($is_admin): ?><p><a class="button" href="schedule_match.php">Schedule match</a></p><?php endif; ?>
    <?php if (!$selected): ?>
        <h2>Tournaments</h2>
        <?php if (!$available): ?><p>No tournaments available.</p><?php else: ?>
        <?php foreach ($groups as $label => $tournaments): ?>
            <h3><?= h($label) ?></h3>
            <?php if (!$tournaments): ?><p>None.</p><?php else: ?>
            <ul>
                <?php foreach ($tournaments as $id => $tournament): ?>
                    <li><a href="matches.php?tournament_id=<?= $id ?>"><?= h($tournament['name']) ?></a>
                        (<?= h($tournament['start_date']) ?> to <?= h($tournament['end_date']) ?>)</li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php endif; ?>
    <?php else: ?>
        <p><a href="matches.php">Back to tournaments</a></p>
        <h2><?= h($available[$tournament_id]) ?></h2>
        <p class="match-tabs">
            <a class="<?= $view === 'upcoming' ? 'current' : '' ?>" href="matches.php?tournament_id=<?= $tournament_id ?>&amp;view=upcoming">Upcoming</a>
            <a class="<?= $view === 'done' ? 'current' : '' ?>" href="matches.php?tournament_id=<?= $tournament_id ?>&amp;view=done">Done</a>
        </p>
        <?php if (mysqli_num_rows($matches) === 0): ?><p>No <?= $view === 'done' ? 'completed' : 'scheduled' ?> matches to show.</p><?php endif; ?>
        <?php while ($match = mysqli_fetch_assoc($matches)): ?>
            <?php
            $home_result = $away_result = '';
            if ($view === 'done' && $match['home_score'] !== null && $match['away_score'] !== null) {
                $home_score = (int) $match['home_score'];
                $away_score = (int) $match['away_score'];
                $home_result = $home_score === $away_score ? 'DRAW' : ($home_score > $away_score ? 'WON' : 'LOST');
                $away_result = $home_score === $away_score ? 'DRAW' : ($away_score > $home_score ? 'WON' : 'LOST');
            }
            ?>
            <article class="team-card">
                <h3><?= h($match['home_team']) ?> vs <?= h($match['away_team']) ?></h3>
                <?php if ($home_result !== ''): ?>
                    <p><strong><?= h($match['home_team']) ?> <?= $home_score ?> – <?= $away_score ?> <?= h($match['away_team']) ?></strong></p>
                    <p><?= h($match['home_team']) ?> · <?= $home_result ?> &nbsp; | &nbsp; <?= h($match['away_team']) ?> · <?= $away_result ?></p>
                <?php endif; ?>
                <p><?= h($match['scheduled_at']) ?> · <?= h($match['venue']) ?></p>
                <p>Referees: <?= h($match['referee_names'] ?: 'Not assigned yet') ?></p>
                <?php if ($is_admin && $view === 'upcoming'): ?>
                    <p><a href="assign_referee.php?match_id=<?= (int) $match['match_id'] ?>">Assign referee</a> ·
                    <a href="record_result.php?match_id=<?= (int) $match['match_id'] ?>">Record result</a></p>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
    <?php endif; ?>
</section>
<?php require_once 'includes/footer.php'; ?>
