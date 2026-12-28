<section class="priests center">
<div class="ornament"><img src="<?=$root?>images/lotus.webp" alt=""></div>
<h2>Temple Priests</h2>
<div class="pair">
<?php foreach ([['nam1.jpg','Thanthiri Mukhyan','Bramasree Chennas Dineshan Namboothirippad'],['nam2.jpg','Melshanthi','Radhakrishnan Namboothiri']] as [$photo,$role,$name]): ?>
<article class="person"><img loading="lazy" src="<?=$root?>images/<?=$photo?>" alt="<?=$name?>">
<div><div class="eyebrow"><?=$role?></div><h3><?=$name?></h3></div></article>
<?php endforeach ?>
</div></section>
