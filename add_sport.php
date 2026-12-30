<?php
require_once 'includes/functions.php';
require_admin();
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Add sport</h1>
    <form action="insert_sport.php" method="post" data-validate-sport-range="1">
        <label>Sport name<input name="sport_name" data-unique-check="sport-name" required></label>
        <label>Minimum players<input type="number" name="minimum_players" min="1" value="1" required></label>
        <label>Maximum players<input type="number" name="maximum_players" min="1" value="11" required></label>
        <button type="submit">Save sport</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
