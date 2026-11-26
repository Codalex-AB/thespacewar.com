<?php
$title_tag = 'Leaderboard | TheSpaceWar.com';
$standings = leaderboardStandings(TIMESTAMP);
require(ROOT.'view/head.php');

?>

<h1>Leaderboard</h1>

<p>Rankings update from logged matches.</p>

<?php if ($standings['recent']): ?>
    <?=leaderboardTable('Last 90 days', $standings['recent'])?>
<?php else: ?>
    <p>No ranked matches in the last 90 days.</p>
<?php endif; ?>

<h2>How the Rating Score is calculated</h2>

<p>Only the last 90 days are consiered and this is the formula used:<br>
<code>win_rate*(min(win_count,20)/20)*100</code><br>
(Basically win rate but win count is also used if less than 20 wins).</p>

<h3>Scoring of a match is ignored if:</h3>

<ul>

<?php
foreach (scoringIgnoredReasons() as $reason) {

    if ( $reason['active'] === false ) continue;
    
    echo "<li>".$reason['desc']."</li>";
}
?>
</ul>

