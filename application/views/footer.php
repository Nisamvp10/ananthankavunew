<?php if(!$home): ?>
<?php if($title!=='Book a Pooja'): ?>
<section class="cta"><h2><span class="temple-script" lang="ml">ഓൺലൈൻ പൂജ ബുക്കിങ്</span>Book a pooja</h2><a class="gold" href="<?=$root?>booking">Booking form →</a></section>
<?php endif ?>
</div><?php endif ?>
</main>
<footer><div class="wrap">
<div class="foot">
<div><img class="seal" src="<?=$root?>images/sarppakav.png" alt="Samithi logo"><h3>Kerala Sarpakkavu Samrakshana Samithi</h3>AnanthanKavu Naga Lakshmi Temple<br>Kodungoor, Vazhoor P.O.<br>Kottayam, Kerala 686504</div>
<div><h3>Temple</h3><a href="<?=$root?>about">About us</a><a href="<?=$root?>administration">Administration</a><a href="<?=$root?>poojas">Offerings &amp; prices</a><a href="<?=$root?>booking">Book a pooja</a></div>
<div><h3>Contact us</h3><a href="tel:+919847245103">+91 98472 45103</a><a href="mailto:drdileepkumarkp@gmail.com">drdileepkumarkp@gmail.com</a><a href="https://wa.me/919847245103">WhatsApp ↗</a><a href="https://www.facebook.com/Ananthankavu/">Facebook ↗</a></div>
</div>
<div class="foot-extra">
<div><h3>About Ananthankavu</h3><p>The sacred grove at Kodungoor is home to the idols of Nagalakshmi Devi and Nagaraja Ananthan. The temple opens on Ayilyam each month.</p>
<a href="<?=$root?>">ananthankavu.com</a>
<audio id="temple-audio" data-intro="<?=$root?>assets/shankha.wav" controls preload="none" aria-label="Temple audio" src="<?=$root?>uploads/bg_audio.mp4"></audio></div>
<iframe loading="lazy" title="Ananthankavu temple location" src="https://www.google.com/maps?q=Ananthankavu+Nagalakshmi+Temple+Kodungoor&amp;output=embed"></iframe>
</div>
<div class="copy">© <?=date('Y')?> Kerala Sarpakkavu Samrakshana Samithi · KTM - 421/2008 <a href="#">Back to top ↑</a></div>
</div></footer><div class="sound-dock" role="group" aria-label="Temple audio controls" hidden><button id="sound-toggle" type="button" hidden>
<svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M6 4v16l14-8z"/></svg>
<span>Play sound</span></button>
<button class="sound-mute" type="button" aria-label="Mute">
<svg viewBox="0 0 24 24" aria-hidden="true" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round"><path fill="currentColor" d="M3 9h4l5-4v14l-5-4H3z"/><path class="waves" d="M16 8q4 4 0 8m3-11q6 7 0 14"/><path class="cross" d="M16 9l6 6m0-6l-6 6"/></svg>
</button><input type="range" min="0" max="100" step="1" aria-label="Volume"></div>
<script defer src="<?=$root?>assets/temple-audio.js?v=3"></script>
</body></html>
