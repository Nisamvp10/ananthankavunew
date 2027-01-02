<?php $title='Poojas & Offerings'; $malayalamTitle='പൂജകളും വഴിപാടുകളും'; include 'header.php'; ?>
<section>
<div class="eyebrow"><span class="temple-script" lang="ml">വഴിപാട് നിരക്കുകൾ</span></div>
<h2>Offering rates</h2>
<?php if(!empty($poojas)): ?>
<table class="prices"><thead><tr><th scope="col">Pooja</th><th scope="col">Price</th><th scope="col">Booking</th></tr></thead>
<tbody>
<?php foreach ($poojas as $item): ?>
<tr><td><?=htmlspecialchars($item->poojas_name,ENT_QUOTES,'UTF-8')?></td>
<td><?=htmlspecialchars($item->amount,ENT_QUOTES,'UTF-8')?></td>
<td><a class="outline" href="<?=$root?>booking?pooja=<?=rawurlencode($item->poojas_name)?>#book" aria-label="Book <?=htmlspecialchars($item->poojas_name,ENT_QUOTES,'UTF-8')?>">Book →</a></td></tr>
<?php endforeach ?>
</tbody></table>
<?php else: ?><p>Please <a href="<?=$root?>contactus">contact the temple</a> for the current offerings and prices.</p><?php endif ?>
</section>
<section id="traditions">
<h2>Main Poojas</h2>
<?php foreach ([
['Ayilyam Pooja','On the monthly Ayilyam day, Kerala Brahmins conduct the traditional Naga Pooja. The main worship and Noorum Paalum begin at 10 am, seeking the blessings of Nagaraja Ananthan and Naga Lakshmi Devi.'],
['Kala Sarppa Dosha Pariharam','This offering is guided by the birth chart (Kundali). In this tradition, the interpretation as a yoga or dosha depends on planets associated with Rahu and Ketu, the rulers of their houses, planetary aspects and the ascendant (Lagna). The tradition places particular emphasis on this yoga in charts for nations and world events.'],
['8 Uruli Noorum Paalum','This major offering honours Naga Lakshmi and the eight Ashta Nagas — Ananthan, Vasuki, Thakshakan, Karkkotakan, Pathman, Maha Pathman, Gulikan (Manni) and Shankha Pallan.']
] as $i=>[$name,$description]): ?>
<article class="rite"><img loading="lazy" src="<?=$root?>images/pooja<?=$i+1?>.jpg" alt="<?=$name?>">
<div><h3><?=$name?></h3><p><?=$description?></p><a class="outline" href="<?=$root?>booking?pooja=<?=rawurlencode($name)?>#book">Book now →</a></div></article>
<?php endforeach ?>
</section>
<?php include 'footer.php'; ?>
