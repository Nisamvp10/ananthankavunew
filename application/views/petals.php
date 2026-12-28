<div class="offering" aria-hidden="true">
<?php foreach (($home ? [3,13,22,40,54,65,90,97] : [4,58,32,70,93]) as $i=>$x): ?>
<i style="--x:<?=$x?>%;--delay:-<?=$i*3.7?>s;--duration:<?=14+$i%5?>s"></i>
<?php endforeach ?>
</div>
