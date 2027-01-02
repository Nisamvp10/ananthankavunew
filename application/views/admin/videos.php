<?php
include 'inc_header/header.php';
include 'inc_header/inc_side.php';
$esc=static function($s){return htmlspecialchars($s,ENT_QUOTES,'UTF-8');};
?>
<div class="content-wrapper">
<h1>Temple videos</h1>
<section class="content">
<?php if($message=$this->session->flashdata('film_message')): ?>
<div class="alert alert-info" role="status"><?=$esc($message)?></div>
<?php endif ?>
<?php if(admin_can('videos','add')): ?><div class="box box-success"><div class="box-body">
<form method="post" action="<?=base_url()?>admin/videos/import">
<input type="hidden" name="film_token" value="<?=$token?>">
<button class="btn btn-primary" <?=$connected?'':'disabled'?>>Import Facebook videos</button>
<p><?=$connected?'Checks the 25 most recent Page posts. Imported videos start as drafts.':'Page access is not configured. Add a public video using its full Facebook link below.'?></p>
</form>
<p>Use the full /videos/, /watch/ or /reel/ link. For a shared link, open the video first and copy its address. Lower display numbers appear first.</p>
<a href="<?=base_url()?>#temple-videos" target="_blank" rel="noopener">View website ↗</a>
</div></div>
<?php array_unshift($rows,['id'=>0,'title'=>'','url'=>'','position'=>5,'visible'=>0,'cover'=>'images/temple0.webp']); endif; ?>
<?php foreach($rows as $card): ?>
<div class="box box-default"><div class="box-body">
<form action="<?=base_url()?>admin/videos/save" method="post" enctype="multipart/form-data">
<input type="hidden" name="film_token" value="<?=$token?>">
<input type="hidden" name="id" value="<?=(int)$card['id']?>">
<div class="row">
<div class="col-sm-3">
<h4><?=$card['id']?($card['visible']?'Published':'Draft'):'Add new card'?></h4>
<img style="width:100%;max-height:165px;object-fit:cover" src="<?=base_url().$esc($card['cover'])?>" alt="Current cover">
</div>
<div class="col-sm-9">
<fieldset <?=($card['id'] && !admin_can('videos','edit'))?'disabled':''?>><label>Title<input class="form-control" name="title" required maxlength="160" value="<?=$esc($card['title'])?>"></label>
<label>Display order<input class="form-control" type="number" name="position" min="0" max="9999" required value="<?=(int)$card['position']?>"></label>
<div class="form-group"><label style="width:100%">Facebook URL<input class="form-control" name="url" type="url" required maxlength="500" value="<?=$esc($card['url'])?>"></label></div>
<label>Replace cover (JPG, PNG or WebP, up to 5 MB)<input type="file" name="cover" accept="image/jpeg,image/png,image/webp"></label>
<p><label><input type="checkbox" name="visible" value="1" <?=$card['visible']?'checked':''?>> Publish on homepage</label></p>
<?php if(!$card['id'] || admin_can('videos','edit')): ?><button class="btn btn-success"><?=$card['id']?'Save changes':'Add card'?></button>
<?php endif ?></fieldset><?php if($card['id'] && admin_can('videos','delete')): ?>
<button type="submit" name="remove" value="yes" class="btn btn-danger pull-right" formnovalidate onclick="return confirm('Remove this card from the website?')">Remove</button>
<?php endif ?>
</div></div></form></div></div>
<?php endforeach ?>
</section>
</div>
<?php include 'inc_header/footer.php'; ?>
