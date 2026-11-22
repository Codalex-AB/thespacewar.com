<p><em>"In the vastness of space, the most dangerous traps aren't hidden in the dark—they're laid out in the open, waiting for the unwary to stumble into them. When you can control the very ground beneath your enemy's feet, you don't just block their path; you dictate their fate."</em></p>

<p>Obstacles prevents spaceships with an action cost of 4 or more from moving.</p>

<h2>Spaceships with action cost 4 or more</h2>

<?php
$affected_spaceships = array_filter(getCardData(), static function (array $card): bool {
    return $card['type'] === 'Spaceship' && is_numeric($card['cost']) && $card['cost'] >= 4;
});

uasort($affected_spaceships, static function (array $first, array $second): int {
    return $second['cost'] <=> $first['cost'];
});

foreach ($affected_spaceships as $card_slug => $card) {
    echo cardImage($card_slug);
}
?>


<h2>Changelog During Playtesting</h2>

<ul>
    <li>Rework in November 2026:<br>Replaced &ldquo;Players can&rsquo;t place station cards using the normal station placement.&rdquo; with &ldquo;Spaceships with action cost 4 or more can&rsquo;t move.&rdquo;</li>
    <li>November 2026:<br>Moved from United Stars to The Swarm deck.</li>
    <li>Buff in August 2026:<br>Cost decreased from 2 to 1.</li>
    <li>Buff in December 2025:<br>Cost to play reduced from 3 to 2. Players are now able to move positions of station cards.</li>
    <li>February 2021:<br>Card created and entered playtesting.</li>
</ul>

