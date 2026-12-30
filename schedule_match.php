<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$tournaments = mysqli_query($conn, "SELECT tournament_id, name, start_date, end_date FROM tournaments WHERE end_date >= CURDATE() ORDER BY start_date");
$entries = mysqli_query($conn, "SELECT tt.tournament_id, tm.team_id, tm.team_name, s.sport_name
                                FROM tournament_teams tt JOIN teams tm ON tm.team_id = tt.team_id
                                JOIN tournaments t ON t.tournament_id = tt.tournament_id
                                JOIN sports s ON s.sport_id = t.sport_id
                                WHERE tt.registration_status = 'Registered' ORDER BY tm.team_name");
$tournament_list = [];
while ($row = mysqli_fetch_assoc($tournaments)) {
    $tournament_list[] = $row;
}
$first_tournament = $tournament_list[0] ?? null;
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Schedule a match</h1>
    <p>Only teams registered for the selected tournament can play. Choose two different teams.</p>
    <form action="insert_match.php" method="post" data-validate-match="1">
        <label>Tournament<select name="tournament_id" required>
            <?php foreach ($tournament_list as $tournament): ?>
                <option value="<?= (int) $tournament['tournament_id'] ?>"
                    data-start="<?= h($tournament['start_date']) ?>" data-end="<?= h($tournament['end_date']) ?>"><?= h($tournament['name']) ?></option>
            <?php endforeach; ?>
        </select></label>
        <p id="tournament-date-hint" aria-live="polite">
            <?php if ($first_tournament): ?>
                Tournament dates: <?= h($first_tournament['start_date']) ?> to <?= h($first_tournament['end_date']) ?>
            <?php else: ?>No upcoming or ongoing tournaments available.<?php endif; ?>
        </p>
        <label>Home team<select name="home_team_id" required>
            <?php if (mysqli_num_rows($entries) > 0) mysqli_data_seek($entries, 0); while ($team = mysqli_fetch_assoc($entries)): ?><option value="<?= (int) $team['team_id'] ?>" data-tournament="<?= (int) $team['tournament_id'] ?>"><?= h($team['team_name'] . ' — ' . $team['sport_name']) ?></option><?php endwhile; ?>
        </select></label>
        <label>Away team<select name="away_team_id" required>
            <?php if (mysqli_num_rows($entries) > 0) mysqli_data_seek($entries, 0); while ($team = mysqli_fetch_assoc($entries)): ?><option value="<?= (int) $team['team_id'] ?>" data-tournament="<?= (int) $team['tournament_id'] ?>"><?= h($team['team_name'] . ' — ' . $team['sport_name']) ?></option><?php endwhile; ?>
        </select></label>
        <label>Date and time<input type="datetime-local" name="scheduled_at" aria-describedby="tournament-date-hint" required></label>
        <label>Venue<select name="venue" required>
            <option value="">Choose a venue</option>
            <option>Multi Purpose Hall</option>
            <option>Annex Ground</option>
            <option>Main Ground</option>
        </select></label>
        <button type="submit">Save match</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
