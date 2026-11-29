<p>Avoid is able to counter big cards such as <a href="/cards/supernova">Supernova</a> and big spaceships. The opponent draws a card when Avoid is activated.</p>

<h2>Cards that cost 5 or more</h2>

<?php
foreach (getCardData() as $card_slug => $card) {
    if (!is_numeric($card['cost']) || (int) $card['cost'] < 5) continue;

    echo cardImage($card_slug);
}
?>

<h2>Compare With</h2>

<?=cardImage('cancel')?>

<h2>How it can be stopped</h2>

<?=cardImage('neutralization')?>
<?=cardImage('fatal-error')?>
<?=cardImage('great-disturbance')?>

<h2>Works really good with</h2>

<?=cardImage('destiny-decided')?>

<h2>Changelog During Playtesting</h2>

<ul>
    <li>Buff in November 2026:<br>Cost decreased from 2 to 1. The opponent draws a card when Avoid is activated.</li>
    <li>September 2018: Created.</li>
</ul>
