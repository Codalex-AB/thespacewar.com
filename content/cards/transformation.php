<h2>Spaceships with attack value 3 or more</h2>

<?php
foreach (getCardData() as $card_slug => $card) {
    if ($card['type'] !== 'Spaceship') continue;
    if (!is_numeric($card['attack']) || (int) $card['attack'] < 3) continue;

    echo cardImage($card_slug);
}
?>

<h2>How it can be stopped</h2>

<?=cardImage('neutralization')?>
<?=cardImage('great-disturbance')?>
<?=cardImage('return')?>
<?=cardImage('fatal-error')?>

<h2>Changelog During Playtesting</h2>

<ul>
    <li>Rework in November 2026:<br>Old text “Delayed. Spend 1 action and discard from play: repair and switch a non-paralyzed spaceship’s attack and defense [ OR ] draw 2 cards.” New text: “Delayed. All spaceships have an attack value of 1, regardless of any modifiers.” and now has cost of 2 instead of 1.</li>
    <li>Nerf in September 2026:<br>It now costs 1 action to activate and cannot activate a paralyzed spaceship. An option to draw 2 cards was added.</li>
    <li>April 2020: Created.</li>
</ul>
