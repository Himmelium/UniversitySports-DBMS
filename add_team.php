<?php
require_once 'includes/functions.php';
require_login();
if ($_SESSION['account_type'] !== 'Student') {
    require_once 'includes/header.php';
    echo '<section class="card"><p>Only students can create teams.</p></section>';
    require_once 'includes/footer.php';
    exit;
}
require_once 'DBconnect.php';
$sports = mysqli_query($conn, "SELECT sport_id, sport_name, minimum_players, maximum_players FROM sports WHERE is_active = 1 AND sport_type = 'Team' ORDER BY sport_name");
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Create a team</h1>
    <p>Your team will represent your department, and you will become its captain.</p>
    <form action="insert_team.php" method="post">
        <label>Team name<input name="team_name" required maxlength="100"></label>
        <label>Sport<select name="sport_id" required>
            <?php while ($sport = mysqli_fetch_assoc($sports)): ?>
                <option value="<?= (int) $sport['sport_id'] ?>"><?= h($sport['sport_name']) ?> (<?= (int) $sport['minimum_players'] ?>–<?= (int) $sport['maximum_players'] ?> players)</option>
            <?php endwhile; ?>
        </select></label>
        <button type="submit">Create team</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
