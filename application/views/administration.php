<?php $title='Administration'; $malayalamTitle='ഭരണസമിതി'; include 'header.php'; ?>
<section class="center">
<div class="eyebrow" lang="ml">കേരള സർപ്പക്കാവ് സംരക്ഷണ സമിതി</div>
<h2>Kerala Sarpakkavu Samrakshana Samithi</h2>
<div class="members">
<?php foreach ([
 [3,'Dr Dileep Kumar KP','President'],
 [6,'Anilkumar Sivanandanam','Director Board Member'],
 [4,'Leela Kumari KN','Director Board Member'],
 [5,'Sajitha Kumari P V','Finance Secretary']
] as [$id,$name,$role]): ?>
<article><img src="<?=$root?>images/admin/<?=$id?>.jpg" alt="<?=$name?>">
<h3><?=$name?></h3><p><?=$role?></p></article>
<?php endforeach ?>
</div>
<p>Kerala Sarpakavu Samrekshana Samithi Trust · KTM - 421/2008</p>
</section>
<?php include 'footer.php'; ?>
