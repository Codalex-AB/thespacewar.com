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

<?php if ($slug === 'zyre'): ?>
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
<?=cardImage('base-command-link')?>
<?=cardImage('brilliance')?>
<?php endif; ?>

<?php if ($slug === 'frank-johnson'): ?>
<h2>Cards Good With This Commander</h2>
<?=cardImage('excellent-work')?>
<?=cardImage('resource-ship')?>
<?php endif; ?>

<?php if ($slug === 'staux'): ?>
<h2>Related cards</h2>

<?=cardImage('acid-projectile')?>
<?=cardImage('alien-missile')?>
<?php endif; ?>

<?php
$card_filters = [];
switch ($slug) {
    case 'capt-wayne-mccarter':
        $card_filters['Slow Spaceships'] = static function (array $card) : bool {
            return $card['type'] === 'Spaceship' && preg_match('/\bSlow\b/i', $card['text'] ?? '') === 1;
        };
        $card_filters['Spaceships With Attack Value 2 or More'] = static function (array $card) : bool {
            return $card['type'] === 'Spaceship' && is_numeric($card['attack']) && $card['attack'] >= 2;
        };
        break;
    case 'naalox':
        $card_filters['Spaceships With Action Cost 1'] = static function (array $card) : bool {
            return $card['type'] === 'Spaceship' && is_numeric($card['cost']) && $card['cost'] == 1;
        };
        break;
    case 'nicia-satu':
        $card_filters['0-Cost Cards'] = static function (array $card) : bool {
            return is_numeric($card['cost']) && $card['cost'] == 0;
        };
        break;
    case 'capt-shera-kinson':
        $card_filters['Spaceships With Action Cost 5 or More'] = static function (array $card) : bool {
            return $card['type'] === 'Spaceship' && is_numeric($card['cost']) && $card['cost'] >= 5;
        };
        break;
}

if ($card_filters !== []) {
    $cards = getCardData();
    foreach ($card_filters as $heading => $matches_card) {
        $matching_cards = array_filter($cards, $matches_card);
        if ($slug === 'capt-shera-kinson') {
            uasort($matching_cards, static function (array $first_card, array $second_card) : int {
                return $second_card['cost'] <=> $first_card['cost'];
            });
        }

        echo '<h2>'.$heading.'</h2>';
        foreach ($matching_cards as $card_slug => $card) {
            echo cardImage($card_slug);
        }
    }
}
?>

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

