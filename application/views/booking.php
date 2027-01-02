<?php $title='Book a Pooja'; $malayalamTitle='പൂജ ബുക്കിങ്'; include 'header.php'; ?>
<section class="columns booking" id="book">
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
<p><a href="tel:<?=$call?>"><?=$site['phone']?></a></p>
</aside>
<form class="panel" action="<?=$root?>ananthankavu/booking_detail" method="post" enctype="multipart/form-data">
<?php include 'notice.php'; ?>
<?php
$previous = (array)($this->session->flashdata('booking_retry') ?: []);
$escape = static function($value){return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');};
$old = static function($key) use ($previous,$escape){return $escape($previous[$key]??'');};
?>
<div class="booking-start">
<h3 lang="ml" class="temple-script">പൂജ തിരഞ്ഞെടുക്കുക</h3>
<label>Pooja *<select name="pooja" required data-selected="<?=$old('pooja')?>">
<option value="">Choose an offering</option>
<?php foreach ((array)$poojas as $offering): ?>
<option data-rate="<?=$escape(trim($offering->amount))?>" value="<?=$escape(trim($offering->poojas_name))?>"><?=$escape(trim($offering->poojas_name))?></option>
<?php endforeach ?>
<option value="__custom">Other · Enter a pooja name</option>
</select></label>
<label id="custom-offering" hidden>Pooja name *<input name="custom_pooja" maxlength="150"></label>
<output class="booking-rate" aria-live="polite"></output>
<label>Preferred date<input type="date" name="date" value="<?=$old('date')?>"></label>
</div>
<h3>Devotee details</h3>
<div class="fields">
<label>Name *<input name="name" autocomplete="name" value="<?=$old('name')?>" required></label>
<label>Email *<input type="email" name="email" autocomplete="email" value="<?=$old('email')?>" required></label>
<label>Age *<input name="age" inputmode="numeric" value="<?=$old('age')?>" required></label>
<label>Birth star *<input name="star" value="<?=$old('star')?>" required></label>
</div>
<label>Phone<input type="tel" name="phone" autocomplete="tel" value="<?=$old('phone')?>"></label>
<details class="booking-extra" <?=!empty($previous['country'])||!empty($previous['address'])||!empty($previous['message'])?'open':''?>>
<summary>Country, postal address &amp; message · Optional</summary>
<label>Country<select name="country" autocomplete="country-name" data-selected="<?=$old('country')?>"><?php include 'countries.php'; ?></select></label>
<label>Address with PIN code<textarea name="address" autocomplete="street-address" rows="2"><?=$old('address')?></textarea></label>
<label>Message<textarea name="message" rows="2"><?=$old('message')?></textarea></label>
</details>
<label>Payment receipt<input type="file" name="file" accept="image/jpeg,image/png,image/gif"></label>
<label for="captcha">Enter captcha *</label>
<div class="captcha"><?= $captcha_img ?><input id="captcha" name="captcha" required autocomplete="off" autocapitalize="off"></div>
<button class="gold" type="submit" name="book_now" value="Submit">Submit booking →</button>
</form>
</section>
<?php include 'footer.php'; ?>
