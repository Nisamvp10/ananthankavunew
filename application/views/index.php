<?php $isHome=true; include 'header.php'; ?>
<script defer src="<?=$root?>assets/cobra.js?v=2"></script>
<section class="hero">
<div class="grove" aria-hidden="true"><canvas width="440" height="570"></canvas></div>
<?php include 'petals.php'; ?>
<div class="intro">
<div class="eyebrow">Kodungoor · Kottayam, Kerala</div>
<h1><?=$site['title']?><em><?=$site['subtitle']?></em></h1>
<div class="ornament"><img src="<?=$root?>images/lotus.webp" alt=""></div>
<p lang="ml">അനന്തൻകാവ് നാഗലക്ഷ്മി ക്ഷേത്രം</p>
<a class="gold" href="#about">About the temple <span>→</span></a>
</div>
</section>
<div class="facts">
<a href="#visit"><?=$calendar?>Open on Ayilyam</a>
<a href="#poojas"><?=$lotus?>Poojas &amp; offerings</a>
<a href="#about"><span>ॐ</span>All faiths welcome</a>
</div>
<div class="wrap">
<?php include 'notices.php'; ?>
<?php if(!empty($features)): ?>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:20px;margin:36px 0">
<?php foreach($features as $feature): ?>
<article style="border:1px solid #b5995366;border-radius:20px;padding:26px;background:#102919;overflow-wrap:anywhere">
<img src="<?=$root?>images/lotus.webp" width="36" alt="">
<h3 style="font-size:1.6rem;color:#ffda88;margin:12px 0"><?=html_escape($feature->title)?></h3>
<p><?=nl2br(html_escape($feature->body))?></p>
<?php if(stripos($feature->link,'https://')===0): ?><a class="outline" href="<?=html_escape($feature->link)?>">Learn more →</a><?php endif ?>
</article>
<?php endforeach ?>
</div>
<?php endif ?>
<section id="about" class="split">
<img src="<?=$root?>images/temple0.webp" alt="Ananthankavu temple entrance illuminated at dusk">
<div><div class="eyebrow"><span lang="ml" class="temple-script">അനന്തൻകാവിൽ ആയില്യം</span></div>
<h2>Ayilyam at Ananthankavu</h2>
<p>Once a month, on Ayilyam, the gates of Ananthankavu open. Families gather in the grove at Kodungoor to offer prayers to Nagalakshmi Devi and Nagaraja Ananthan. Everyone is welcome.</p>
<p>The temple is known for Horoscope Dosha Pariharam. According to the Samithi, Ananthankavu is the only temple in India offering Gulikan (Maandi) Dosha Pariharam based on the devotee’s Jathakam (Kundali).</p>
<blockquote>“Welcome to Ananthankavu, feel the power of Naga Lakshmi Devi.”</blockquote>
<a class="outline" href="<?=$root?>about">About the grove <span>→</span></a></div>
</section>
<section id="poojas" class="center">
<div class="ornament"><img src="<?=$root?>images/lotus.webp" alt=""></div><h2>Poojas at the Kavu</h2>
<div class="cards">
<?php foreach ([
['Ayilyam Pooja','The main pooja begins at 10 am on Ayilyam.','pooja1.jpg'],
['Kala Sarppa Dosha Pariharam','The priest refers to the devotee’s birth chart (Jathakam) for this pooja.','pooja2.jpg'],
['8 Uruli Noorum Paalum','Noorum Paalum is offered in eight urulis to the Ashta Nagas and Nagalakshmi Devi.','pooja3.jpg']
] as [$name,$description,$photo]): ?>
<a class="card" href="<?=$root?>booking?pooja=<?=rawurlencode($name)?>#book"><img loading="lazy" src="<?=$root?>images/<?=$photo?>" alt=""><div><h3><?=$name?></h3><p><?=$description?></p><strong>Book now →</strong></div></a>
<?php endforeach ?>
</div><a class="outline" href="<?=$root?>poojas">All offerings &amp; prices <span>→</span></a>
</section>
<?php include 'priests.php'; ?>
<section class="visit"  id="visit"><div><div class="eyebrow">Darshan</div><h2>Visiting on Ayilyam</h2>
<p>The main pooja and Noorum Paalum begin at 10 am.<br>Before you travel, please call us to confirm the date.</p>
<a class="gold" href="tel:<?=$call?>"><?=$site['phone']?></a></div></section>
<section id="gallery" class="center"><div class="ornament"><img src="<?=$root?>images/lotus.webp" alt=""></div><h2>Ananthankavu in Pictures</h2>
<div class="photos">
<?php

$thumbnails=[
 '1603270791FB_IMG_1602862421345.jpg'=>'temple4.webp',
 '1625306571FB_IMG_1622472420681.jpg'=>'temple1.webp',
 '166530367520220922_053155.jpg'=>'temple2.webp',
 '172901829320240928_044458.jpg'=>'temple0.webp',
 '175431700120250729_054944.jpg'=>'temple3.webp'
];
$photos=[];
foreach(array_merge((array)($slider??[]),(array)($event??[])) as $item){
 if(empty($item->path)) continue;
 $file=basename($item->path);
 if(!is_file('uploads/'.$file)) continue;
 $path='uploads/'.rawurlencode($file);
 $photos[$path]=isset($thumbnails[$file])?'images/'.$thumbnails[$file]:$path;
}
if(empty($slider)){
 foreach($thumbnails as $thumb) $photos['images/'.$thumb]='images/'.$thumb;
}
foreach(['snakegod.jpg','Pooja4.jpg','pooja3.jpg'] as $file) $photos['images/'.$file]='images/'.$file;
$captions=[
 'images/temple0.webp'=>'The temple entrance at dusk',
 'images/temple1.webp'=>'The gateway at Kodungoor',
 'images/temple2.webp'=>'The illuminated courtyard entrance',
 'images/temple3.webp'=>'Offerings at the homam',
 'images/temple4.webp'=>'Ananthankavu after dark',
 'images/snakegod.jpg'=>'Offerings in the sacred grove',
 'images/Pooja4.jpg'=>'Pooja under the trees',
 'images/pooja3.jpg'=>'Flowers offered at the shrine',
 'uploads/1754317055IMG-20250731-WA0076_2_-removebg-preview.png'=>'A presentation at a Samithi gathering',
 'uploads/1779567434file_0000000084c8720bb920bd72b361cc6f.png'=>'The temple gateway lit up at night'
];
$i=0;
foreach($photos as $path=>$thumb): $i++; ?>
<a href="<?=$root.$path?>"><img loading="lazy" src="<?=$root.$thumb?>" alt="<?=$captions[$thumb]??("Ananthankavu · ".$i)?>"></a>
<?php endforeach ?>
</div>
<dialog aria-label="Temple gallery"><button aria-label="Close" data-close>×</button><img alt=""><div class="caption" aria-live="polite"></div><button aria-label="Previous photo" data-step="-1">←</button><button aria-label="Next photo" data-step="1">→</button></dialog>
</section>
<?php include 'temple_films.php'; ?>
<section class="cta"><h2>Book a pooja for Ayilyam</h2><a class="gold" href="<?=$root?>booking#book">Book now <span>→</span></a></section>
</div>
<?php include 'footer.php'; ?>
