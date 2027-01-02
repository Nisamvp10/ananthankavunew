<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row"><p class="grow">Public committee profiles · <a href="<?=base_url()?>administration">View website ↗</a></p>
<?php if(admin_can('members','add')): ?><button data-profile>+ Add new administrator</button><?php endif ?></div>
<div class="grid"><?php foreach($rows as $member): ?>
<article><div class="row"><img class="portrait" src="<?=base_url().$e($member['photo'])?>" alt="">
<div class="grow"><strong><?=$e($member['name'])?></strong><div><?=$e($member['designation'])?></div><small><?=$member['published']?'Published':'Draft'?> · Order <?=(int)$member['position']?></small></div></div>
<p><?=$e($member['profile'])?></p><div class="row">
<?php if(admin_can('members','edit')): ?><button data-profile="<?=$e(json_encode($member))?>">Edit profile</button><?php endif ?>
<?php if(admin_can('members','delete')): ?><form action="<?=$url?>members/remove" method="post" onsubmit="return confirm('Delete this profile? The photo will stay in the library.')"><?=$csrf?><input type="hidden" name="id" value="<?=(int)$member['id']?>"><button class="pill">Delete</button></form><?php endif ?>
</div></article><?php endforeach ?></div>
<?php if(admin_can('members','edit')||admin_can('members','add')): ?>
<dialog class="editor" id="profile-editor"><div class="row"><h2 class="grow">Administrator</h2><button class="pill" aria-label="Close" data-close>×</button></div>
<form method="post" action="<?=$url?>members/save" enctype="multipart/form-data"><?=$csrf?><input type="hidden" name="id" value="0">
<div class="grid"><label>Name<input name="name" required maxlength="120"></label><label>Designation<input name="designation" required maxlength="120"></label></div>
<label>Profile<textarea name="profile" maxlength="3000" rows="3"></textarea></label>
<div class="row"><img class="portrait" hidden alt="Selected photo preview"><label class="grow">Upload a portrait<input name="portrait" type="file" accept="image/png,image/jpeg,image/webp"><small>PNG, JPG or WebP · Up to 2 MB · Maximum 2048 × 2048</small></label></div>
<p>Or choose from existing photos</p><div class="photo-grid">
<?php foreach($photos as $photo): ?><label><input type="radio" name="photo" value="<?=$e($photo)?>"><img loading="lazy" src="<?=base_url().$e($photo)?>" alt="<?=$e(basename($photo))?>"></label><?php endforeach ?>
</div><div class="grid"><label>Order<input name="position" type="number" value="50"></label><label><input name="published" type="checkbox" checked> Publish on website</label></div>
<button>Save profile</button></form></dialog>
<?php endif ?>
