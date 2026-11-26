<?php
$card_types = ['Spaceship', 'Event', 'Duration', 'Missile', 'Defense'];
$cards = getCardData();
uasort($cards, static function (array $first_card, array $second_card) : int {
    return (int) $second_card['cost'] <=> (int) $first_card['cost'];
});
?>

<style>
    .faction-deck-cards {display:flex;flex-wrap:wrap;gap:10px;}
    .faction-deck-card {text-align:center;text-decoration:none;}
    .faction-deck-card img {display:block;margin:0;}
    .faction-deck-card span {display:block;margin-top:4px;color:#ddd;font-size:14px;}
</style>

<?php foreach ($card_types as $card_type) { ?>
    <h2><?= $card_type ?> Cards</h2>
    <?php if (isset($card_type_descriptions[$card_type])) { ?>
        <p><?= $card_type_descriptions[$card_type] ?></p>
    <?php } ?>
    <div class="faction-deck-cards">
        <?php foreach ($cards as $card) {
            if ($card['deck_id'] != $faction_deck_id || $card['type'] != $card_type) continue;

            $copies = (int) $card['copies'];
            ?>
            <a class="faction-deck-card" href="/cards/<?= htmlspecialchars($card['slug']) ?>">
                <img src="https://images.thespacewar.com/card-<?= $card['id'] ?>.jpg" alt="<?= htmlspecialchars($card['name']) ?>">
                <span><?= $copies ?> <?= $copies === 1 ? 'copy' : 'copies' ?></span>
            </a>
        <?php } ?>
    </div>
<?php } ?>
