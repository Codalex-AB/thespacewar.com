<?php
$title_tag = 'Full Card List | TheSpaceWar.com';
require(ROOT.'view/head.php');

$selected_deck = $_GET['deck'] ?? null;
$cards = getCardData();
if ($selected_deck !== null) {
    $cards = array_filter($cards, static function (array $card) use ($selected_deck) : bool {
        return $card['deck_id'] == $selected_deck;
    });
}

$card_groups = [
    'Commanders' => [],
    'Spaceship' => [],
    'Event' => [],
    'Duration' => [],
    'Missile' => [],
    'Defense' => [],
];
foreach (commanderData() as $slug => $commander) {
    if ($selected_deck !== null && $commander['deck'] != $selected_deck) continue;

    $card_groups['Commanders'][] = [
        'name' => $commander['name'],
        'url' => '/commanders/'.$slug,
        'image' => 'commander-'.$commander['id'].'.png',
    ];
}
foreach ($cards as $card) {
    $card_groups[$card['type']][] = [
        'name' => $card['name'],
        'url' => '/cards/'.$card['slug'],
        'image' => 'card-'.$card['id'].'.jpg',
    ];
}

$table_head = '<tr><th>Deck</th><th>Copies</th><th>Image</th><th>Name</th><th>Cost</th><th>Type</th><th>Attack</th><th>Defense</th><th>Text</th></tr>';
?>

<script src="//code.jquery.com/jquery-1.11.3.min.js"></script>
<script src="//cdn.datatables.net/1.10.10/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="//cdn.datatables.net/1.10.7/css/jquery.dataTables.min.css">


<script>$(document).ready( function () {$('#result_table').DataTable({"order": [ 0, 'asc' ],"pageLength": 10,"lengthChange": true,"searching": true, "lengthMenu": [ 8, 10, 50, 500],"paging": true,"info": false});} );</script>



<style>
    #wrap {width:1480px;box-sizing:border-box;}
    .card-gallery {display:flex;flex-wrap:wrap;gap:10px;}
    .card-gallery a {position:relative;display:block;width:110px;}
    .card-gallery img {display:block;width:100%;height:auto;pointer-events:none;}
    .card-gallery a:focus-visible {z-index:1;outline:none;}
    .card-gallery a:focus-visible img {outline:2px solid #fff;outline-offset:3px;}
    @media (min-width: 601px) {
        .card-gallery a:focus-visible img {transform:scale(2.5);box-shadow:0 0 22px 8px #000;}
    }
    @media (min-width: 601px) and (hover: hover) {
        .card-gallery a:hover {z-index:2;}
        .card-gallery a:hover img {transform:scale(2.5);box-shadow:0 0 22px 8px #000;}
    }
    @media (min-width: 601px) and (max-width: 900px) {
        .card-gallery {padding-inline:55px;}
        .card-gallery a {width:95px;}
    }
    @media (max-width: 600px) {
        .card-gallery a {width:75px;}
    }
    .card-table {overflow-x:auto;}
    #result_table {min-width:760px;}
    table {margin: auto;width:100% !important;}
    table tr {background-color: black !important;}
    table tr:nth-child(odd) { background: #1c1c1c !important;}
    td {padding:10px;text-align: center;font-size:16px}
    input, textarea, select {padding: 3px;margin-bottom: 15px;width: 180px;}
    select {width: 50px;}
    .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_paginate {color:white !important;}
    .dataTables_wrapper .dataTables_paginate .paginate_button {color:white !important}
</style>
<h1>Card List</h1>

<p><a href="#card-table">Jump to the searchable table</a> · <a href="/popular-cards">Popular Cards</a></p>

<p>Display cards from deck: 
    <?=($selected_deck == 1 ? '<span class="active">The Terrans</span>' : "<a href='/card-list?deck=1'>The Terrans</a>") ?>,
    <?=($selected_deck == 2 ? '<span class="active">The Swarm</span>' : "<a href='/card-list?deck=2'>The Swarm</a>") ?>,
    <?=($selected_deck == 3 ? '<span class="active">United Stars</span>' : "<a href='/card-list?deck=3'>United Stars</a>") ?>,
    <?=($selected_deck === null ? '<span class="active">All cards</span>' : "<a href='/card-list'>All cards</a>") ?></p>

<?php foreach ($card_groups as $type => $group) { ?>
    <?php if (!$group) continue; ?>
    <h2><?=htmlspecialchars($type === 'Commanders' ? $type : $type.' Cards')?></h2>
    <div class="card-gallery">
        <?php foreach ($group as $card) { ?>
            <a href="<?=htmlspecialchars($card['url'])?>">
                <img src="https://images.thespacewar.com/<?=htmlspecialchars($card['image'])?>" alt="<?=htmlspecialchars($card['name'])?>" width="219" height="305" loading="lazy">
            </a>
        <?php } ?>
    </div>
<?php } ?>

<h2 id="card-table">Searchable Card Table</h2>
<div class="card-table" tabindex="0" aria-labelledby="card-table" role="region">

<table id="result_table">

<thead><?=$table_head?></thead>

<?php
$count_cards['The Terrans'] = 0;
$count_cards['The Swarm'] = 0;
$count_cards['United Stars'] = 0;

foreach ($cards as $value) {
    if (in_array($value['type'], ['Event', 'Duration'])) {
        $value['attack'] = '';
        $value['defense'] = '';
    }
    echo "<tr><td>".$value['deck_name']."</td><td>".$value['copies']."</td><td>";
    echo "<a href='/cards/".htmlspecialchars($value['slug'])."'><img src='https://images.thespacewar.com/card-".$value['id'].".jpg' alt='".htmlspecialchars($value['name'], ENT_QUOTES)."' width='57' height='80' loading='lazy'></a>";

    if ($value['cost'] == 'X') {
        $data_order['cost'] = 100;
    } else {
        $data_order['cost'] = $value['cost'];
    }
    if ($value['attack'] == 'X') {
        $data_order['attack'] = 100;
    } else {
        $data_order['attack'] = $value['attack'];
    }
    if ($value['defense'] == 'X') {
        $data_order['defense'] = 100;
    } else {
        $data_order['defense'] = $value['defense'];
    }
    echo "</td><td>".$value['name']."</td><td data-order='".$data_order['cost']."'>".$value['cost']."</td><td>".$value['type']."</td><td data-order='".$data_order['attack']."'>".$value['attack']."</td><td data-order='".$data_order['defense']."'>".$value['defense']."</td><td style='font-size:15px'>".$value['text']."</td></tr>";
    $count_cards[$value['deck_name']] += $value['copies'];
}


?>

<tfoot><?=$table_head?></tfoot>

</table>
</div>

<hr>

<p>Control counting of deck sizes: The Terrans = <?=$count_cards['The Terrans']?>, The Swarm = <?=$count_cards['The Swarm']?>, United Stars = <?=$count_cards['United Stars']?>.</p>
