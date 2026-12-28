<?php $title='Book a Pooja'; $malayalamTitle='പൂജ ബുക്കിങ്'; include 'header.php'; ?>
<section class="columns booking">
<aside>
<div class="eyebrow"><span class="temple-script" lang="ml">കാണിക്കയും വഴിപാടുകളും</span></div>
<h2>Donations &amp; Offerings</h2>
<?php foreach ((array)$data as $bank): ?>
<dl class="panel">
<?php foreach (['name'=>'Name','account_number'=>'Account no','bank'=>'Bank','branch'=>'Branch','ifsc_code'=>'IFSC code'] as $key=>$label): ?>
<dt><?=$label?></dt><dd><?=htmlspecialchars($bank->$key,ENT_QUOTES,'UTF-8')?></dd>
<?php endforeach ?>
</dl>
<?php endforeach ?>
<p>The temple opens on Ayilyam each month. Please confirm your pooja date with the temple.</p>
<a class="outline" href="<?=$root?>poojas">Offerings &amp; prices →</a>
<p><a href="tel:+919847245103">+91 98472 45103</a></p>
</aside>
<form class="panel" action="<?=$root?>ananthankavu/booking_detail" method="post" enctype="multipart/form-data">
<?php include 'notice.php'; ?>
<h3>Devotee details</h3>
<div class="fields">
<label>Name *<input name="name" autocomplete="name" required></label>
<label>Email *<input type="email" name="email" autocomplete="email" required></label>
<label>Age *<input name="age" inputmode="numeric" required></label>
<label>Birth star *<input name="star" required></label>
<label>Phone<input type="tel" name="phone" autocomplete="tel"></label>
<label>Country<select name="country" autocomplete="country-name"><?php include 'countries.php'; ?></select></label>
</div>
<h3>Offering details</h3>
<label>Pooja<input name="pooja" list="offerings" placeholder="Select or enter a pooja"></label>
<datalist id="offerings"><?php foreach ((array)$poojas as $offering): ?><option value="<?=htmlspecialchars($offering->poojas_name,ENT_QUOTES,'UTF-8')?>"></option><?php endforeach ?></datalist>
<label>Pooja date<input type="date" name="date"></label>
<label>Payment receipt<input type="file" name="file" accept="image/jpeg,image/png,image/gif"></label>
<label>Address with PIN code<textarea name="address" autocomplete="street-address" rows="3"></textarea></label>
<label>Message<textarea name="message" rows="3"></textarea></label>
<label for="captcha">Enter captcha *</label>
<div class="captcha"><?= $captcha_img ?><input id="captcha" name="captcha" required autocomplete="off"></div>
<button class="gold" type="submit" name="book_now" value="Submit">Submit booking →</button>
</form>
</section>
<?php include 'footer.php'; ?>
