<?php
$title_tag = 'Leaderboard | TheSpaceWar.com';
$standings = leaderboardStandings(TIMESTAMP);
require(ROOT.'view/head.php');

?>

<h1>Leaderboard</h1>

<p>Rankings update from logged games.</p>

<?php if ($standings['recent']): ?>
    <?=leaderboardTable('Last 90 days', $standings['recent'])?>
<?php else: ?>
    <p>No ranked games in the last 90 days.</p>
<?php endif; ?>

<h2>How the Rating Score is calculated</h2>

<p>The Rating Score uses valid logged games from the last 90 days. Below is the formula which basically is win rate but scaled down if there is less than 20 wins to encourage players to keep playing.</p>
<p><code>win_rate * (min(wins, 20) / 20) * 100</code></p>

<h3>Scoring of a game is ignored if:</h3>

<ul>

<?php
foreach (scoringIgnoredReasons() as $reason) {

    if ( $reason['active'] === false ) continue;
    
    echo "<li>".$reason['desc']."</li>";
}
?>
</ul>

