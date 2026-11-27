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

$stat_sort_value = static function (string $value) : string {
    return $value === 'X' ? '100' : $value;
};
uasort($cards, static function (array $first_card, array $second_card) use ($stat_sort_value) : int {
    return (int) $stat_sort_value((string) $second_card['cost']) <=> (int) $stat_sort_value((string) $first_card['cost'])
        ?: $first_card['deck_id'] <=> $second_card['deck_id'];
});

$card_groups = [
    'Commanders' => [],
    'Spaceship' => [],
    'Event' => [],
    'Duration' => [],
    'Missile' => [],
    'Defense' => [],
];
$commanders = commanderData();
uasort($commanders, static function (array $first_commander, array $second_commander) : int {
    return $first_commander['deck'] <=> $second_commander['deck'];
});
foreach ($commanders as $slug => $commander) {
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
?>

<script src="//code.jquery.com/jquery-1.11.3.min.js"></script>
<script src="//cdn.datatables.net/1.10.10/js/jquery.dataTables.min.js"></script>
<script>
    $(function () {
        $('#result_table').DataTable({
            dom: '<"card-table-controls"fl>tp',
            order: [[5, 'desc'], [2, 'asc']],
            columnDefs: [{targets: 0, orderable: false}],
            autoWidth: false,
            pageLength: 10,
            lengthMenu: [8, 10, 50, 500],
            language: {
                search: 'Search cards',
                lengthMenu: 'Show _MENU_ cards',
                zeroRecords: 'No cards match your search.',
                emptyTable: 'No cards in this deck.'
            }
        });
    });
</script>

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

    .card-table {container-type:inline-size;}
    .card-table-controls, #result_table_paginate, #result_table_paginate span {
        display:flex;flex-wrap:wrap;align-items:center;gap:8px;
    }
    .card-table-controls {justify-content:space-between;gap:10px 20px;margin-bottom:14px;font-size:14px;}
    .card-table-controls label {display:flex;flex-wrap:wrap;align-items:center;gap:8px;}
    .card-table-controls input, .card-table-controls select {
        box-sizing:border-box;width:auto;max-width:100%;margin:0;padding:7px 9px;
        font:inherit;color:#eef;background:#171f2b;border:1px solid #52647d;border-radius:5px;
    }
    .card-table-controls input {width:190px;}
    #result_table {
        table-layout:fixed;width:100%;margin:0;border:1px solid #3c506b;border-radius:8px;
        font-size:14px;line-height:1.45;overflow-wrap:anywhere;
    }
    #result_table th, #result_table td {padding:10px 7px;vertical-align:middle;text-align:left;}
    #result_table thead th {background:#203047;color:#f3f6ff;font-size:12px;}
    #result_table thead th:first-child {border-top-left-radius:7px;}
    #result_table thead th:last-child {border-top-right-radius:7px;}
    #result_table th.sorting, #result_table th.sorting_asc, #result_table th.sorting_desc {cursor:pointer;}
    #result_table th::after {display:block;line-height:1;}
    #result_table th.sorting::after {content:'↕';color:#a1b4cc;}
    #result_table th.sorting_asc::after {content:'↑';color:#a9d7ff;}
    #result_table th.sorting_desc::after {content:'↓';color:#a9d7ff;}
    #result_table tbody tr {background:#111822;}
    #result_table tbody tr:nth-child(even) {background:#17212e;}
    #result_table tbody tr:hover, #result_table tbody tr:focus-within {background:#1d2b3d;}
    #result_table tbody td {border-top:1px solid #2b394e;}
    #result_table .card-name {font-weight:bold;color:#f2f5fc;}
    #result_table .card-deck, #result_table .card-type {color:#b8c8dd;}
    #result_table .card-stat {text-align:center;font-variant-numeric:tabular-nums;}
    #result_table .card-rules {color:#e0e8f3;}
    #result_table .card-stat-label, .card-table-sort-label {display:none;}
    #result_table .dataTables_empty {text-align:center;padding:18px;}
    .card-table-image {position:relative;display:block;width:fit-content;max-width:100%;}
    .card-table-image img {
        display:block;max-width:100%;height:auto;border-radius:4px;pointer-events:none;
        transform-origin:left center;
    }
    .card-table-image:focus-visible {z-index:1;}
    .card-table-image:focus-visible img {transform:scale(4);box-shadow:0 0 18px 7px #000;outline:2px solid #b8dbff;}
    @media (hover: hover) {
        .card-table-image:hover {z-index:2;}
        .card-table-image:hover img {transform:scale(4);box-shadow:0 0 18px 7px #000;}
    }
    #result_table_paginate {justify-content:flex-end;margin-top:14px;}
    #result_table_paginate .paginate_button {
        padding:4px 8px;border:1px solid #3c506b;border-radius:5px;color:#e0e8f3;
        background:#171f2b;font-size:13px;cursor:pointer;
    }
    #result_table_paginate .paginate_button:hover, #result_table_paginate .current {background:#294568;}
    #result_table_paginate .disabled {opacity:.55;cursor:default;}

    @container (width > 780px) {
        #result_table thead th:first-child {width:60px;}
        #result_table thead th:nth-child(2) {width:13%;}
        #result_table thead th:nth-child(3) {width:12%;}
        #result_table thead th:nth-child(4) {width:10%;}
        #result_table thead th:nth-child(n+5):nth-child(-n+8) {width:6%;text-align:center;}
    }
    @container (max-width: 780px) {
        #result_table, #result_table thead, #result_table tbody {display:block;border:0;}
        .card-table-sort-label {display:block;margin-bottom:6px;color:#b8c8dd;font-size:13px;text-align:left;}
        #result_table thead tr {display:flex;flex-wrap:wrap;gap:5px;background:none;margin-bottom:10px;}
        #result_table thead th:nth-child(n) {padding:4px 7px;border-radius:4px;white-space:nowrap;}
        #result_table thead th:first-child {display:none;}
        #result_table th::after {display:inline;margin-left:4px;}
        #result_table tbody {display:grid;gap:8px;}
        #result_table tbody tr {
            display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:4px 8px;
            padding:10px 12px;border:1px solid #3c506b;border-radius:7px;
        }
        #result_table tbody td {padding:0;border:0;}
        #result_table .card-image {grid-area:1 / 1 / span 3;}
        #result_table .card-name {grid-area:1 / 2 / auto / -1;font-size:16px;}
        #result_table .card-deck {grid-area:2 / 2 / auto / -1;}
        #result_table .card-type {grid-area:3 / 2 / auto / -1;}
        #result_table .card-stat {padding:6px 0;background:#0d141e;border-radius:4px;}
        #result_table .card-stat-label {display:block;color:#b8c8dd;font-size:11px;}
        #result_table .card-rules, #result_table .dataTables_empty {grid-column:1 / -1;}
        #result_table .card-rules:not(:empty) {padding-top:5px;}
    }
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
<div class="card-table">
    <table id="result_table" role="table" aria-labelledby="card-table">
        <caption class="card-table-sort-label">Sort by</caption>
        <thead role="rowgroup">
            <tr role="row">
                <?php foreach (['Image', 'Name', 'Deck', 'Type', 'Copies', 'Cost', 'Attack', 'Defense', 'Rules'] as $heading) { ?>
                    <th scope="col" role="columnheader"><?=$heading?></th>
                <?php } ?>
            </tr>
        </thead>
        <tbody role="rowgroup">
            <?php
            $count_cards = ['The Terrans' => 0, 'The Swarm' => 0, 'United Stars' => 0];
            foreach ($cards as $card) {
                if (in_array($card['type'], ['Event', 'Duration'])) {
                    $card['attack'] = $card['defense'] = '';
                }
                $count_cards[$card['deck_name']] += $card['copies'];
            ?>
                <tr role="row">
                    <td class="card-image" role="cell">
                        <a class="card-table-image" href="/cards/<?=htmlspecialchars($card['slug'])?>">
                            <img src="https://images.thespacewar.com/card-<?=$card['id']?>.jpg" alt="<?=htmlspecialchars($card['name'])?>" width="57" height="80" loading="lazy">
                        </a>
                    </td>
                    <td class="card-name" role="cell"><?=htmlspecialchars($card['name'])?></td>
                    <td class="card-deck" role="cell" data-order="<?=(int) $card['deck_id']?>"><?=htmlspecialchars($card['deck_name'])?></td>
                    <td class="card-type" role="cell"><?=htmlspecialchars($card['type'])?></td>
                    <?php foreach (['copies' => 'Copies', 'cost' => 'Cost', 'attack' => 'Attack', 'defense' => 'Defense'] as $key => $label) {
                        $value = (string) $card[$key];
                    ?>
                        <td class="card-stat" role="cell" data-order="<?=htmlspecialchars($stat_sort_value($value))?>" data-search="<?=htmlspecialchars($value)?>">
                            <span class="card-stat-label"><?=$label?></span><?=htmlspecialchars($value === '' ? '—' : $value)?>
                        </td>
                    <?php } ?>
                    <td class="card-rules" role="cell"><?=$card['text']?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<hr>

<p>Control counting of deck sizes: The Terrans = <?=$count_cards['The Terrans']?>, The Swarm = <?=$count_cards['The Swarm']?>, United Stars = <?=$count_cards['United Stars']?>.</p>
