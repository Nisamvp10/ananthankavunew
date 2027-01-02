<?php $title='Administration'; $malayalamTitle='ഭരണസമിതി'; include 'header.php'; ?>
<section class="center">
<div class="eyebrow" lang="ml">കേരള സർപ്പക്കാവ് സംരക്ഷണ സമിതി</div>
<h2><?=$site['association']?></h2>
<div class="members">
<?php foreach ($members as $person): ?>
<article><img src="<?=$root.html_escape($person['photo'])?>" alt="<?=html_escape($person['name'])?>">
<h3><?=html_escape($person['name'])?></h3><p><?=html_escape($person['designation'])?></p>
<?php if($person['profile']!==''): ?><p style="overflow-wrap:anywhere"><?=nl2br(html_escape($person['profile']))?></p><?php endif ?></article>
<?php endforeach ?>
</div>
<p>Kerala Sarpakavu Samrekshana Samithi Trust · KTM - 421/2008</p>
</section>
<?php include 'footer.php'; ?>
