<?php


function generate_print_url(int $commander, array $cards) : string
{
    $print_url = 'https://thespacewar.com/print/cards?commander='.$commander.'&card_list=';
    foreach ($cards as $card_id => $count) {
        for ($i=0; $i < $count; $i++) {
            $print_url .= $card_id.',';
        }
    }
    return $print_url;
}

function card_copy_limit(int $card_id, int $commander_id) : int
{
    if ($card_id === 78) return 10; // Drone
    return $commander_id === 2 ? 4 : 3; // Keve Bakins
}

function cards_as_json(array $cards_data, int $commander_id, int &$total_cards) : string
{
    $a = [];

    foreach ($cards_data as $card => $value) {
        $value['id'] = (int) $value['id'];
        $card_count = max(0, min(
            (int) ($_POST['cardcount-'.$value['id']] ?? 0),
            card_copy_limit($value['id'], $commander_id)
        ));
        if ($card_count === 0) continue;
        $a[$value['id']] = $card_count;
        $total_cards += $a[$value['id']];
    }

    return json_encode($a);
}

function show_cards_by_type(array $cards_data, array $cards, string $type) : void
{
    global $framed_cards;
    
    foreach ($cards_data as $card => $value) {

        if ($value['type'] != $type) continue;

        echo "<div class='card'>";
            echo '<div class="frames-data">';
            if ( isset( $framed_cards[$value['id']][1] ) ) {
                echo '<span style="color:#C0C0C0" title="You have '.$framed_cards[$value['id']][1].' in Silver frame">';
                for ($i=0; $i < $framed_cards[$value['id']][1]; $i++) { 
                    echo '•';
                }
                echo '</span>';
            }
            if ( isset( $framed_cards[$value['id']][2] ) ) {
                echo '<span style="color:#FFD700" title="You have '.$framed_cards[$value['id']][2].' in Gold frame">';
                for ($i=0; $i < $framed_cards[$value['id']][2]; $i++) { 
                    echo '•';
                }
                echo '</span>';
            }
            if ( isset( $framed_cards[$value['id']][3] ) ) {
                echo '<span style="color:#b9f2ff" title="You have '.$framed_cards[$value['id']][3].' in Diamond frame">';
                for ($i=0; $i < $framed_cards[$value['id']][3]; $i++) { 
                    echo '•';
                }
                echo '</span>';
            }
            echo '&nbsp;</div>';
            echo "<img src=\"https://images.thespacewar.com/card-".$value['id'].".jpg\">";
            echo "<a class='card-page-link' href='/cards/".$value['slug']."' target='_blank' rel='noopener' title='Open ".htmlspecialchars($value['name'], ENT_QUOTES)." card page' aria-label='Open ".htmlspecialchars($value['name'], ENT_QUOTES)." card page in a new tab'>i</a>";
            echo "<div><a href='javascript:void(0)' onclick=\"javascript:addRemoveCard(".$value['id'].", 'remove')\" id='remove-".$value['id']."' style='display:none;'>-</a></div>";
            echo "<div><span id='count-".$value['id']."'>";
            echo $cards[$value['id']] ?? 0;
            echo "</span></div>";
            echo "<div><a href='javascript:void(0)' onclick=\"javascript:addRemoveCard(".$value['id'].", 'add')\" id='add-".$value['id']."'>+</a></div>";
            echo "<input type='hidden' name='cardcount-".$value['id']."' value='";
            echo $cards[$value['id']] ?? 0;
            echo "' id='cardcount-".$value['id']."'>";
        echo "</div>";
    }
}

function get_framed_cards( int $logged_in_id ) : array
{
    $pdo = PDOWrap::getInstance();

    $framed_cards = [];

    $result = $pdo->run("SELECT card_id, frame_type, amount FROM framed_cards WHERE `user_id` = ? AND amount > 0;", [$logged_in_id])->fetchAll();
    foreach($result as $row) {
        $framed_cards[$row['card_id']][$row['frame_type']] = $row['amount'];
    }

    return $framed_cards;
}

function selected_constructed_deck_id() : int
{
    if (!isset($_COOKIE['constructed_deck'])) {
        return 0;
    }

    $cookie = json_decode($_COOKIE['constructed_deck'], true);
    if (!is_array($cookie) || !isset($cookie['deck_id'])) {
        return 0;
    }

    return (int) $cookie['deck_id'];
}

function select_constructed_deck(array $deck, array $cards) : void
{
    $deck_id = (int) $deck['id'];
    $cookie_value = [
        'deck_id' => $deck_id,
        'deck_name' => $deck['deck_name'],
        'commander' => (int) $deck['commander'],
        'card_count' => (int) $deck['card_count'],
        'cards' => $cards,
        'hash' => md5($deck_id . $deck['commander'] . json_encode($cards) . SECRET_SALT_CONSTRUCTED_DECK),
    ];
    set_cookie('constructed_deck', json_encode($cookie_value), TIMESTAMP+(3600*24*100));
}

//////////////// End of functions ///////////////////

if ($logged_in === []) {
    require(ROOT.'view/login.php');
    require(ROOT.'view/footer.php');
    die();
}

$pdo = PDOWrap::getInstance();

if (isset($_POST['select_deck'])) {
    $selected_id = filter_var($_POST['select_deck'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($selected_id !== false) {
        $deck = $pdo->run("SELECT * FROM decks WHERE id = ? AND user_id = ? LIMIT 1", [$selected_id, $logged_in['id']])->fetch();
        if ($deck) {
            select_constructed_deck($deck, json_decode($deck['cards'], true));
        }
    }

    header('Location: /account/deck', true, 303);
    die();
}

if (isset($_GET['id'])) {
    $_GET['id'] = (int) $_GET['id'];
    $row = $pdo->run("SELECT * FROM decks WHERE id = ? AND user_id = ? LIMIT 1", [$_GET['id'], $logged_in['id']])->fetch();

    if (!isset($row['id'])) {
        header("Location: /account/deck");
        die();
    }
    $edit_deck = true;
    $deck_id = (int) $row['id'];
    $cards = json_decode($row['cards'], true);
    $total_cards = (int) $row['card_count'];
    $form_action_url = '/account/deck?id='.$deck_id; // Getting rid of the #edit after submit

    select_constructed_deck($row, $cards);

    if (isset($_POST['delete_deck'])) {
        $pdo->run("DELETE FROM decks WHERE id = ? AND user_id = ?", [$deck_id, $logged_in['id']]);
        header("Location: /account/deck");
        die();
    }

} else {
    $edit_deck = false;
    $cards = [];
    $total_cards = 0;
    $form_action_url = '/account/deck?create';
}


$commander_data = commanderData();

$cards_data = getCardData();
// Sort by cost https://stackoverflow.com/a/22393663
usort($cards_data, function ($a, $b) {
    return ( $a['cost'] < $b['cost'] ? 1 : -1 );
});



if (isset($_POST['submit'])) {

    $_POST['commander'] = (int) $_POST['commander'];

    $total_cards = 0;
    $cards_as_json = cards_as_json($cards_data, $_POST['commander'], $total_cards);


    $_POST['public'] = isset($_POST['public']) ? 1 : 0;

    if ($edit_deck) {
        $pdo->run("UPDATE decks SET deck_name = ?, commander = ".$_POST['commander'].", card_count = ".$total_cards.", time_saved = ".TIMESTAMP.", public = ".$_POST['public'].", cards = ? WHERE id = ".$deck_id." AND user_id = ".$logged_in['id'].";", [$_POST['deck_name'], $cards_as_json]);
    } else {
        $pdo->run("INSERT INTO decks (user_id, deck_name, commander, card_count, time_saved, public, time_used, cards) VALUES (?, ?, ?, ?, ?, ?, ?, ?);", [$logged_in['id'], $_POST['deck_name'], $_POST['commander'], $total_cards, TIMESTAMP, $_POST['public'], 0, $cards_as_json]);
        $deck_id = $pdo->lastInsertId();
    }

    header("Location: /account/deck?id=".$deck_id);
    die();
}


$title_tag = 'Deck Building | TheSpaceWar.com';
require(ROOT.'view/head.php');

$framed_cards = get_framed_cards( $logged_in['id'] );

?>

<?php require(ROOT.'view/deck-style.php'); ?>
<style>
    .card-selection .card {
        width:143px;
        margin-right: 30px;
        display:inline-table;
        position:relative;
        text-align:center;
        font-size: 31px;
        font-family: courier;
        font-weight: bold;
        margin-bottom: 30px;
    }
    .card-selection .card div {
        display:inline-block;
        padding: 0 10px 0 10px;
    }
    .card-selection .card a {
        color:#fff;
        text-decoration: none;
        background: none;
        transition: none;
    }
    .card-selection .card .card-page-link {
        align-items:center;
        background:rgba(0, 0, 0, 0.85);
        border:1px solid rgba(255, 255, 255, 0.75);
        border-radius:50%;
        box-sizing:border-box;
        display:flex;
        font-family:Verdana, sans-serif;
        font-size:16px;
        font-weight:bold;
        height:28px;
        justify-content:center;
        opacity:0;
        position:absolute;
        right:4px;
        top:29px;
        width:28px;
        z-index:2;
    }
    .card-selection .card:hover .card-page-link,
    .card-selection .card .card-page-link:focus {
        opacity:1;
    }
    .card-selection .card .card-page-link:hover,
    .card-selection .card .card-page-link:focus {
        background:#315c8c;
        color:#fff;
        outline:none;
    }
    .card-selection img {
        height:200px;
    }
    .card-selection .card:hover {
        transform:scale(2);
        transition: all 0.2s ease;
        background-color: #000;
        z-index:3;
    }
    .card-selection .card:hover div {
        width: 20px;
    }
    .bottom-bar {
        align-items: center;
        backdrop-filter: blur(14px);
        background:
            linear-gradient(135deg, rgba(25, 34, 52, 0.97), rgba(7, 11, 19, 0.97));
        border: 1px solid rgba(138, 180, 248, 0.42);
        border-radius: 14px;
        bottom: 18px;
        box-shadow:
            0 14px 40px rgba(0, 0, 0, 0.65),
            inset 0 1px 0 rgba(255, 255, 255, 0.08);
        box-sizing: border-box;
        color: #eef4ff;
        display: grid;
        gap: 7px 14px;
        grid-template-columns: minmax(170px, 1fr) auto;
        overflow: hidden;
        padding: 13px 15px 14px;
        position:fixed;
        right:18px;
        width: min(390px, calc(100vw - 36px));
        z-index: 1000;
    }
    .bottom-bar::before {
        background: linear-gradient(90deg, #628fca, #b9f2ff 55%, #628fca);
        content: "";
        height: 2px;
        left: 18px;
        opacity: 0.9;
        position: absolute;
        right: 18px;
        top: 0;
    }
    .deck-counter {
        min-width: 0;
    }
    .deck-counter-label {
        color: #aebbd0;
        display: block;
        font-size: 11px;
        font-weight: bold;
        letter-spacing: 0.12em;
        line-height: 1.2;
        margin-bottom: 2px;
        text-transform: uppercase;
    }
    .deck-counter-value {
        align-items: baseline;
        display: flex;
        gap: 7px;
        line-height: 1;
    }
    #deckCount {
        color: #ff7777;
        font-size: 28px;
        font-variant-numeric: tabular-nums;
        text-shadow: 0 0 14px rgba(255, 96, 96, 0.35);
    }
    .bottom-bar.is-size-valid #deckCount {
        color: #72e9aa;
        text-shadow: 0 0 14px rgba(75, 222, 145, 0.4);
    }
    .deck-requirement {
        color: #8f9cb0;
        font-size: 13px;
        white-space: nowrap;
    }
    .deck-progress {
        background: rgba(255, 255, 255, 0.09);
        border-radius: 999px;
        grid-column: 1 / -1;
        height: 4px;
        overflow: hidden;
    }
    .deck-progress-fill {
        background: linear-gradient(90deg, #d95c68, #ff8a7a);
        border-radius: inherit;
        display: block;
        height: 100%;
        transition: width 0.2s ease, background 0.2s ease;
        width: 0;
    }
    .bottom-bar.is-size-valid .deck-progress-fill {
        background: linear-gradient(90deg, #42bc82, #78edb1);
    }
    .deck-status {
        color: #b7c4d8;
        font-size: 12px;
        line-height: 1.25;
    }
    .bottom-bar.is-valid .deck-status {
        color: #72e9aa;
    }
    .bottom-bar #save-button {
        align-self: center;
        background: linear-gradient(180deg, #4e7eb6, #315b8c);
        border: 1px solid #8ab4f8;
        border-radius: 7px;
        box-shadow: 0 4px 14px rgba(35, 89, 145, 0.35);
        color: #fff;
        cursor: pointer;
        font-size: 15px;
        font-weight: bold;
        grid-column: 2;
        grid-row: 1;
        margin: 0;
        min-width: 112px;
        padding: 9px 14px;
        transition: transform 0.15s ease, filter 0.15s ease, opacity 0.15s ease;
    }
    .bottom-bar #save-button:hover:not(:disabled) {
        filter: brightness(1.15);
        transform: translateY(-1px);
    }
    .bottom-bar #save-button:focus-visible {
        outline: 2px solid #b9f2ff;
        outline-offset: 3px;
    }
    .bottom-bar #save-button:disabled {
        background: rgba(255, 255, 255, 0.07);
        border-color: rgba(255, 255, 255, 0.15);
        box-shadow: none;
        color: #778397;
        cursor: not-allowed;
        opacity: 1;
    }
    .card-selection {
        padding-bottom: 105px;
    }
    @media (max-width: 520px) {
        .bottom-bar {
            bottom: 10px;
            right: 10px;
            width: calc(100vw - 20px);
        }
        .bottom-bar #save-button {
            min-width: 102px;
        }
    }
    .selected-commander {
        padding:10px;
        border:3px dashed #b7c9ff;
    }
    .account-deck-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
    }
    .account-deck-row {
        align-items: center;
        display: grid;
        gap: 8px 16px;
        grid-template-columns: auto minmax(0, 1fr);
        min-height: 120px;
        margin-bottom: 20px;
        box-sizing: border-box;
        padding: 10px;
        border: 3px solid transparent;
        border-radius: 10px;
    }
    .account-deck-row img {
        height: 100px;
    }
    .account-deck-row h3 {
        margin: 0 0 5px;
        overflow-wrap: anywhere;
    }
    .account-deck-row p {
        margin: 0;
    }
    .account-deck-row form {
        grid-column: 2;
    }
    @media (min-width: 650px) {
        .account-deck-row {
            grid-template-columns: auto minmax(0, 1fr) auto;
        }
        .account-deck-row form {
            grid-column: 3;
        }
    }
    .account-deck-row.selected-play-deck {
        border-color: #8ab4f8;
        background: #111827;
        box-shadow: 0 0 18px rgba(138, 180, 248, 0.45);
    }
    .selected-play-deck-label {
        display: inline-block;
        margin-left: 10px;
        padding: 2px 8px;
        border: 1px solid #8ab4f8;
        border-radius: 4px;
        color: #8ab4f8;
        font-size: 13px;
        font-weight: bold;
    }
</style>

<?php

if ($edit_deck) {

    echo "<p>[ <a href='/account/deck'>← Back to your decks</a> ]</p>";

    echo "<h1>Your Deck</h1>";

    echo "<p style='text-align:right;'>";
    if (isset($row['public']) && $row['public'] == 1) {
        echo "<a href='/deck?id=".$deck_id."' target='_blank'>Public link to this deck</a> | ";
    }
    echo "<a href='#edit'>Edit</a> your deck or <a href='".generate_print_url($row['commander'], $cards)."' target='_blank'>print this deck</a>.</p>";

    display_deck($row, $cards_data, $cards);

    echo "<h1 id='edit'>Edit your deck</h1>";


} elseif (!isset($_GET['id']) && !isset($_GET['create'])) {

    echo "<h1>Your Decks</h1>";

    echo "<p><a href='/constructed'>Rules for Constructed Play</a>.</p>";

    echo "<p class='account-deck-actions'>
        <a href='/account/deck?create' class='big-button'>Create New Deck</a>
        <a href='https://play.thespacewar.com/' class='big-button'>Start to play</a>
    </p>";

    $selected_deck_id = selected_constructed_deck_id();
    $result = $pdo->run("SELECT * FROM decks WHERE user_id = ? ORDER BY time_saved DESC", [$logged_in['id']])->fetchAll();
    foreach($result as $row) {
        $is_selected_deck = ((int) $row['id'] === $selected_deck_id);
        $selected_deck_class = $is_selected_deck ? ' selected-play-deck' : '';
        $deck_name = htmlspecialchars($row['deck_name'], ENT_QUOTES);
        echo "<div class='account-deck-row".$selected_deck_class."'><img src='https://images.thespacewar.com/commander-".$row['commander'].".png' alt=''>";
        echo "<div><h3><a href='/account/deck?id=".$row['id']."'>".$deck_name."</a>";
        if ($is_selected_deck) {
            echo "<span class='selected-play-deck-label'>Selected to play</span>";
        }
        echo "</h3>";
        $visibility = $row['public'] == 1 ? '<span style="color:#6a6;">Public</span>' : '<span style="color:#a66;">Private</span>';
        echo "<p> ".$row['card_count']." cards, last edited: ".date('Y-m-d', $row['time_saved'])." | Visibility: ".$visibility."</p></div>";
        if (!$is_selected_deck) {
            echo "<form method='post' action='/account/deck'>";
            echo "<button type='submit' name='select_deck' value='".$row['id']."' aria-label='Select to play: ".$deck_name."'>Select to play</button>";
            echo "</form>";
        }
        echo "</div>";
    }

    require(ROOT.'view/footer.php');
    die();

} else {

    echo "<p>[ <a href='/account/deck'>← Back to your decks</a> ]</p>";

    echo "<h1>Create New Deck</h1>";

}


?>

<p>This is for playing in the constructed play format (coming soon online).</p>

<ul>
    <li>Maximum of 3 copies of each card, or 4 with commander Keve Bakins, except Drone which you can have 10 copies of.</li>
    <li>Select any commander for your deck.</li>
    <li>Deck size must be between 50 and 70 cards.</li>
    <li>The dots above the cards indicates if you have copies with Silver, Gold or Diamond frame. See more <a href="/account/your-cards">on this page</a>.</li>
</ul>


<hr>

<script>

// Make anchor link to go higher up
// https://stackoverflow.com/a/17535094
window.addEventListener("hashchange", function () {
    window.scrollTo(window.scrollX, window.scrollY - 100);
});

var deckCount = <?=$total_cards ?? 0 ?>;

function cardCopyLimit(id) {
    if (id == 78) return 10; // Drone
    return document.getElementById('commander').value == 2 ? 4 : 3; // Keve Bakins
}

function applyCardCopyLimits() {
    var cardCounts = document.querySelectorAll("input[id^='cardcount-']");
    [].forEach.call(cardCounts, function(input) {
        var id = parseInt(input.id.replace('cardcount-', ''), 10);
        var cardCount = parseInt(input.value, 10);
        var limit = cardCopyLimit(id);

        if (cardCount > limit) {
            deckCount -= cardCount - limit;
            cardCount = limit;
            input.value = cardCount;
            document.getElementById('count-' + id).innerHTML = cardCount;
        }

        document.getElementById('add-' + id).style.display = cardCount >= limit ? 'none' : 'inline';
        document.getElementById('remove-' + id).style.display = cardCount === 0 ? 'none' : 'inline';
    });
    document.getElementById('deckCount').innerHTML = deckCount;
}

function updateDeckValidity() {
    var validDeckSize = deckCount > 49 && deckCount < 71;
    var commanderSelected = document.getElementById('commander').value > 0;
    var deckIsValid = validDeckSize && commanderSelected;
    var bottomBar = document.querySelector('.bottom-bar');
    var progressFill = document.getElementById('deck-progress-fill');
    var status = document.getElementById('deck-status');
    var saveButton = document.getElementById('save-button');

    bottomBar.classList.toggle('is-size-valid', validDeckSize);
    bottomBar.classList.toggle('is-valid', deckIsValid);
    progressFill.style.width = Math.min(100, Math.max(0, deckCount / 50 * 100)) + '%';
    saveButton.disabled = !deckIsValid;

    if (deckCount < 50) {
        status.textContent = 'Add ' + (50 - deckCount) + ' more card' + (deckCount === 49 ? '' : 's');
    } else if (deckCount > 70) {
        status.textContent = 'Remove ' + (deckCount - 70) + ' card' + (deckCount === 71 ? '' : 's');
    } else if (!commanderSelected) {
        status.textContent = 'Select a commander to continue';
    } else {
        status.textContent = 'Deck ready to save';
    }

    bottomBar.setAttribute('aria-label', 'Deck status: ' + deckCount + ' cards selected. ' + status.textContent + '.');
}

function addRemoveCard(id, action) {
    var cardCount = parseInt(document.getElementById('count-' + id).innerHTML, 10);
    if (action == 'add' && cardCount < cardCopyLimit(id)) {
        cardCount ++;
        deckCount ++;
        var x = document.getElementById('remove-' + id);
        x.style.display = "inline";
    }
    if (action == 'remove' && cardCount > 0) {
        cardCount --;
        deckCount --;
        var x = document.getElementById('add-' + id);
        x.style.display = "inline";
    }
    document.getElementById('count-' + id).innerHTML = cardCount;
    document.getElementById('cardcount-' + id).value = cardCount;
    document.getElementById('deckCount').innerHTML = deckCount;

    updateDeckValidity();
    if (cardCount >= cardCopyLimit(id)) {
        var x = document.getElementById('add-' + id);
        x.style.display = "none";
    }
    if (cardCount == 0) {
        var x = document.getElementById('remove-' + id);
        x.style.display = "none";
    }
    return true 
}

function chooseCommander(id) {
    // Remove all, https://stackoverflow.com/a/22270709
    var elems = document.querySelectorAll(".selected-commander");
    [].forEach.call(elems, function(el) {
        el.classList.remove("selected-commander");
    });

    var element = document.getElementById("commander-" + id);
    element.classList.add("selected-commander");

    document.getElementById('commander').value = id;
    applyCardCopyLimits();
    updateDeckValidity();

    return true 
}
</script>


<form method="post" action="<?= $form_action_url ?>">

<div class="bottom-bar" aria-label="Deck status">
    <div class="deck-counter">
        <span class="deck-counter-label">Cards selected</span>
        <div class="deck-counter-value">
            <strong id="deckCount"><?=$total_cards ?? 0 ?></strong>
            <span class="deck-requirement">of 50&ndash;70 required</span>
        </div>
    </div>
    <input type="submit" name="submit" id="save-button" disabled value="Save deck">
    <div class="deck-progress" aria-hidden="true">
        <span class="deck-progress-fill" id="deck-progress-fill"></span>
    </div>
    <span class="deck-status" id="deck-status" aria-live="polite">Checking deck&hellip;</span>
</div>

<div class="form-panel">
    <div class="form-field">
        <label for="deck-name">Deck name</label>
        <input id="deck-name" type="text" name="deck_name" required maxlength="25" value="<?=htmlspecialchars($row['deck_name'] ?? '', ENT_QUOTES)?>" aria-describedby="deck-name-hint">
        <span class="form-hint" id="deck-name-hint">Up to 25 characters.</span>
    </div>
    <label class="form-check">
        <input type="checkbox" name="public" value="1" <?= (isset($row['public']) && $row['public'] == 1) ? 'checked' : '' ?>>
        Make this deck public
    </label>
</div>

<div class="card-selection">

    <h2>Select 1 commander</h2>
    <?php
    foreach ($commander_data as $commander_slug => $commander) {
        echo "<div class='card commander-card'>";
        $frame_id = $commander['id']+10000;
        echo '<div class="frames-data">';
        if ( isset( $framed_cards[$frame_id][1] ) ) {
            echo '<span style="color:#C0C0C0" title="You have '.$framed_cards[$frame_id][1].' in Silver frame">';
            for ($i=0; $i < $framed_cards[$frame_id][1]; $i++) { 
                echo '•';
            }
            echo '</span>';
        }
        if ( isset( $framed_cards[$frame_id][2] ) ) {
            echo '<span style="color:#FFD700" title="You have '.$framed_cards[$frame_id][2].' in Gold frame">';
            for ($i=0; $i < $framed_cards[$frame_id][2]; $i++) { 
                echo '•';
            }
            echo '</span>';
        }
        if ( isset( $framed_cards[$frame_id][3] ) ) {
            echo '<span style="color:#b9f2ff" title="You have '.$framed_cards[$frame_id][3].' in Diamond frame">';
            for ($i=0; $i < $framed_cards[$frame_id][3]; $i++) { 
                echo '•';
            }
            echo '</span>';
        }
        echo '&nbsp;</div>';
        echo "<a href='javascript:void(0)' onclick='javascript:chooseCommander(".$commander['id'].")'><img id='commander-".$commander['id']."' src='https://images.thespacewar.com/commander-".$commander['id'].".png'></a>";
        echo "<a class='card-page-link' href='/commanders/".$commander_slug."' target='_blank' rel='noopener' title='Open ".htmlspecialchars($commander['name'], ENT_QUOTES)." card page' aria-label='Open ".htmlspecialchars($commander['name'], ENT_QUOTES)." card page in a new tab'>i</a>";
        echo "</div>";
    }
    ?>

    <input type='hidden' value='<?=$row['commander'] ?? 0 ?>' name='commander' id='commander'>

    <h2>Spaceship Cards</h2>
    <?php show_cards_by_type($cards_data, $cards, 'Spaceship') ?>

    <h2>Event Cards</h2>
    <?php show_cards_by_type($cards_data, $cards, 'Event') ?>

    <h2>Duration Cards</h2>
    <?php show_cards_by_type($cards_data, $cards, 'Duration') ?>

    <h2>Missile Cards</h2>
    <?php show_cards_by_type($cards_data, $cards, 'Missile') ?>

    <h2>Defense Cards</h2>
    <?php show_cards_by_type($cards_data, $cards, 'Defense') ?>


</div>

</form>

<script>
    updateDeckValidity();
</script>


<?php if ($edit_deck) { ?>

    <script>

    var element = document.getElementById("commander-<?= $row['commander']?>");
    element.classList.add("selected-commander");

    <?php foreach ($cards as $card_id => $card_count) {
        if ($card_count >= card_copy_limit((int) $card_id, (int) $row['commander'])) {
            echo "var x = document.getElementById('add-' + ".$card_id.");";
            echo "x.style.display = 'none';";
        }
        echo "var x = document.getElementById('remove-' + ".$card_id.");";  
        echo "x.style.display = 'inline';";
        } ?>
    </script>
    
    <div style="margin-top: 50px; text-align: center; border-top: 1px solid #333; padding-top: 30px;">
        <form method="post" action="<?= $form_action_url ?>" onsubmit="return confirm(<?= htmlspecialchars(json_encode('Are you sure you want to delete this deck ('.$row['deck_name'].')? This action cannot be undone.'), ENT_QUOTES) ?>);">
            <input type="submit" name="delete_deck" value="Delete this deck" class="form-danger">
        </form>
    </div>

<?php } ?>



