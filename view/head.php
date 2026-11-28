<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($title_tag) ?></title>
    <link rel="shortcut icon" type="image/x-icon" href="https://images.thespacewar.com/favicon.ico">
    <meta charset="utf-8">
    <?php if ($title_tag != '404 | TheSpaceWar.com') { // XSS protection ?>
      <link rel="canonical" href="https://thespacewar.com/<?=URL?>">
    <?php } ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
<style>

<?php // Start of Navigation https://cdpn.io/bokac/fullpage/EPEKeP ?>
.nav{-moz-box-sizing:border-box;-webkit-box-sizing:border-box;box-sizing:border-box;text-align:center;font-size:17px;text-transform:uppercase;margin:22px 0;}
.nav:after,.nav:before{content:"";display:table}
.nav:after{clear:both}
.link-effect a{color:#d6d6d6;padding:10px 14px;position:relative;overflow:hidden;display:inline-block;-moz-transition:ease-out .3s;-o-transition:ease-out .3s;-webkit-transition:ease-out .3s;transition:ease-out .3s;text-decoration:none;background: rgba(0, 0, 0, 0.8);border-radius: 10px;}
.link-effect a span::before{width:5px;height:5px;background:0 0;content:"";position:absolute;left:0;top:0;border-top:2px solid #fff;border-left:2px solid #fff;-moz-transition:.3s;-o-transition:.3s;-webkit-transition:.3s;transition:.3s;opacity:0}
.link-effect a span::after{width:5px;height:5px;background:0 0;content:"";position:absolute;right:0;bottom:0;border-right:2px solid #fff;border-bottom:2px solid #fff;-moz-transition:.3s;-o-transition:.3s;-webkit-transition:.3s;transition:.3s;opacity:0}
.link-effect a::before{width:5px;height:5px;background:0 0;content:"";position:absolute;right:0;top:0;border-right:2px solid #fff;border-top:2px solid #fff;-moz-transition:.3s;-o-transition:.3s;-webkit-transition:.3s;transition:.3s;opacity:0}
.link-effect a::after{width:5px;height:5px;background:0 0;content:"";position:absolute;left:0;bottom:0;border-left:2px solid #fff;border-bottom:2px solid #fff;-moz-transition:.3s;-o-transition:.3s;-webkit-transition:.3s;transition:.3s;opacity:0}.link-effect .active,.link-effect a:hover{color:#fff}
.link-effect .active::before,.link-effect a:hover::before{opacity:1;right:5px;top:5px}
.link-effect .active::after,.link-effect a:hover::after{opacity:1;left:5px;bottom:5px}
.link-effect .active span::before,.link-effect a:hover span::before{opacity:1;left:5px;top:5px}
.link-effect .active span::after,.link-effect a:hover span::after{opacity:1;right:5px;bottom:5px}
.link-effect a.active,.link-effect a:hover{text-decoration:none;background:0 0}
<?php // End of Navigation ?>

body {background-color: #000;color:#ddd;font-family:Verdana;font-size:17px;padding-top:30px;padding-bottom:50px;line-height: 25px; }
h1, .header h3 {text-align:center;text-transform:uppercase;letter-spacing:5px;margin-bottom:40px;}
h1 {text-shadow: 4px 4px #000;}
.header h3 {font-size:30px;margin:10px auto -15px auto;letter-spacing:6px;}
.header h4 {font-size:15px;text-align:center;font-weight:normal;text-transform:uppercase;}
.wrap {margin:auto;width:800px;max-width:90%;background-color:black;padding:50px 120px;background:rgba(0,0,0,.85);border-radius:5px;}
.cards img {height:305px;width:219px;margin-right:10px;margin-bottom:10px;image-rendering:-webkit-optimize-contrast}
.cards th {text-align:right;}
img.big, img.extra-big {width:358px;height:500px;border:1px solid #333;filter:contrast(95%);box-shadow:0 0 11px 5px #666;}
img.big {float:left;margin-right:40px;margin-bottom:40px;}
img.extra-big {margin:auto;display:block;margin-top:20px;}
blockquote {background-color: #171717c7;padding:15px;border-left:5px solid #555;}
blockquote:hover {border-left:5px solid #aaa;background-color: #333333c7;}
blockquote p {font-size:18px;line-height: 23px;font-family: courier;font-style: italic;}
blockquote cite {font-size:14px;text-align: right;margin-top:-15px;display: block;font-style: normal;}
a {color:#eef;}
li {margin-bottom:15px;}
h2 {margin-bottom:15px;margin-top:50px;text-shadow: 3px 3px #000;}
h3 {margin-bottom:5px;margin-top:15px;}
p {margin: 0 0 20px 0;}
code {background-color: #555;padding:3px 6px;}
a:hover {color:#68a;}
span.active {padding:5px 0;background-color:#555;}
ul ul, ul li, ol ol, ol ul {margin-left:-10px;}
li li {list-style: disclosure-closed;}

table {border-spacing:0;width:100%;border:8px solid #666;margin:40px auto;margin:40px auto;}
table tr { background: #000;}
table tr:nth-child(odd) { background: #1c1c1c;}
table td, table th {padding:9px 10px;}
table th {text-align:left;}
.cards table {width:50%;}

:where(input:not([type]), input[type="text"], input[type="search"], input[type="email"],
       input[type="password"], input[type="date"], input[type="number"], textarea, select) {
  box-sizing: border-box;
  width: min(100%, 24rem);
  min-height: 44px;
  padding: 9px 12px;
  border: 1px solid #647c9b;
  border-radius: 7px;
  background-color: #111b28;
  color: #f3f6fc;
  color-scheme: dark;
  font: inherit;
  font-size: max(1em, 16px);
  line-height: 1.35;
}
:where(input, textarea)::placeholder {color: #a9b9ce; opacity: 1;}
textarea {min-height: 7rem; resize: vertical;}
select {cursor: pointer;}
:where(input[type="checkbox"], input[type="radio"]) {
  width: 1.15rem;
  height: 1.15rem;
  margin: 0;
  accent-color: #85c4ff;
  cursor: pointer;
}
:where(input, select, textarea, button):focus-visible {
  outline: 2px solid #9cd2ff;
  outline-offset: 3px;
}
:where(button, input[type="submit"], input[type="button"]):not(.big-button) {
  box-sizing: border-box;
  min-height: 44px;
  max-width: 100%;
  padding: 9px 17px;
  border: 1px solid #75abdc;
  border-radius: 7px;
  background: linear-gradient(#285785, #1a3c60);
  color: #f5f9ff;
  font: 700 max(1em, 16px)/1.35 Verdana, sans-serif;
  cursor: pointer;
}
:where(button, input[type="submit"], input[type="button"]):not(.big-button):enabled:hover {
  background: #326498;
}
:where(input, select, textarea, button):disabled {cursor: not-allowed; opacity: .65;}

.form-panel {
  box-sizing: border-box;
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  gap: 18px;
  max-width: 32rem;
  margin: 0 auto 24px;
  padding: clamp(16px, 4vw, 28px);
  border: 1px solid #364d69;
  border-radius: 12px;
  background: linear-gradient(145deg, #182535, #101720);
  box-shadow: 0 12px 28px #0005;
  text-align: left;
}
.form-field {display: grid; gap: 6px; min-width: 0;}
.form-field > label {color: #e0eaf8; font-size: .9rem; font-weight: 700;}
.form-field > :where(input, select, textarea) {width: 100%;}
.form-hint, .form-links {color: #b8c9de; font-size: .875rem;}
.form-links {display: flex; flex-wrap: wrap; gap: 6px 18px;}
.form-check {display: flex; align-items: center; gap: 10px; font-size: .875rem; cursor: pointer;}
.form-check > input {flex: none;}
.form-check :is(.checked-icon, .unchecked-icon) {white-space: nowrap;}
.form-check .checked-icon,
.form-check > input:checked ~ .unchecked-icon {display: none;}
.form-check > input:checked ~ .checked-icon {display: inline;}
.form-inline {display: flex; flex-wrap: wrap; align-items: end; gap: 12px;}
.form-inline > :where(input[type="text"], .form-field) {flex: 1 1 11rem; min-width: 0;}
.form-inline > :where(button, input[type="submit"]) {flex: 1 0 auto;}
:is(button, input[type="submit"]).form-danger {border-color: #e58f95; background: #572933;}
:is(button, input[type="submit"]).form-danger:enabled:hover {background: #783744;}
.form-panel :is(.error, .good) {margin: 0;}
.print {display:none;}
hr {border:1px solid #2f4763}
.footer, .footer-cta {max-width:500px;margin:auto;text-align: center;}
.footer-cta {margin-top:80px;padding-top:30px;border-top:3px solid #2f4763;}
.footer {background-color: #00000087;padding:10px;margin-top:10px;border-radius:5px;}
.footer p {font-size: 14px;color:#ccc;line-height: 15px;margin:0;}

.commander .title {text-align:center;font-style:italic;margin-top:-25px;}
.commander .rules {font-size:19px;text-align:center;max-width:500px;margin:35px auto;}
.commander .lore {font-size:19px;font-style:italic;max-width:600px;margin:35px auto;}

.nobr {white-space: nowrap;}
.login {float:right;margin-bottom: 20px;}
.error, .good {max-width: 32rem; box-sizing: border-box; margin: 20px auto; padding: 10px 14px; border: 1px solid; border-radius: 7px;}
.error {border-color: #b9626a; background: #381c24; color: #ffc2c7;}
.good {border-color: #528a73; background: #163127; color: #b8f0d2;}

.big-checkmark {color:green;font-weight: bold;font-size: 180%;}

.big-button {
  --button-accent: #8ab4f8;
  appearance: none;
  box-sizing: border-box;
  display: block;
  width: fit-content;
  max-width: 100%;
  min-height: 44px;
  padding: 11px 22px;
  border: 1px solid #526c91;
  border-radius: 3px;
  background:
    linear-gradient(var(--button-accent), var(--button-accent)) left 4px top 4px / 8px 1px,
    linear-gradient(var(--button-accent), var(--button-accent)) left 4px top 4px / 1px 8px,
    linear-gradient(var(--button-accent), var(--button-accent)) right 4px bottom 4px / 8px 1px,
    linear-gradient(var(--button-accent), var(--button-accent)) right 4px bottom 4px / 1px 8px,
    linear-gradient(180deg, #1d2c42, #0b111c);
  background-repeat: no-repeat;
  box-shadow: inset 0 1px 0 rgba(185, 242, 255, .14);
  color: #eaf4ff;
  font: 700 16px/1.35 Verdana, sans-serif;
  letter-spacing: .08em;
  text-align: center;
  text-decoration: none;
  text-transform: uppercase;
  cursor: pointer;
  transition: border-color .15s ease, box-shadow .15s ease;
}
.big-button:hover:not(:disabled), .big-button:focus-visible {
  --button-accent: #b9f2ff;
  border-color: var(--button-accent);
  box-shadow: inset 0 0 14px rgba(138, 180, 248, .22), 0 0 12px rgba(138, 180, 248, .25);
  color: #fff;
}
.big-button:active:not(:disabled) {
  box-shadow: inset 0 2px 8px rgba(0, 0, 0, .7);
}
.big-button:focus-visible {
  outline: 2px solid #b9f2ff;
  outline-offset: 3px;
}

/* https://embedresponsively.com/ */
.embed-container { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; }
.embed-container iframe, .embed-container object, .embed-container embed { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }


@media (min-width: 1000px) { /* Desktop */
  .header {display:none;}
  h2 {margin:50px 0 24px -35px;letter-spacing:1px;border-left:5px solid #b7b7b769;border-top:5px solid #b7b7b769;padding: 9px 0 0 14px}
  .logo {background: url(https://images.thespacewar.com/logo.png) center top no-repeat;height:91px;}
  body {background: url(https://images.thespacewar.com/the-space-war.jpg) #000 center top no-repeat fixed;-webkit-background-size: cover; -moz-background-size: cover; -o-background-size: cover; background-size: cover;}
  .cards img:hover {transform:scale(1.5);box-shadow:0px 0px 63px 56px #000;transition: all 0.1s ease;filter:contrast(95%);}
  .nav {margin-top:20px;margin-bottom: 20px;}
  table {font-size: 18px;}
  .mobile-only {display:none;}
}
@media (min-width: 1900px) { /* Big Desktop, 1920x1080 */
  .cards img:hover {transform:scale(1.6);}
  /*img.big, img.extra-big {width:430px;height:600px;}*/ /* Original size */
  /*.cards table {width:40%;}*/
  /*body {color:#bbb;font-size:18px;line-height: 28px; }*/
}

img.big:hover, img.extra-big:hover {transform:none;box-shadow:0 0 11px 5px #666;transition:none;}

@media (max-width: 900px) { /* Mobile */
  h1 {letter-spacing:4px;font-size:28px;}
  .wrap{font-size:16px;padding:10px;}
  body {padding-top:5px;background:none;background-color: #000;}
  .cards img {width:150px;height:auto;}
  .cards img:hover {transform:none;box-shadow:none;transition:none;filter:none;}
  img.big, img.extra-big {max-width:90%;width:300px;height:auto;margin-left:auto;margin-right:auto;display:block;float:none;}
  .cards table {width:100%;}
  .sub-form {float:none;margin-top:00px}
  .nav {margin-top:-20px;margin-bottom: 20px;}
  table {font-size: 16px;}
  #home-image img {margin-right:20px;}
}

@media (max-width: 400px) { /* Small Mobile */
  .cards img {width:140px;}
  img.big, img.extra-big {width:90%;height:auto;float:none;margin-bottom:10px;}
}


<?php if(URL === '') { ?> 
.home-play {margin: 0 auto;}
.showcase-cards {
  isolation: isolate;
  margin-top: 8px;
  /* Leave room for the rotated corners above and below the cards. */
  padding-block: clamp(14px, 3vw, 24px);
}
.showcase-cards a:focus-visible {outline: 2px solid #9cd2ff; outline-offset: 3px;}

@media (width > 900px) {
  .showcase-cards {position: relative; height: 250px;}
  .showcase-cards a {display: block; position: absolute;}
  .showcase-cards img {height: 250px; transition: all .2s ease; image-rendering: -webkit-optimize-contrast;}
  .showcase-cards a:nth-child(1) {transform: translateX(-50%) rotate(-15deg); left: 25%; z-index: 1;}
  .showcase-cards a:nth-child(2) {transform: translateX(-50%) rotate(-10deg); left: 38%; z-index: 3;}
  .showcase-cards a:nth-child(3) {transform: translateX(-50%); left: 50%; z-index: 5;}
  .showcase-cards a:nth-child(4) {transform: translateX(-50%) rotate(15deg); left: 62%; z-index: 4;}
  .showcase-cards a:nth-child(5) {transform: translateX(-50%) rotate(10deg); left: 75%; z-index: 2;}
  .showcase-cards a:is(:hover, :focus-visible) {z-index: 6; transform: translateX(-50%);}
  .showcase-cards a:is(:hover, :focus-visible) img {height: 400px; box-shadow: 0 0 100px 72px #000; margin-top: -70px; filter: contrast(95%);}
}

@media (max-width: 900px) {
  .showcase-cards {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    justify-items: center;
  }
  .showcase-cards a {
    grid-area: 1 / 1;
    width: min(25%, 164px);
    translate: var(--card-offset, 0) 0;
    rotate: var(--card-angle, 0deg);
    transition: rotate .2s ease, scale .2s ease;
  }
  .showcase-cards img {display: block; width: 100%; aspect-ratio: 7 / 10; object-fit: contain;}
  .showcase-cards a:nth-child(1) {--card-offset: -122%; --card-angle: -15deg; z-index: 1;}
  .showcase-cards a:nth-child(2) {--card-offset: -62%; --card-angle: -8deg; z-index: 2;}
  .showcase-cards a:nth-child(3) {z-index: 3;}
  .showcase-cards a:nth-child(4) {--card-offset: 62%; --card-angle: 8deg; z-index: 2;}
  .showcase-cards a:nth-child(5) {--card-offset: 122%; --card-angle: 15deg; z-index: 1;}
  .showcase-cards a:is(:hover, :focus-visible) {z-index: 4; rotate: 0deg; scale: 1.06;}
}

.home-register {max-width: 24rem; margin: 8px auto 0;}
.home-register > input[type="text"] {flex-basis: 8rem;}
.home-register > input[type="submit"] {flex-grow: 0;}
<?php } ?>
<?php if(URL === 'rules') { ?>

.station-rows{display: grid;gap: 15px;background: rgba(0,0,0,.35);margin-bottom: 20px;}
.station-row{display: grid;grid-template-columns: 88px 1fr; gap: 25px;align-items: center;  padding: 14px 20px;  border-radius: 12px; border: 1px solid rgba(255,255,255,.10); background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.03)); position: relative; overflow: hidden;}
.station-row::before{ content:""; position:absolute; left:0; top:0; bottom:0; width: 4px; background: rgba(255,255,255,.25);}
.station-img{ width: 80px;height: auto;display:block; border-radius: 3px;box-shadow: 0 10px 18px rgba(0,0,0,.45);}
.station-text{line-height: 1.15;}
.station-kicker{ font-size: 12px;letter-spacing: .12em;text-transform: uppercase;opacity: .75;margin-bottom: 6px;}
.station-main{font-size: 20px;margin-bottom: 4px;}
.station-main strong{font-size: 26px; font-weight: 800;}
.station-sub{ font-size: 15px; opacity: .85;}

/* Mobile */
@media (max-width: 600px){
  .station-row{ grid-template-columns: 64px 1fr; padding: 10px 12px; }
  .station-img{ width: 56px; }
  .station-main{ font-size: 18px; }
  .station-main strong{ font-size: 24px; }
}
<?php } ?>


@media print { 
   body {background:none;color:#000;padding:0;margin:0;font-size:9pt;font-family:Verdana,serif;line-height:1.3;}
   .header, .print {display:block;}
   .print {margin-top:30px;}
   .no-print, .header h4 {display:none;}
   h1 {margin-top:5px;margin-bottom:10px;text-shadow:none;font-size:12pt;}
   h2 {margin-top:12px;margin-bottom:6px;text-shadow:none;font-size:11pt;border:none;padding:0;letter-spacing:0;}
   h3 {font-size:9pt;margin-top:6px;margin-bottom:2px;}
   p, li, td, th {font-size:9pt;line-height:1.3;}
   li {margin-bottom:12px}
   table {font-size:8pt;border:1px solid #999;}
   img {filter:contrast(100%);}
   .station-rows {gap:6px;margin-bottom:10px;}
   .station-row {grid-template-columns:42px 1fr;gap:10px;padding:6px 10px;}
   .station-img {width:38px;box-shadow:none;}
   .station-kicker {font-size:6pt;}
   .station-main {font-size:9pt;}
   .station-main strong {font-size:11pt;}
   .station-sub {font-size:6pt;}
}

</style>

</head>


<body>
<div class="header">
<h3>The Space War</h3>
<h4>Card Game</h4>
</div>


<div id='wrap' class="wrap">

<div class="logo"></div>

<section class="nav no-print">
  <nav class="link-effect">
    <a href="/" <?php if(URL == '') echo ' class="active" ' ?>><span>Home</span></a>
    <a href="/play" <?php if(URL == 'play') echo ' class="active" ' ?>><span>Play</span></a>
    <a href="/videos" <?php if(URL == 'videos') echo ' class="active" ' ?>><span>Videos</span></a>
    <a href="/cards/" <?php if(URL == 'cards/') echo ' class="active" ' ?>><span>The Cards</span></a>
    <a href="/rules" <?php if(URL == 'rules') echo ' class="active" ' ?>><span>How to play</span></a>
    <a href="/leaderboard" <?php if(URL == 'leaderboard') echo ' class="active" ' ?>><span>Leaderboard</span></a>
    <a href="/news" <?php if(URL == 'news') echo ' class="active" ' ?>><span>News</span></a>
  </nav>
</section>


<div class="login no-print">
  <?php if (substr(URL, 0, 8) == 'account/' && (!isset($logged_in) || $logged_in == [])) { ?>
    [ <a href="/register">Register an account</a> ]
  <?php } elseif (!isset($logged_in) || $logged_in == []) { ?>
    [ <a href="/account/">Login</a> ]
  <?php } elseif (URL == 'account/') { ?>

  <?php } elseif (substr(URL, 0, 8) == 'account/') { ?>
    [ <a href="/account/">← Back to Account</a> ]
  <?php } else { ?>
    <strong><?=$logged_in['username']?></strong> <img src="https://staticjw.com/redistats/images/flags/<?=$logged_in['country']?>.gif"> | <a href="/account/">Account</a>
  <?php } ?>

</div>


<div style="clear:both;"></div>

<?php if (URL != 'cards/' && strpos(URL, 'cards/', 0) === 0) { ?>
  <div class="cards" style="margin-top:-40px;">
    <p><a href="/card-list">← CARD LIST</a></p>
    <div style="text-align:center;margin-bottom:-10px;">- CARD -</div>  
<?php } ?>

<?php if (URL != 'commanders/' && strpos(URL, 'commanders/', 0) === 0) { ?>
  <div class="cards commander" style="margin-top:-40px;">
    <p><a href="/card-list">← CARD LIST</a></p>
    <div style="text-align:center;margin-bottom:-10px;">- COMMANDER CARD -</div>
<?php } ?>
