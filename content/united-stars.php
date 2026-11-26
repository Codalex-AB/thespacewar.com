<?php
$title_tag = 'United Stars | TheSpaceWar.com';
require(ROOT.'view/head.php');

?>

<img style="margin:0px auto 15px auto;display:block;height:150px;width:150px;" src="https://images.thespacewar.com/factions/white/united-stars.png">

<h1>United Stars</h1>

<div class="cards">

<p>United Stars is the third deck for The Space War. It has been playtested around 100 times so far. A bit more advanced to play with some interesting new strategies.</p>

<p><em>The United Stars is an alliance formed by a group of advanced developed planets close to the Orion constellation. They have not been seen in this sector for at least 80 years and nobody thought that they would travel so far to join The Space War. They use powerful advanced technology including a deadly starship.</em></p>

<!--<p><em>United Stars are all advanced robots, some of them in humanoid form. It is not known exactly which life forms created the Artificial Intelligence that made it possible for them to self develop, if this life form still exist or if it might be humans that did some illegal experiement in a far distant past. (work in progress)</em></p>-->


<h2>Commanders</h2>

<?php
$commander_data = commanderData();
foreach ($commander_data as $commander_slug => $commander) {
    if ($commander['deck'] != 3) continue;
    echo "<a href='/commanders/".$commander_slug."'><img src='https://images.thespacewar.com/commander-".$commander['id'].".png'></a>";
}
?>


<?php
$faction_deck_id = 3;
require(ROOT.'view/faction-deck.php');
?>

<hr>

<p>Complete card list in table format can be found <a href='/card-list'>here</a>.</p>

</div>
