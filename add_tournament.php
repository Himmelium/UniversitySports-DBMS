<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$today = new DateTimeImmutable('today', new DateTimeZone('Asia/Dhaka'));
$tomorrow = $today->modify('+1 day')->format('Y-m-d');
$sports = mysqli_query($conn, 'SELECT sport_id, sport_name FROM sports WHERE is_active = 1 ORDER BY sport_name');
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Add tournament</h1>
    <form action="insert_tournament.php" method="post" data-validate-tournament="1">
        <label>Tournament name<input name="name" maxlength="150" data-unique-check="tournament-name" required></label>
        <label>Sport<select name="sport_id" required>
            <?php while ($sport = mysqli_fetch_assoc($sports)): ?>
                <option value="<?= (int) $sport['sport_id'] ?>"><?= h($sport['sport_name']) ?></option>
            <?php endwhile; ?>
        </select></label>
        <label>Registration deadline<input type="date" name="registration_deadline" min="<?= h($tomorrow) ?>" required></label>
        <label>Start date<input type="date" name="start_date" min="<?= h($tomorrow) ?>" required></label>
        <label>End date<input type="date" name="end_date" min="<?= h($tomorrow) ?>" required></label>
        <label>Maximum teams (optional)<input type="number" name="maximum_teams" min="2" max="65535"></label>
        <button type="submit">Save tournament</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
