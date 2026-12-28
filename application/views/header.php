<?php
$home = !empty($isHome);
$root = base_url();
$lotus = '<svg viewBox="0 0 64 44" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path d="M32 39Q12 22 32 2Q52 22 32 39ZM32 39Q8 38 6 11Q17 12 23 19M32 39Q56 38 58 11Q47 12 41 19M32 39Q13 47 1 24L11 26M32 39Q51 47 63 24L53 26"/></svg>';
$calendar = '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 10h18M8 14h1m3 0h1m3 0h1M8 17h1m3 0h1"/></svg>';
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?=$root?>images/sarppakav.png">
<title><?=isset($title)?htmlspecialchars($title,ENT_QUOTES,'UTF-8').' · ':''?>Ananthankavu Nagalakshmi Temple · Kodungoor, Kerala</title>
<link rel="stylesheet" href="<?=$root?>css/temple.css">
<script defer src="<?=$root?>assets/temple.js"></script>
</head><body class="<?=$home?'home':'inner'?>">
<header><div class="wrap bar">
<a class="brand" href="<?=$root?>"><img src="<?=$root?>images/sarppakav.png" alt="Kerala Sarpakkavu Samrakshana Samithi logo">
<div><b>Kerala Sarpakkavu Samrakshana Samithi</b>
<strong>AnanthanKavu Naga Lakshmi Temple</strong>
<small>KTM - 421/2008 ( Only Naga Lakshmi Temple in kerala )</small></div></a>
<nav id="links">
<a href="<?=$root?>">Home</a><a href="<?=$root?>about">About</a>
<a href="<?=$root?>poojas">Poojas</a><a href="<?=$home?'':$root?>#gallery">Gallery</a>
<a href="<?=$root?>booking">Booking</a><a href="<?=$root?>administration">Administration</a><a href="<?=$root?>contactus">Contact</a>
</nav>
<a class="gold" href="<?=$root?>booking"><?=$calendar?> Book Pooja <span>→</span></a>
<button id="menu" aria-controls="links" aria-expanded="false" aria-label="Menu">☰</button>
</div></header>
<main>

<?php if(!$home): ?>
<div class="page-hero">
<?php include 'petals.php'; ?>
<div class="intro"><div class="temple-script" lang="ml"><?=$malayalamTitle?></div>
<h1><?=htmlspecialchars($title,ENT_QUOTES,'UTF-8')?></h1>
<div class="ornament"><img src="<?=$root?>images/lotus.webp" alt=""></div>
</div></div>
<div class="wrap content">
<?php endif ?>
