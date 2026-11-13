<?php

$commander_data = commanderData();
$slug = str_replace('commanders/', '', URL);

if (!isset($commander_data[$slug])) {
    dieWith404('<p>This page does not exist</p>');
}

$data = $commander_data[$slug];
$title_tag = 'Commander Card: '.$data['name'].' | TheSpaceWar.com';
require(ROOT.'view/head.php');

?>

<h1><?=$data['name']?></h1>

<div class="title"><?=$data['title']?></div>

<img src="https://images.thespacewar.com/commander-<?=$data['id']?>.png" class="extra-big">

<div class="rules"><?=$data['rules']?><br><br>Life Points: <strong><?=$data['life']?></strong></div>

<div class="lore"><?=$data['lore']?></div>

<?php if ($slug === 'vorlax'): ?>
<h2>Duration Cards</h2>

<?php
$cards_array = getCardData();
uasort($cards_array, static function (array $first_card, array $second_card) : int {
    return (int) $second_card['cost'] <=> (int) $first_card['cost'];
});
foreach ($cards_array as $card_slug => $card): ?>
    <?php if ($card['type'] !== 'Duration') continue; ?>
    <?=cardImage($card_slug)?>
<?php endforeach; ?>

<?php endif; ?>

<?php if ($slug === 'the-miller'): ?>
<h2>Cards Good With This Commander</h2>

<?=cardImage('excellent-work')?>
<?=cardImage('grand-opportunity')?>
<?=cardImage('good-karma')?>
<?=cardImage('release-of-energy')?>
<?=cardImage('discovery')?>
<?=cardImage('sabotage')?>


<?php endif; ?>


<h2>Changelog During Playtesting</h2>

<ul>
    <?php foreach ($data['changelog'] as $entry): ?>
        <li><?=$entry?></li>
    <?php endforeach; ?>
</ul>


<h2>Other Commanders</h2>

<?php
foreach ($commander_data as $slug2 => $data) {
    if ($slug == $slug2 || $slug2 == '') continue;
    echo '<a href="/commanders/'.$slug2.'"><img src="https://images.thespacewar.com/commander-'.$data['id'].'.png"></a>';
}

