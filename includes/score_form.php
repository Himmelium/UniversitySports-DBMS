<?php
// Include this form with a $match_id and a $match containing home_team and away_team.
?>
<form action="update_match_result.php" method="post">
    <input type="hidden" name="match_id" value="<?= (int) $match_id ?>">
    <label><?= h($match['home_team']) ?> score
        <input type="number" name="home_score" min="0" max="65535" required>
    </label>
    <label><?= h($match['away_team']) ?> score
        <input type="number" name="away_score" min="0" max="65535" required>
    </label>
    <button type="submit">Save result</button>
</form>
