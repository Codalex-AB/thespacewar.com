<p>This is truly a card that has made people win in this game. It has a high cost but makes your spaceships so much better.</p>

<h2>Spaceships with attack value 3 or more</h2>

<?php
foreach (getCardData() as $card_slug => $card) {
    if ($card['type'] !== 'Spaceship') continue;
    if (!is_numeric($card['attack']) || (int) $card['attack'] < 3) continue;

    echo cardImage($card_slug);
}
?>

<h2>Cards Good Against</h2>

<?=cardImage('neutralization')?>
<?=cardImage('supernova')?>
<?=cardImage('target-missed')?>

<h2>Good with this</h2>

<?=cardImage('destiny-decided')?>

<h2>Changelog During Playtesting</h2>

<ul>
    <li>Buff in November 2026:<br>Extra attack damage is based on attack value and not action cost. Cost decreased from 2 to 1.</li>
    <li>Rework in October 2026:<br>Earlier it gave all your spaceships +1 in attack value.</li>
    <li>Nerf in January 2020:<br>Used to cost 3 and also made your spaceships fast. But I changed because it would be too good when playing constructed and using a deck similar to The Swarm.</li>
    <li>September 2018: Created.</li>
</ul>

