<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<form enctype="multipart/form-data" method="post" action="<?=$p?>settings"><?=$csrf?>
<?php if($error): ?><article role="alert"><?= $e($error) ?></article><?php endif ?>
<article class="row"><img width="76" height="76" style="object-fit:contain" src="<?=base_url().$e($values['logo'])?>" alt="Current temple logo">
<?php if($superAdmin): ?><label class="grow">Upload temple logo<input type="file" name="logo" accept="image/png,image/jpeg,image/webp"><small>PNG, JPEG or WebP · 2 MB maximum · Used on the website and admin sidebar</small></label>
<?php else: ?><span>Only the Super Admin can change the logo.</span><?php endif ?></article>
<fieldset style="border:0;padding:0;min-width:0" <?=admin_can('settings','edit')?'':'disabled'?>>
<article><h2>Site identity</h2><div class="grid">
<?php foreach(['title'=>'Temple name','subtitle'=>'Temple subtitle','association'=>'Organisation','location'=>'Location in browser title'] as $field=>$label): ?>
<label><?=$label?><input required maxlength="120" name="<?=$field?>" value="<?=$e($values[$field])?>"></label>
<?php endforeach ?></div></article>
<article><h2>Public contact details</h2><div class="grid">
<label>Contact number<input type="tel" name="phone" maxlength="30" required value="<?=$e($values['phone'])?>"></label>
<label>WhatsApp with country code (optional)<input type="tel" name="whatsapp" maxlength="30" value="<?=$e($values['whatsapp'])?>"></label>
<label>Email address<input type="email" name="email" maxlength="200" required value="<?=$e($values['email'])?>"><small>Displayed publicly. Booking notifications keep their current recipient.</small></label>
<label>Postal address<textarea name="address" maxlength="500" required><?=$e($values['address'])?></textarea></label>
</div></article>
<article><h2>Social media</h2><p>Enter full HTTPS links. Leave a field empty to hide that link.</p><div class="grid">
<?php foreach(Site_settings::NETWORKS as $field=>$label): ?>
<label><?=$label?><input type="url" name="<?=$field?>" maxlength="500" placeholder="https://" value="<?=$e($values[$field])?>"></label>
<?php endforeach ?></div></article>
<?php if(admin_can('settings','edit')): ?><button>Save settings</button><?php endif ?></fieldset></form>
